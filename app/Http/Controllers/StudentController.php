<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Program;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Submission;
use App\Models\Ticket;
use App\Services\EnrollmentService;
use App\Services\QrSvgService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $enrollments = $user->enrollments()
            ->with(['program.trainingMethod', 'program.category', 'schedule', 'expiration', 'ticket', 'certificate'])
            ->latest()
            ->get();

        $orders = $user->orders()
            ->with(['items.program', 'invoice', 'payments'])
            ->latest()
            ->get();

        $certificates = $user->certificates()->with('program')->latest()->get();
        $notifications = $user->appNotifications()->latest()->take(5)->get();

        return view('student.dashboard', compact('user', 'enrollments', 'orders', 'certificates', 'notifications'));
    }

    public function learn(string $slug, ?int $lessonId = null)
    {
        $user = Auth::user();
        $program = Program::with([
            'modules.lessons',
            'quizzes.attempts' => fn ($q) => $q->where('user_id', $user->id),
            'assignments.submissions' => fn ($q) => $q->where('user_id', $user->id),
            'trainingMethod',
        ])->where('slug', $slug)->firstOrFail();

        $enrollment = Enrollment::with(['expiration', 'ticket', 'certificate', 'lessonProgress'])
            ->where('user_id', $user->id)
            ->where('program_id', $program->id)
            ->first();

        if (! $enrollment && ! $user->isAdmin()) {
            return redirect()->route('program.detail', $program->slug)
                ->with('error', 'Anda belum terdaftar pada program ini. Silakan selesaikan pendaftaran terlebih dahulu.');
        }

        $allLessons = $program->modules->flatMap->lessons->values();
        $completedIds = $enrollment
            ? $enrollment->lessonProgress->where('is_completed', true)->pluck('lesson_id')->all()
            : [];

        // Determine unlocked lessons (sequential access)
        $unlockedIds = [];
        foreach ($allLessons as $idx => $lesson) {
            if (! $program->sequential_access || $idx === 0 || in_array($allLessons[$idx - 1]->id, $completedIds, true)) {
                $unlockedIds[] = $lesson->id;
            }
        }

        $currentLesson = $lessonId
            ? $allLessons->firstWhere('id', $lessonId)
            : ($allLessons->first(fn ($l) => ! in_array($l->id, $completedIds, true)) ?? $allLessons->first());

        if ($currentLesson && $enrollment && ! in_array($currentLesson->id, $unlockedIds, true) && ! $user->isAdmin()) {
            return redirect()->route('lms.learn', $program->slug)
                ->with('warning', 'Selesaikan materi sebelumnya terlebih dahulu (akses berurutan aktif).');
        }

        return view('student.learn', compact('program', 'enrollment', 'allLessons', 'completedIds', 'unlockedIds', 'currentLesson'));
    }

    public function completeLesson(Request $request, string $slug, Lesson $lesson)
    {
        $user = Auth::user();
        $program = Program::where('slug', $slug)->firstOrFail();
        $enrollment = Enrollment::where('user_id', $user->id)->where('program_id', $program->id)->firstOrFail();

        LessonProgress::updateOrCreate(
            ['enrollment_id' => $enrollment->id, 'lesson_id' => $lesson->id],
            [
                'is_completed' => true,
                'watched_seconds' => $lesson->duration_minutes * 60,
                'last_accessed_at' => now(),
                'completed_at' => now(),
            ]
        );

        $percent = EnrollmentService::recalculateProgress($enrollment);

        return back()->with('success', "Materi \"{$lesson->title}\" ditandai selesai! Progres belajar Anda: {$percent}%.");
    }

    public function showQuiz(string $slug, Quiz $quiz)
    {
        $user = Auth::user();
        $program = Program::where('slug', $slug)->firstOrFail();
        $enrollment = Enrollment::where('user_id', $user->id)->where('program_id', $program->id)->firstOrFail();
        $quiz->load('questions');

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('enrollment_id', $enrollment->id)
            ->orderByDesc('attempt_number')
            ->get();

        $lastAttempt = $attempts->first();
        $cooldownUntil = null;
        if ($lastAttempt && ! $lastAttempt->is_passed && $attempts->count() < $quiz->max_attempts && $lastAttempt->submitted_at) {
            $potential = $lastAttempt->submitted_at->copy()->addMinutes($quiz->cooldown_minutes);
            if ($potential->isFuture()) {
                $cooldownUntil = $potential;
            }
        }

        $canAttempt = $attempts->count() < $quiz->max_attempts && ! $cooldownUntil && ! $attempts->where('is_passed', true)->count();

        return view('student.quiz', compact('program', 'enrollment', 'quiz', 'attempts', 'canAttempt', 'cooldownUntil'));
    }

    public function submitQuiz(Request $request, string $slug, Quiz $quiz)
    {
        $user = Auth::user();
        $program = Program::where('slug', $slug)->firstOrFail();
        $enrollment = Enrollment::where('user_id', $user->id)->where('program_id', $program->id)->firstOrFail();
        $quiz->load('questions');

        $existingCount = QuizAttempt::where('quiz_id', $quiz->id)->where('enrollment_id', $enrollment->id)->count();
        if ($existingCount >= $quiz->max_attempts) {
            return back()->with('error', 'Anda telah mencapai batas maksimal percobaan kuis ini.');
        }

        $answers = $request->input('answers', []);
        $earned = 0;
        $totalPoints = max(1, $quiz->questions->sum('points'));

        foreach ($quiz->questions as $question) {
            if (isset($answers[$question->id]) && $answers[$question->id] === $question->correct_option) {
                $earned += $question->points;
            }
        }

        $score = (int) round(($earned / $totalPoints) * 100);
        $passed = $score >= $quiz->passing_score;

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
            'attempt_number' => $existingCount + 1,
            'answers' => $answers,
            'score' => $score,
            'is_passed' => $passed,
            'started_at' => now()->subMinutes(5),
            'submitted_at' => now(),
        ]);

        if ($passed) {
            EnrollmentService::recalculateProgress($enrollment);
            return back()->with('success', "Selamat! Nilai kuis Anda {$score}/100 (Lulus). Persyaratan evaluasi telah terpenuhi.");
        }

        return back()->with('warning', "Nilai kuis Anda {$score}/100 (Belum mencapai {$quiz->passing_score}). Anda dapat mencoba kembali setelah jeda {$quiz->cooldown_minutes} menit.");
    }

    public function submitAssignment(Request $request, string $slug, Assignment $assignment)
    {
        $user = Auth::user();
        $program = Program::where('slug', $slug)->firstOrFail();
        $enrollment = Enrollment::where('user_id', $user->id)->where('program_id', $program->id)->firstOrFail();

        $data = $request->validate([
            'submission_text' => 'required|string|max:3000',
            'submission_url' => 'nullable|url|max:500',
        ]);

        Submission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'enrollment_id' => $enrollment->id],
            [
                'user_id' => $user->id,
                'submission_text' => $data['submission_text'],
                'submission_url' => $data['submission_url'] ?? null,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]
        );

        return back()->with('success', 'Tugas berhasil dikirim dan menunggu penilaian trainer/admin.');
    }

    public function showTicket(string $ticketCode)
    {
        $ticket = Ticket::with(['enrollment.program.trainingMethod', 'schedule', 'user', 'checkIns'])
            ->where('ticket_code', $ticketCode)
            ->firstOrFail();

        if (! Auth::user()->isAdmin() && $ticket->user_id !== Auth::id()) {
            abort(403);
        }

        $qrSvg = QrSvgService::generate($ticket->ticket_code, 200);

        return view('student.ticket', compact('ticket', 'qrSvg'));
    }

    public function showCertificate(string $certificateNumber)
    {
        $certificate = Certificate::with(['program.trainer', 'user', 'approver', 'enrollment'])
            ->where('certificate_number', $certificateNumber)
            ->firstOrFail();

        $qrSvg = QrSvgService::generate(route('verify.certificate', $certificate->certificate_number), 120);

        return view('student.certificate', compact('certificate', 'qrSvg'));
    }
}
