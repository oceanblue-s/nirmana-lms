<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BookingParticipant;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Company;
use App\Models\GroupBooking;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Post;
use App\Models\Program;
use App\Models\Quotation;
use App\Models\TrainerProfile;
use App\Models\TrainingLead;
use App\Models\TrainingMethod;
use App\Models\TrainingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home()
    {
        $featuredPrograms = Program::with(['category', 'trainingMethod', 'trainer.trainerProfile', 'schedules'])
            ->where('is_published', true)
            ->orderByDesc('is_featured')
            ->take(4)
            ->get();

        $categories = Category::withCount('programs')->get();
        $methods = TrainingMethod::all();
        $trainers = TrainerProfile::with('user')->where('is_featured', true)->take(3)->get();
        $posts = Post::with('author')->where('is_published', true)->latest('published_at')->take(2)->get();

        return view('public.home', compact('featuredPrograms', 'categories', 'methods', 'trainers', 'posts'));
    }

    public function catalog(Request $request)
    {
        $query = Program::with(['category', 'trainingMethod', 'trainer', 'schedules'])
            ->where('is_published', true);

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%")
                    ->orWhere('subtitle', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $request->kategori));
        }

        if ($request->filled('metode')) {
            $query->whereHas('trainingMethod', fn ($m) => $m->where('code', $request->metode));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        $programs = $query->latest()->get();
        $categories = Category::all();
        $methods = TrainingMethod::all();

        return view('public.catalog', compact('programs', 'categories', 'methods'));
    }

    public function programDetail(string $slug)
    {
        $program = Program::with([
            'category',
            'trainingMethod',
            'trainer.trainerProfile',
            'modules.lessons',
            'schedules' => fn ($q) => $q->orderBy('start_at'),
            'prerequisites',
            'quizzes',
            'assignments',
        ])->where('slug', $slug)->where('is_published', true)->firstOrFail();

        $isEnrolled = false;
        if (Auth::check()) {
            $isEnrolled = Auth::user()->enrollments()->where('program_id', $program->id)->exists();
        }

        return view('public.program-detail', compact('program', 'isEnrolled'));
    }

    public function trainers()
    {
        $trainers = TrainerProfile::with(['user'])->get();
        return view('public.trainers', compact('trainers'));
    }

    public function blog()
    {
        $posts = Post::with('author')->where('is_published', true)->latest('published_at')->get();
        return view('public.blog', compact('posts'));
    }

    public function postDetail(string $slug)
    {
        $post = Post::with('author')->where('slug', $slug)->where('is_published', true)->firstOrFail();
        $related = Post::where('id', '!=', $post->id)->where('is_published', true)->latest('published_at')->take(2)->get();
        return view('public.post-detail', compact('post', 'related'));
    }

    public function ihtForm()
    {
        return view('public.iht');
    }

    public function ihtStore(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:180',
            'pic_name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:40',
            'topic' => 'required|string|max:200',
            'participant_count' => 'required|integer|min:1|max:5000',
            'preferred_mode' => 'required|in:offline,live_online,hybrid',
            'location' => 'nullable|string|max:180',
            'preferred_date' => 'nullable|date',
            'budget_range' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:2000',
        ]);

        $lead = TrainingLead::create([
            ...$data,
            'lead_code' => 'IHT-' . now()->format('Y') . '-' . str_pad((string) (TrainingLead::count() + 1), 3, '0', STR_PAD_LEFT),
            'status' => 'new',
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'lead.created',
            'entity_type' => TrainingLead::class,
            'entity_id' => $lead->id,
            'description' => "Pengajuan IHT baru {$lead->lead_code} dari {$lead->company_name}.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Terima kasih! Pengajuan In-House Training Anda ({$lead->lead_code}) telah diterima. Tim Sales kami akan segera menghubungi via WhatsApp / Email.");
    }

    public function corporateForm()
    {
        $programs = Program::with('schedules', 'trainingMethod')->where('is_published', true)->get();
        return view('public.corporate', compact('programs'));
    }

    public function corporateStore(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:180',
            'industry' => 'nullable|string|max:120',
            'npwp' => 'nullable|string|max:60',
            'address' => 'nullable|string|max:500',
            'pic_name' => 'required|string|max:120',
            'pic_email' => 'required|email|max:150',
            'pic_phone' => 'required|string|max:40',
            'program_id' => 'required|exists:programs,id',
            'training_schedule_id' => 'nullable|exists:training_schedules,id',
            'participants_raw' => 'required|string|max:5000',
            'notes' => 'nullable|string|max:2000',
        ]);

        $program = Program::findOrFail($data['program_id']);
        $schedule = ! empty($data['training_schedule_id']) ? TrainingSchedule::find($data['training_schedule_id']) : $program->schedules->first();

        // Parse participants (one per line: Nama, Email, Divisi)
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['participants_raw']))));
        $parsed = [];
        foreach ($lines as $line) {
            $cols = array_map('trim', explode(',', $line));
            if (count($cols) >= 2 && filter_var($cols[1], FILTER_VALIDATE_EMAIL)) {
                $parsed[] = [
                    'name' => $cols[0],
                    'email' => $cols[1],
                    'division' => $cols[2] ?? 'Umum',
                ];
            }
        }

        if (count($parsed) === 0) {
            return back()->withInput()->withErrors(['participants_raw' => 'Masukkan minimal 1 peserta dengan format: Nama Lengkap, email@perusahaan.com, Divisi']);
        }

        $company = Company::firstOrCreate(
            ['name' => $data['company_name']],
            [
                'industry' => $data['industry'] ?? null,
                'npwp' => $data['npwp'] ?? null,
                'pic_name' => $data['pic_name'],
                'pic_email' => $data['pic_email'],
                'pic_phone' => $data['pic_phone'],
                'address' => $data['address'] ?? null,
            ]
        );

        $unitPrice = $program->corporate_price ?: $program->price;
        $total = $unitPrice * count($parsed);

        $order = Order::create([
            'order_number' => 'ORD-CORP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => Auth::id() ?? 1,
            'company_id' => $company->id,
            'type' => 'corporate',
            'subtotal' => $total,
            'discount' => 0,
            'tax' => 0,
            'total' => $total,
            'payment_method' => 'manual_transfer',
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'program_id' => $program->id,
            'training_schedule_id' => $schedule?->id,
            'quantity' => count($parsed),
            'unit_price' => $unitPrice,
            'total_price' => $total,
        ]);

        $booking = GroupBooking::create([
            'booking_code' => 'GRP-NCA-' . strtoupper(Str::random(6)),
            'company_id' => $company->id,
            'program_id' => $program->id,
            'training_schedule_id' => $schedule?->id,
            'order_id' => $order->id,
            'submitted_by' => Auth::id(),
            'pic_name' => $data['pic_name'],
            'pic_email' => $data['pic_email'],
            'pic_phone' => $data['pic_phone'],
            'participant_count' => count($parsed),
            'estimated_total' => $total,
            'status' => 'quoted',
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($parsed as $p) {
            BookingParticipant::create([
                'group_booking_id' => $booking->id,
                'name' => $p['name'],
                'email' => $p['email'],
                'division' => $p['division'],
            ]);
        }

        $quotation = Quotation::create([
            'quotation_number' => 'QTN/NCA/' . now()->format('Y') . '/' . str_pad((string) (Quotation::count() + 100), 5, '0', STR_PAD_LEFT),
            'group_booking_id' => $booking->id,
            'company_id' => $company->id,
            'issued_date' => now(),
            'valid_until' => now()->addDays(14),
            'amount' => $total,
            'status' => 'sent',
            'terms' => 'Pembayaran via transfer bank perusahaan maksimal 14 hari kalender sejak quotation diterbitkan. Akses peserta aktif otomatis setelah verifikasi Finance.',
        ]);

        Invoice::create([
            'invoice_number' => 'INV/NCA/' . now()->format('Y') . '/' . str_pad((string) (Invoice::count() + 100), 5, '0', STR_PAD_LEFT),
            'order_id' => $order->id,
            'company_id' => $company->id,
            'issued_date' => now(),
            'due_date' => now()->addDays(14),
            'amount' => $total,
            'status' => 'unpaid',
            'notes' => "Proforma invoice untuk Group Booking {$booking->booking_code}",
        ]);

        return redirect()->route('quotation.show', $quotation->id)
            ->with('success', "Group Booking {$booking->booking_code} berhasil dibuat untuk " . count($parsed) . " peserta! Berikut Quotation / Proforma Invoice Anda.");
    }

    public function verifyCertificate(Request $request, ?string $number = null)
    {
        $code = $number ?? trim((string) $request->query('nomor', ''));
        $certificate = null;
        $searched = false;

        if ($code !== '') {
            $searched = true;
            $certificate = Certificate::with(['program', 'user', 'approver'])
                ->where('certificate_number', $code)
                ->first();
        }

        return view('public.verify', compact('code', 'certificate', 'searched'));
    }
}
