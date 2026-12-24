<?php

namespace App\Services;

use App\Models\AccessExpiration;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Program;
use App\Models\Ticket;
use App\Models\TrainingSchedule;
use App\Models\User;
use Illuminate\Support\Str;

class EnrollmentService
{
    public static function activateOrder(Order $order, ?User $verifier = null): void
    {
        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        if ($order->invoice) {
            $order->invoice->update(['status' => 'paid']);
        }

        foreach ($order->items as $item) {
            $program = $item->program;
            $schedule = $item->schedule;

            if ($order->type === 'corporate' && $order->groupBooking) {
                $booking = $order->groupBooking;
                $booking->update(['status' => 'enrolled']);

                foreach ($booking->participants as $participant) {
                    $participantUser = User::firstOrCreate(
                        ['email' => $participant->email],
                        [
                            'name' => $participant->name,
                            'phone' => $participant->phone,
                            'password' => bcrypt('nirmana2026'),
                            'company_id' => $booking->company_id,
                            'is_active' => true,
                        ]
                    );
                    $participantUser->assignRole('student');

                    $participant->update([
                        'user_id' => $participantUser->id,
                        'is_enrolled' => true,
                    ]);

                    self::enrollUser($participantUser, $program, $schedule, 'corporate');
                }
            } else {
                self::enrollUser($order->user, $program, $schedule, 'b2c');
            }
        }

        ActivityLog::create([
            'user_id' => $verifier?->id ?? $order->user_id,
            'action' => 'order.activated',
            'entity_type' => Order::class,
            'entity_id' => $order->id,
            'description' => "Order {$order->order_number} terkonfirmasi dan enrollment diaktifkan.",
            'ip_address' => request()?->ip(),
        ]);

        AppNotification::create([
            'user_id' => $order->user_id,
            'title' => 'Pembayaran Terkonfirmasi!',
            'body' => "Order {$order->order_number} telah diverifikasi. Akses kelas dan tiket QR Anda kini aktif di dashboard.",
            'type' => 'success',
            'action_url' => route('dashboard'),
        ]);
    }

    public static function enrollUser(User $user, Program $program, ?TrainingSchedule $schedule = null, string $source = 'b2c'): Enrollment
    {
        $enrollment = Enrollment::firstOrCreate(
            [
                'user_id' => $user->id,
                'program_id' => $program->id,
            ],
            [
                'training_schedule_id' => $schedule?->id,
                'source' => $source,
                'status' => 'active',
                'progress_percent' => 0,
                'enrolled_at' => now(),
            ]
        );

        if ($enrollment->wasRecentlyCreated) {
            AccessExpiration::create([
                'enrollment_id' => $enrollment->id,
                'expires_at' => now()->addDays($program->access_duration_days ?: 365),
                'reason' => 'Aktivasi awal enrollment',
            ]);

            if ($schedule) {
                $schedule->increment('enrolled_count');
                if ($schedule->enrolled_count >= $schedule->quota) {
                    $schedule->update(['status' => 'full']);
                }
            }

            Ticket::create([
                'ticket_code' => 'NRM-TKT-' . strtoupper(Str::random(6)),
                'enrollment_id' => $enrollment->id,
                'training_schedule_id' => $schedule?->id,
                'user_id' => $user->id,
                'status' => 'valid',
                'issued_at' => now(),
            ]);
        }

        return $enrollment;
    }

    public static function recalculateProgress(Enrollment $enrollment): int
    {
        $program = $enrollment->program()->with('modules.lessons', 'quizzes')->first();
        $totalLessons = $program->modules->sum(fn ($m) => $m->lessons->count());
        if ($totalLessons === 0) {
            return $enrollment->progress_percent;
        }

        $completedLessons = $enrollment->lessonProgress()->where('is_completed', true)->count();
        $percent = (int) min(100, round(($completedLessons / $totalLessons) * 100));

        $updates = ['progress_percent' => $percent];
        if ($percent >= 100 && ! $enrollment->completed_at) {
            $updates['completed_at'] = now();
            $updates['status'] = 'completed';
        }
        $enrollment->update($updates);

        // Auto-create pending certificate request when progress 100% and quizzes passed
        if ($percent >= 100) {
            self::maybeCreateCertificateRequest($enrollment, $program);
        }

        return $percent;
    }

    public static function maybeCreateCertificateRequest(Enrollment $enrollment, ?Program $program = null): ?Certificate
    {
        if ($enrollment->certificate) {
            return $enrollment->certificate;
        }

        $program = $program ?? $enrollment->program()->with('quizzes')->first();
        $requiredQuizzes = $program->quizzes->where('is_required_for_certificate', true);

        $bestScores = [];
        foreach ($requiredQuizzes as $quiz) {
            $passed = $quiz->attempts()
                ->where('enrollment_id', $enrollment->id)
                ->where('is_passed', true)
                ->orderByDesc('score')
                ->first();
            if (! $passed) {
                return null;
            }
            $bestScores[] = $passed->score;
        }

        $finalScore = count($bestScores) ? (int) round(array_sum($bestScores) / count($bestScores)) : 100;
        $status = $program->require_certificate_approval ? 'pending_approval' : 'approved';
        $number = 'NCA-' . now()->format('Y') . '-' . str_pad((string) (Certificate::count() + 1001), 5, '0', STR_PAD_LEFT);

        return Certificate::create([
            'certificate_number' => $number,
            'enrollment_id' => $enrollment->id,
            'user_id' => $enrollment->user_id,
            'program_id' => $program->id,
            'recipient_name' => $enrollment->user->name,
            'final_score' => $finalScore,
            'status' => $status,
            'issued_at' => now(),
            'approved_at' => $status === 'approved' ? now() : null,
        ]);
    }
}
