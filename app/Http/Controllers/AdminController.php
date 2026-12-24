<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\CheckIn;
use App\Models\Enrollment;
use App\Models\GroupBooking;
use App\Models\LeadFollowUp;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Program;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\TrainingLead;
use App\Models\TrainingMethod;
use App\Models\User;
use App\Services\EnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function ensureBackoffice(): void
    {
        if (! Auth::user()->canAccessBackoffice()) {
            abort(403, 'Akses terbatas untuk tim pengelola.');
        }
    }

    public function dashboard()
    {
        $this->ensureBackoffice();

        $stats = [
            'revenue' => Order::where('status', 'paid')->sum('total'),
            'students' => User::whereHas('roles', fn ($q) => $q->where('name', 'student'))->count(),
            'active_enrollments' => Enrollment::whereIn('status', ['active', 'completed'])->count(),
            'programs' => Program::count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'pending_certs' => Certificate::where('status', 'pending_approval')->count(),
            'new_leads' => TrainingLead::whereIn('status', ['new', 'follow_up', 'proposal', 'negotiation'])->count(),
            'group_bookings' => GroupBooking::count(),
        ];

        $recentOrders = Order::with(['user', 'items.program', 'invoice'])->latest()->take(6)->get();
        $pendingPayments = Payment::with(['order.user', 'order.items.program'])->where('status', 'pending')->latest()->get();
        $pendingCertificates = Certificate::with(['user', 'program'])->where('status', 'pending_approval')->latest()->get();
        $recentLogs = ActivityLog::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingPayments', 'pendingCertificates', 'recentLogs'));
    }

    public function programs()
    {
        $this->ensureBackoffice();
        $programs = Program::with(['category', 'trainingMethod', 'trainer', 'modules.lessons', 'schedules'])->latest()->get();
        $categories = Category::all();
        $methods = TrainingMethod::all();
        $trainers = User::whereHas('roles', fn ($q) => $q->whereIn('name', ['trainer', 'admin', 'super_admin']))->get();
        return view('admin.programs', compact('programs', 'categories', 'methods', 'trainers'));
    }

    public function storeProgram(Request $request)
    {
        $this->ensureBackoffice();
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'training_method_id' => 'required|exists:training_methods,id',
            'trainer_id' => 'nullable|exists:users,id',
            'level' => 'required|in:Pemula,Menengah,Lanjutan',
            'price' => 'required|integer|min:0',
            'duration_hours' => 'required|integer|min:1',
            'summary' => 'required|string|max:500',
        ]);

        $program = Program::create([
            ...$data,
            'slug' => Str::slug($data['title']) . '-' . strtolower(Str::random(4)),
            'subtitle' => $data['summary'],
            'description' => $data['summary'],
            'passing_score' => 75,
            'max_quiz_attempts' => 3,
            'quiz_cooldown_minutes' => 30,
            'sequential_access' => true,
            'require_certificate_approval' => true,
            'is_published' => true,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'program.created',
            'entity_type' => Program::class,
            'entity_id' => $program->id,
            'description' => "Program baru ditambahkan: {$program->title}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Program \"{$program->title}\" berhasil ditambahkan ke katalog.");
    }

    public function payments()
    {
        $this->ensureBackoffice();
        $payments = Payment::with(['order.user', 'order.items.program', 'order.invoice', 'verifier'])->latest()->get();
        $orders = Order::with(['user', 'company', 'items.program', 'invoice'])->latest()->get();
        return view('admin.payments', compact('payments', 'orders'));
    }

    public function verifyPayment(Request $request, Payment $payment)
    {
        if (! Auth::user()->isFinance() && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        $action = $request->input('decision', 'approve');
        if ($action === 'approve') {
            $payment->update([
                'status' => 'verified',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);
            EnrollmentService::activateOrder($payment->order, Auth::user());
            return back()->with('success', "Pembayaran {$payment->order->order_number} disetujui! Enrollment & tiket QR otomatis diaktifkan.");
        }

        $payment->update([
            'status' => 'rejected',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'rejection_reason' => $request->input('reason', 'Bukti transfer tidak sesuai'),
        ]);
        $payment->order->update(['status' => 'rejected']);

        return back()->with('warning', "Pembayaran {$payment->order->order_number} ditolak.");
    }

    public function certificates()
    {
        $this->ensureBackoffice();
        $certificates = Certificate::with(['user', 'program', 'approver', 'enrollment'])->latest()->get();
        return view('admin.certificates', compact('certificates'));
    }

    public function approveCertificate(Request $request, Certificate $certificate)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403);
        }

        $decision = $request->input('decision', 'approve');
        if ($decision === 'approve') {
            $certificate->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'certificate.approved',
                'entity_type' => Certificate::class,
                'entity_id' => $certificate->id,
                'description' => "Sertifikat {$certificate->certificate_number} disetujui untuk {$certificate->recipient_name}.",
                'ip_address' => $request->ip(),
            ]);
            return back()->with('success', "Sertifikat {$certificate->certificate_number} telah disetujui dan siap diverifikasi publik.");
        }

        $certificate->update(['status' => 'revoked']);
        return back()->with('warning', "Sertifikat {$certificate->certificate_number} dicabut.");
    }

    public function leads()
    {
        $this->ensureBackoffice();
        $leads = TrainingLead::with(['followUps.user', 'assignee'])->latest()->get();
        $bookings = GroupBooking::with(['company', 'program', 'quotation', 'participants'])->latest()->get();
        return view('admin.leads', compact('leads', 'bookings'));
    }

    public function updateLead(Request $request, TrainingLead $lead)
    {
        $this->ensureBackoffice();
        $data = $request->validate([
            'status' => 'required|in:new,follow_up,proposal,negotiation,deal,lost',
            'channel' => 'required|in:whatsapp,email,phone,meeting',
            'summary' => 'required|string|max:1000',
        ]);

        $lead->update(['status' => $data['status'], 'assigned_to' => Auth::id()]);
        LeadFollowUp::create([
            'training_lead_id' => $lead->id,
            'user_id' => Auth::id(),
            'channel' => $data['channel'],
            'status_after' => $data['status'],
            'summary' => $data['summary'],
            'next_follow_up_at' => now()->addDays(2),
        ]);

        return back()->with('success', "Status & catatan follow-up lead {$lead->lead_code} berhasil diperbarui.");
    }

    public function checkinPage()
    {
        $this->ensureBackoffice();
        $recentCheckIns = CheckIn::with(['ticket.user', 'ticket.enrollment.program', 'staff'])->latest('checked_in_at')->take(15)->get();
        $tickets = Ticket::with(['user', 'enrollment.program', 'schedule'])->latest()->take(20)->get();
        return view('admin.checkin', compact('recentCheckIns', 'tickets'));
    }

    public function processCheckIn(Request $request)
    {
        $this->ensureBackoffice();
        $code = strtoupper(trim((string) $request->input('ticket_code')));
        $ticket = Ticket::with(['user', 'enrollment.program', 'schedule'])->where('ticket_code', $code)->first();

        if (! $ticket) {
            return back()->with('error', "Tiket dengan kode \"{$code}\" tidak ditemukan.");
        }

        CheckIn::create([
            'ticket_id' => $ticket->id,
            'checked_in_by' => Auth::id(),
            'method' => 'manual_code',
            'location' => $ticket->schedule?->location ?? 'Portal Admin',
            'checked_in_at' => now(),
        ]);

        $ticket->update(['status' => 'checked_in']);

        if ($ticket->training_schedule_id) {
            Attendance::updateOrCreate(
                ['training_schedule_id' => $ticket->training_schedule_id, 'user_id' => $ticket->user_id],
                ['ticket_id' => $ticket->id, 'status' => 'present', 'checked_in_at' => now()]
            );
        }

        return back()->with('success', "Check-in berhasil untuk {$ticket->user->name} ({$ticket->ticket_code}) — {$ticket->enrollment->program->title}.");
    }

    public function users()
    {
        $this->ensureBackoffice();
        $users = User::with(['roles', 'company'])->latest()->get();
        $roles = Role::all();
        return view('admin.users', compact('users', 'roles'));
    }
}
