<?php

namespace Database\Seeders;

use App\Models\AccessExpiration;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\BookingParticipant;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Company;
use App\Models\Enrollment;
use App\Models\GroupBooking;
use App\Models\Invoice;
use App\Models\LeadFollowUp;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Module;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Post;
use App\Models\Program;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Quotation;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\TrainerProfile;
use App\Models\TrainingLead;
use App\Models\TrainingMethod;
use App\Models\TrainingSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Permissions
        $rolesData = [
            ['name' => 'super_admin', 'label' => 'Super Admin', 'description' => 'Konfigurasi platform, pengguna, peran dan seluruh modul.'],
            ['name' => 'admin', 'label' => 'Admin', 'description' => 'Program, jadwal, peserta, kuota, leads dan persetujuan sertifikat.'],
            ['name' => 'finance', 'label' => 'Finance', 'description' => 'Verifikasi pembayaran manual, invoice, quotation dan laporan transaksi.'],
            ['name' => 'student', 'label' => 'Student', 'description' => 'Kelas yang diikuti, materi, progres, kuis, tiket dan sertifikat.'],
            ['name' => 'trainer', 'label' => 'Trainer', 'description' => 'Akses kelas yang ditugaskan; penilaian dan materi sesuai izin.'],
            ['name' => 'affiliate', 'label' => 'Affiliate', 'description' => 'Tahap 2: referral, komisi dan pengajuan pencairan.'],
        ];
        $roles = [];
        foreach ($rolesData as $r) {
            $roles[$r['name']] = Role::firstOrCreate(['name' => $r['name']], $r);
        }

        $permissionsList = [
            ['name' => 'manage_platform', 'group' => 'system'],
            ['name' => 'manage_users', 'group' => 'identity'],
            ['name' => 'manage_programs', 'group' => 'catalog'],
            ['name' => 'manage_schedules', 'group' => 'catalog'],
            ['name' => 'approve_certificates', 'group' => 'certificate'],
            ['name' => 'verify_payments', 'group' => 'finance'],
            ['name' => 'manage_leads', 'group' => 'corporate'],
            ['name' => 'grade_submissions', 'group' => 'lms'],
        ];
        foreach ($permissionsList as $p) {
            Permission::firstOrCreate(['name' => $p['name']], $p);
        }
        $roles['super_admin']->permissions()->sync(Permission::pluck('id'));
        $roles['admin']->permissions()->sync(Permission::whereIn('name', ['manage_programs', 'manage_schedules', 'approve_certificates', 'manage_leads'])->pluck('id'));
        $roles['finance']->permissions()->sync(Permission::whereIn('name', ['verify_payments'])->pluck('id'));
        $roles['trainer']->permissions()->sync(Permission::whereIn('name', ['grade_submissions'])->pluck('id'));

        // 2. Company
        $company = Company::firstOrCreate(
            ['name' => 'PT Nusantara Digital Mandiri'],
            [
                'industry' => 'Teknologi & Media Kreatif',
                'npwp' => '01.234.567.8-423.000',
                'pic_name' => 'Ratna Dewi',
                'pic_email' => 'hrd@nusantaradigital.co.id',
                'pic_phone' => '0812-3456-7890',
                'address' => 'Jl. Asia Afrika No. 88, Bandung, Jawa Barat',
            ]
        );

        // 3. Users
        $password = Hash::make('password123');

        $superAdmin = User::firstOrCreate(['email' => 'superadmin@nirmana.id'], [
            'name' => 'Rizky Pratama',
            'phone' => '0811-2233-4455',
            'job_title' => 'Platform Director',
            'password' => $password,
        ]);
        $superAdmin->roles()->sync([$roles['super_admin']->id]);

        $admin = User::firstOrCreate(['email' => 'admin@nirmana.id'], [
            'name' => 'Nadia Kusuma',
            'phone' => '0812-9988-7766',
            'job_title' => 'Training Manager',
            'password' => $password,
        ]);
        $admin->roles()->sync([$roles['admin']->id]);

        $finance = User::firstOrCreate(['email' => 'finance@nirmana.id'], [
            'name' => 'Budi Santoso',
            'phone' => '0813-4455-6677',
            'job_title' => 'Finance Lead',
            'password' => $password,
        ]);
        $finance->roles()->sync([$roles['finance']->id]);

        $trainer1 = User::firstOrCreate(['email' => 'trainer@nirmana.id'], [
            'name' => 'Dimas Wijaya',
            'phone' => '0815-1122-3344',
            'job_title' => 'Creative Director & Lead Trainer',
            'password' => $password,
        ]);
        $trainer1->roles()->sync([$roles['trainer']->id]);

        $trainer2 = User::firstOrCreate(['email' => 'siti.rahma@nirmana.id'], [
            'name' => 'Siti Rahmawati',
            'phone' => '0816-2233-4455',
            'job_title' => 'Digital Marketing Strategist',
            'password' => $password,
        ]);
        $trainer2->roles()->sync([$roles['trainer']->id]);

        $trainer3 = User::firstOrCreate(['email' => 'hendrik@nirmana.id'], [
            'name' => 'Hendrik Gunawan',
            'phone' => '0817-3344-5566',
            'job_title' => 'Leadership & People Coach',
            'password' => $password,
        ]);
        $trainer3->roles()->sync([$roles['trainer']->id]);

        $student = User::firstOrCreate(['email' => 'peserta@nirmana.id'], [
            'name' => 'Alya Maharani',
            'phone' => '0818-7766-5544',
            'job_title' => 'Brand Designer',
            'company_id' => $company->id,
            'password' => $password,
        ]);
        $student->roles()->sync([$roles['student']->id]);

        $student2 = User::firstOrCreate(['email' => 'fajar@nirmana.id'], [
            'name' => 'Fajar Nugroho',
            'phone' => '0819-8877-6655',
            'job_title' => 'Marketing Executive',
            'company_id' => $company->id,
            'password' => $password,
        ]);
        $student2->roles()->sync([$roles['student']->id]);

        // Trainer Profiles
        TrainerProfile::firstOrCreate(['user_id' => $trainer1->id], [
            'slug' => 'dimas-wijaya',
            'headline' => 'Brand & Creative Direction Specialist',
            'specialization' => 'Branding, UI/UX & Visual Storytelling',
            'bio' => 'Lebih dari 12 tahun memimpin proyek identitas visual dan transformasi kreatif untuk brand nasional maupun startup teknologi di Asia Tenggara.',
            'experience_years' => 12,
            'linkedin_url' => 'https://linkedin.com',
            'is_featured' => true,
        ]);

        TrainerProfile::firstOrCreate(['user_id' => $trainer2->id], [
            'slug' => 'siti-rahmawati',
            'headline' => 'Performance & Content Marketing Lead',
            'specialization' => 'Social Media, Funnel & Paid Ads',
            'bio' => 'Praktisi pemasaran digital yang telah membantu 40+ perusahaan meningkatkan konversi organik dan kampanye berbayar secara terukur.',
            'experience_years' => 9,
            'linkedin_url' => 'https://linkedin.com',
            'is_featured' => true,
        ]);

        TrainerProfile::firstOrCreate(['user_id' => $trainer3->id], [
            'slug' => 'hendrik-gunawan',
            'headline' => 'Corporate Leadership & Communication Coach',
            'specialization' => 'Leadership, Public Speaking & Team Alignment',
            'bio' => 'Fasilitator corporate training tersertifikasi untuk level supervisor hingga manajerial pada sektor perbankan, FMCG, dan teknologi.',
            'experience_years' => 15,
            'linkedin_url' => 'https://linkedin.com',
            'is_featured' => true,
        ]);

        // 4. Categories & Methods
        $catBranding = Category::firstOrCreate(['slug' => 'creative-branding'], [
            'name' => 'Creative & Branding',
            'icon' => 'palette',
            'description' => 'Desain grafis, identitas brand, dan storytelling visual.',
        ]);
        $catMarketing = Category::firstOrCreate(['slug' => 'digital-marketing'], [
            'name' => 'Digital Marketing',
            'icon' => 'trending-up',
            'description' => 'Strategi konten, iklan digital, dan pertumbuhan audiens.',
        ]);
        $catLeadership = Category::firstOrCreate(['slug' => 'leadership-softskills'], [
            'name' => 'Leadership & Soft Skills',
            'icon' => 'users',
            'description' => 'Kepemimpinan tim, komunikasi efektif, dan presentasi eksekutif.',
        ]);
        $catVideo = Category::firstOrCreate(['slug' => 'videografi-produksi'], [
            'name' => 'Videografi & Produksi',
            'icon' => 'video',
            'description' => 'Produksi video komersial, editing sinematik, dan konten pendek.',
        ]);

        $methodSelf = TrainingMethod::firstOrCreate(['code' => 'self_paced'], [
            'name' => 'Self-Paced LMS',
            'badge_color' => 'teal',
            'description' => 'Belajar mandiri kapan saja melalui video HD, PDF, dan kuis evaluasi.',
        ]);
        $methodLive = TrainingMethod::firstOrCreate(['code' => 'live_online'], [
            'name' => 'Live Online',
            'badge_color' => 'blue',
            'description' => 'Kelas interaktif real-time bersama trainer melalui Zoom/Meet.',
        ]);
        $methodOffline = TrainingMethod::firstOrCreate(['code' => 'offline'], [
            'name' => 'Tatap Muka (Offline)',
            'badge_color' => 'navy',
            'description' => 'Workshop langsung di lokasi dengan tiket QR dan check-in peserta.',
        ]);

        // 5. Programs
        $prog1 = Program::firstOrCreate(['slug' => 'brand-identity-mastery'], [
            'category_id' => $catBranding->id,
            'training_method_id' => $methodSelf->id,
            'trainer_id' => $trainer1->id,
            'title' => 'Brand Identity & Visual System Mastery',
            'subtitle' => 'Bangun sistem identitas brand yang konsisten, modern, dan siap skala bisnis.',
            'level' => 'Menengah',
            'summary' => 'Pelajari proses end-to-end merancang strategi brand, logo grid, tipografi, palet warna, hingga brand guideline profesional.',
            'description' => "Program ini dirancang khusus untuk desainer, brand executive, dan pemilik bisnis yang ingin menguasai penyusunan sistem identitas visual berstandar agensi.\n\nSetiap modul dilengkapi studi kasus nyata, file PDF panduan kerja, dan kuis evaluasi berstandar kelulusan 75/100.",
            'learning_outcomes' => [
                'Merumuskan brand positioning dan arah visual yang kuat',
                'Merancang sistem logo, warna, dan tipografi yang konsisten',
                'Menyusun dokumen Brand Guideline siap pakai untuk tim',
                'Mempresentasikan konsep kreatif secara meyakinkan ke klien',
            ],
            'price' => 490000,
            'corporate_price' => 420000,
            'duration_hours' => 12,
            'access_duration_days' => 365,
            'passing_score' => 75,
            'max_quiz_attempts' => 3,
            'quiz_cooldown_minutes' => 30,
            'sequential_access' => true,
            'require_certificate_approval' => true,
            'is_featured' => true,
            'is_published' => true,
        ]);

        $prog2 = Program::firstOrCreate(['slug' => 'digital-marketing-funnel-2026'], [
            'category_id' => $catMarketing->id,
            'training_method_id' => $methodLive->id,
            'trainer_id' => $trainer2->id,
            'title' => 'Performance & Content Funnel Bootcamp',
            'subtitle' => 'Strategi terpadu konten organik dan iklan berbayar untuk konversi B2C & B2B.',
            'level' => 'Menengah',
            'summary' => 'Kelas live interaktif membahas arsitektur funnel, copywriting berkonversi tinggi, dan optimasi ROAS pada Meta & TikTok Ads.',
            'description' => "Selama 4 sesi live online, peserta akan mempraktikkan langsung pembuatan kampanye dari riset audiens hingga membaca dashboard analitik.\n\nDilengkapi template media plan dan sesi review kampanye langsung bersama trainer.",
            'learning_outcomes' => [
                'Menyusun funnel pemasaran yang sesuai target audiens',
                'Membuat skrip konten dan copy iklan berkonversi tinggi',
                'Menganalisis metrik CTR, CPL, CAC, dan ROAS',
                'Mengoptimalkan anggaran iklan secara efisien',
            ],
            'price' => 750000,
            'corporate_price' => 650000,
            'duration_hours' => 16,
            'access_duration_days' => 180,
            'passing_score' => 75,
            'max_quiz_attempts' => 3,
            'quiz_cooldown_minutes' => 30,
            'sequential_access' => true,
            'require_certificate_approval' => true,
            'is_featured' => true,
            'is_published' => true,
        ]);

        $prog3 = Program::firstOrCreate(['slug' => 'creative-leadership-workshop'], [
            'category_id' => $catLeadership->id,
            'training_method_id' => $methodOffline->id,
            'trainer_id' => $trainer3->id,
            'title' => 'Executive Communication & Creative Leadership',
            'subtitle' => 'Workshop tatap muka untuk manajer, lead, dan tim korporasi.',
            'level' => 'Lanjutan',
            'summary' => 'Tingkatkan kemampuan memimpin tim kreatif, menyampaikan presentasi strategis, dan mengelola dinamika stakeholder.',
            'description' => "Workshop tatap muka intensif satu hari penuh dengan simulasi studi kasus, roleplay presentasi, dan umpan balik personal.\n\nSetiap peserta memperoleh tiket QR untuk check-in di lokasi serta sertifikat kelulusan terverifikasi.",
            'learning_outcomes' => [
                'Membangun komunikasi asertif dan empatik dalam tim',
                'Menyusun narasi presentasi yang memengaruhi pengambil keputusan',
                'Memberikan feedback konstruktif untuk meningkatkan performa',
                'Mengelola konflik dan prioritas lintas divisi',
            ],
            'price' => 1250000,
            'corporate_price' => 980000,
            'duration_hours' => 8,
            'access_duration_days' => 180,
            'passing_score' => 75,
            'max_quiz_attempts' => 3,
            'quiz_cooldown_minutes' => 15,
            'sequential_access' => false,
            'require_certificate_approval' => true,
            'is_featured' => true,
            'is_published' => true,
        ]);

        $prog4 = Program::firstOrCreate(['slug' => 'commercial-short-video-production'], [
            'category_id' => $catVideo->id,
            'training_method_id' => $methodSelf->id,
            'trainer_id' => $trainer1->id,
            'title' => 'Commercial Short-Video & Storytelling',
            'subtitle' => 'Produksi video pendek berkualitas tinggi untuk brand dan media sosial.',
            'level' => 'Pemula',
            'summary' => 'Dari konsep storyboard, teknik pencahayaan sederhana, framing, hingga ritme editing yang menahan perhatian penonton.',
            'description' => "Cocok untuk tim kreatif in-house, content creator, dan UMKM yang ingin meningkatkan kualitas visual video promosi tanpa studio mahal.",
            'learning_outcomes' => [
                'Menulis hook dan struktur cerita video 30-60 detik',
                'Mengatur pencahayaan dan audio yang bersih',
                'Melakukan editing dinamis dengan pacing yang tepat',
                'Menyiapkan format ekspor optimal untuk Reels, TikTok, dan YouTube',
            ],
            'price' => 390000,
            'corporate_price' => 320000,
            'duration_hours' => 10,
            'access_duration_days' => 365,
            'passing_score' => 75,
            'max_quiz_attempts' => 3,
            'quiz_cooldown_minutes' => 30,
            'sequential_access' => true,
            'require_certificate_approval' => true,
            'is_featured' => false,
            'is_published' => true,
        ]);

        // Schedules
        $sch1 = TrainingSchedule::firstOrCreate(['batch_name' => 'Akses Mandiri Batch Q1 2027', 'program_id' => $prog1->id], [
            'trainer_id' => $trainer1->id,
            'mode' => 'self_paced',
            'start_at' => now()->subDays(5),
            'end_at' => now()->addYear(),
            'location' => 'Portal LMS Nirmana',
            'quota' => 200,
            'enrolled_count' => 42,
            'status' => 'open',
        ]);

        $sch2 = TrainingSchedule::firstOrCreate(['batch_name' => 'Live Cohort #08 — Januari 2027', 'program_id' => $prog2->id], [
            'trainer_id' => $trainer2->id,
            'mode' => 'live_online',
            'start_at' => now()->addDays(12)->setTime(19, 0),
            'end_at' => now()->addDays(26)->setTime(21, 0),
            'location' => 'Zoom Meeting (Link di Dashboard)',
            'meeting_url' => 'https://zoom.us/j/nirmana-cohort-08',
            'quota' => 40,
            'enrolled_count' => 23,
            'status' => 'open',
        ]);

        $sch3 = TrainingSchedule::firstOrCreate(['batch_name' => 'Workshop Bandung — Februari 2027', 'program_id' => $prog3->id], [
            'trainer_id' => $trainer3->id,
            'mode' => 'offline',
            'start_at' => now()->addDays(24)->setTime(9, 0),
            'end_at' => now()->addDays(24)->setTime(17, 0),
            'location' => 'Nirmana Studio Hall, Jl. Braga No. 45, Bandung',
            'quota' => 25,
            'enrolled_count' => 14,
            'status' => 'open',
        ]);

        TrainingSchedule::firstOrCreate(['batch_name' => 'Akses Mandiri 2027', 'program_id' => $prog4->id], [
            'trainer_id' => $trainer1->id,
            'mode' => 'self_paced',
            'start_at' => now(),
            'end_at' => now()->addYear(),
            'location' => 'Portal LMS Nirmana',
            'quota' => 150,
            'enrolled_count' => 18,
            'status' => 'open',
        ]);

        // Modules & Lessons for Program 1
        $m1 = Module::firstOrCreate(['program_id' => $prog1->id, 'sort_order' => 1], [
            'title' => 'Modul 1: Fondasi Strategi Brand',
            'description' => 'Memahami positioning, target audiens, dan nilai inti sebelum masuk ke eksplorasi visual.',
        ]);
        $l1 = Lesson::firstOrCreate(['module_id' => $m1->id, 'sort_order' => 1], [
            'title' => 'Pengantar Brand System & Ekspektasi Kelas',
            'type' => 'video',
            'video_provider' => 'youtube',
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'content' => 'Pada sesi pembuka ini Anda akan memahami peta belajar, standar kelulusan 75/100, dan alur penyusunan identitas brand.',
            'duration_minutes' => 12,
            'is_preview' => true,
        ]);
        $l2 = Lesson::firstOrCreate(['module_id' => $m1->id, 'sort_order' => 2], [
            'title' => 'Merumuskan Brand Positioning & Archetype',
            'type' => 'video',
            'video_provider' => 'youtube',
            'video_url' => 'https://www.youtube.com/embed/ScMzIvxBSi4',
            'content' => 'Pelajari kerangka kerja menyusun positioning statement yang membedakan brand dari kompetitor secara jelas.',
            'duration_minutes' => 22,
            'is_preview' => false,
        ]);
        $l3 = Lesson::firstOrCreate(['module_id' => $m1->id, 'sort_order' => 3], [
            'title' => 'Workbook PDF: Audit & Brief Identitas Brand',
            'type' => 'pdf',
            'pdf_path' => '/assets/docs/workbook-brand-brief.pdf',
            'content' => 'Unduh dan lengkapi workbook brief ini sebagai fondasi sebelum merancang logo, tipografi, dan palet warna.',
            'duration_minutes' => 25,
            'is_preview' => false,
        ]);

        $m2 = Module::firstOrCreate(['program_id' => $prog1->id, 'sort_order' => 2], [
            'title' => 'Modul 2: Sistem Visual, Warna & Tipografi',
            'description' => 'Menerjemahkan strategi menjadi aset visual yang harmonis dan mudah diaplikasikan.',
        ]);
        $l4 = Lesson::firstOrCreate(['module_id' => $m2->id, 'sort_order' => 1], [
            'title' => 'Membangun Palet Warna & Kontras Aksesibel',
            'type' => 'video',
            'video_provider' => 'youtube',
            'video_url' => 'https://www.youtube.com/embed/tgbNymZ7vqY',
            'content' => 'Bagaimana menentukan warna primary, secondary, accent, dan background seperti palet Navy–Blue–Teal Nirmana Creative Academy.',
            'duration_minutes' => 18,
            'is_preview' => false,
        ]);
        $l5 = Lesson::firstOrCreate(['module_id' => $m2->id, 'sort_order' => 2], [
            'title' => 'Panduan Finalisasi Brand Guideline',
            'type' => 'text',
            'content' => "Checklist Brand Guideline Profesional:\n1. Ringkasan Brand Story & Nilai Inti\n2. Aturan penggunaan logo (clear space, minimum size, larangan)\n3. Palet warna (HEX, RGB, CMYK)\n4. Hierarki tipografi untuk heading dan body text\n5. Contoh aplikasi di website, slide, dan media sosial.",
            'duration_minutes' => 15,
            'is_preview' => false,
        ]);

        // Modules for Program 2, 3, 4 (concise so catalog detail looks complete)
        $m2_1 = Module::firstOrCreate(['program_id' => $prog2->id, 'sort_order' => 1], [
            'title' => 'Modul 1: Arsitektur Funnel & Riset Audiens',
            'description' => 'Menyusun alur awareness, consideration, hingga conversion.',
        ]);
        Lesson::firstOrCreate(['module_id' => $m2_1->id, 'sort_order' => 1], [
            'title' => 'Memetakan Perjalanan Pelanggan B2C & B2B',
            'type' => 'video',
            'video_provider' => 'youtube',
            'video_url' => 'https://www.youtube.com/embed/ScMzIvxBSi4',
            'content' => 'Pelajari perbedaan siklus keputusan pembelian individu dan korporasi.',
            'duration_minutes' => 30,
            'is_preview' => true,
        ]);
        Lesson::firstOrCreate(['module_id' => $m2_1->id, 'sort_order' => 2], [
            'title' => 'Tautan Sesi Live Online — Cohort #08',
            'type' => 'live_link',
            'video_url' => 'https://zoom.us/j/nirmana-cohort-08',
            'content' => 'Gunakan tautan ini 10 menit sebelum sesi live dimulai. Jangan lupa lakukan check-in kehadiran dengan tiket QR Anda.',
            'duration_minutes' => 120,
            'is_preview' => false,
        ]);

        $m3_1 = Module::firstOrCreate(['program_id' => $prog3->id, 'sort_order' => 1], [
            'title' => 'Modul 1: Persiapan Pre-Workshop',
            'description' => 'Materi pengantar sebelum menghadiri sesi tatap muka.',
        ]);
        Lesson::firstOrCreate(['module_id' => $m3_1->id, 'sort_order' => 1], [
            'title' => 'Panduan Kehadiran & Tiket QR Lokasi',
            'type' => 'text',
            'content' => 'Tunjukkan tiket QR Anda di meja registrasi Nirmana Studio Hall mulai pukul 08.30 WIB.',
            'duration_minutes' => 10,
            'is_preview' => true,
        ]);

        $m4_1 = Module::firstOrCreate(['program_id' => $prog4->id, 'sort_order' => 1], [
            'title' => 'Modul 1: Storytelling Video Pendek',
            'description' => 'Merancang hook kuat dalam 3 detik pertama.',
        ]);
        Lesson::firstOrCreate(['module_id' => $m4_1->id, 'sort_order' => 1], [
            'title' => 'Formula Hook, Value, dan CTA',
            'type' => 'video',
            'video_provider' => 'youtube',
            'video_url' => 'https://www.youtube.com/embed/tgbNymZ7vqY',
            'content' => 'Struktur cerita ringkas untuk video promosi di media sosial.',
            'duration_minutes' => 18,
            'is_preview' => true,
        ]);

        // 6. Quiz & Assignment for Program 1
        $quiz1 = Quiz::firstOrCreate(['program_id' => $prog1->id, 'title' => 'Evaluasi Akhir Brand Identity Mastery'], [
            'module_id' => $m2->id,
            'description' => 'Nilai minimal kelulusan 75/100. Maksimal 3 percobaan dengan jeda cooldown 30 menit.',
            'passing_score' => 75,
            'max_attempts' => 3,
            'cooldown_minutes' => 30,
            'time_limit_minutes' => 20,
            'is_required_for_certificate' => true,
        ]);

        $questions = [
            [
                'question_text' => 'Apa fungsi utama warna Navy (#071D40) pada sistem antarmuka platform pembelajaran?',
                'options' => [
                    ['key' => 'A', 'text' => 'Menjadi latar belakang utama seluruh paragraf isi'],
                    ['key' => 'B', 'text' => 'Memberikan identitas otoritatif pada navigasi dan header'],
                    ['key' => 'C', 'text' => 'Menggantikan seluruh warna teks peringatan error'],
                    ['key' => 'D', 'text' => 'Hanya digunakan pada border tipis tabel'],
                ],
                'correct_option' => 'B',
                'explanation' => 'Menurut panduan identitas visual, warna Navy digunakan untuk navigasi dan elemen struktural utama.',
                'points' => 25,
                'sort_order' => 1,
            ],
            [
                'question_text' => 'Mengapa dokumen Brand Guideline penting sebelum produksi konten dimulai?',
                'options' => [
                    ['key' => 'A', 'text' => 'Agar setiap anggota tim memiliki standar visual dan tone yang konsisten'],
                    ['key' => 'B', 'text' => 'Untuk memperpanjang waktu revisi proyek'],
                    ['key' => 'C', 'text' => 'Agar logo selalu berubah di setiap kampanye'],
                    ['key' => 'D', 'text' => 'Supaya warna tidak perlu diuji kontrasnya'],
                ],
                'correct_option' => 'A',
                'explanation' => 'Konsistensi identitas visual meningkatkan daya ingat dan kepercayaan audiens terhadap brand.',
                'points' => 25,
                'sort_order' => 2,
            ],
            [
                'question_text' => 'Kombinasi tipografi yang direkomendasikan untuk tampilan modern dan mudah dibaca pada blueprint adalah?',
                'options' => [
                    ['key' => 'A', 'text' => 'Comic Sans untuk judul dan Times New Roman untuk isi'],
                    ['key' => 'B', 'text' => 'Poppins untuk judul dan Inter untuk isi'],
                    ['key' => 'C', 'text' => 'Brush Script untuk seluruh antarmuka'],
                    ['key' => 'D', 'text' => 'Monospace untuk semua kartu kelas'],
                ],
                'correct_option' => 'B',
                'explanation' => 'Poppins memberikan karakter tegas pada judul sementara Inter sangat nyaman dibaca untuk isi.',
                'points' => 25,
                'sort_order' => 3,
            ],
            [
                'question_text' => 'Apa urutan tahapan yang benar dalam perancangan identitas visual profesional?',
                'options' => [
                    ['key' => 'A', 'text' => 'Cetak brosur > Tentukan logo > Riset audiens'],
                    ['key' => 'B', 'text' => 'Riset & positioning > Arah visual & sistem warna/tipografi > Brand guideline'],
                    ['key' => 'C', 'text' => 'Iklan berbayar > Desain logo > Tentukan target pasar'],
                    ['key' => 'D', 'text' => 'Memilih warna favorit pribadi > Langsung publikasi'],
                ],
                'correct_option' => 'B',
                'explanation' => 'Strategi dan positioning selalu menjadi dasar sebelum menerjemahkan ke dalam aset visual.',
                'points' => 25,
                'sort_order' => 4,
            ],
        ];
        foreach ($questions as $q) {
            Question::firstOrCreate(['quiz_id' => $quiz1->id, 'sort_order' => $q['sort_order']], $q);
        }

        Assignment::firstOrCreate(['program_id' => $prog1->id, 'title' => 'Studi Kasus: Mini Brand Guideline 1 Halaman'], [
            'module_id' => $m2->id,
            'instructions' => 'Susun ringkasan Brand Guideline untuk satu produk pilihan Anda yang mencakup positioning, palet warna HEX, tipografi, dan contoh aplikasi. Kirimkan tautan Figma/PDF atau uraian singkat di kolom pengumpulan.',
            'due_at' => now()->addDays(14),
            'passing_score' => 75,
        ]);

        // 7. Sample Enrollment for Alya (Student) — 60% progress in Program 1
        $enrollment1 = Enrollment::firstOrCreate(['user_id' => $student->id, 'program_id' => $prog1->id], [
            'training_schedule_id' => $sch1->id,
            'source' => 'b2c',
            'status' => 'active',
            'progress_percent' => 60,
            'enrolled_at' => now()->subDays(10),
        ]);
        AccessExpiration::firstOrCreate(['enrollment_id' => $enrollment1->id], [
            'expires_at' => now()->addDays(355),
            'reason' => 'Aktivasi awal enrollment',
        ]);
        foreach ([$l1, $l2, $l3] as $lesson) {
            LessonProgress::firstOrCreate(
                ['enrollment_id' => $enrollment1->id, 'lesson_id' => $lesson->id],
                ['is_completed' => true, 'watched_seconds' => $lesson->duration_minutes * 60, 'last_accessed_at' => now()->subDays(2), 'completed_at' => now()->subDays(2)]
            );
        }
        $ticket1 = Ticket::firstOrCreate(['enrollment_id' => $enrollment1->id], [
            'ticket_code' => 'NRM-TKT-ALYA01',
            'training_schedule_id' => $sch1->id,
            'user_id' => $student->id,
            'status' => 'valid',
            'issued_at' => now()->subDays(10),
        ]);

        // Sample Completed Enrollment + Approved Certificate for Fajar
        $enrollment2 = Enrollment::firstOrCreate(['user_id' => $student2->id, 'program_id' => $prog1->id], [
            'training_schedule_id' => $sch1->id,
            'source' => 'corporate',
            'status' => 'completed',
            'progress_percent' => 100,
            'enrolled_at' => now()->subDays(30),
            'completed_at' => now()->subDays(5),
        ]);
        AccessExpiration::firstOrCreate(['enrollment_id' => $enrollment2->id], [
            'expires_at' => now()->addDays(335),
            'reason' => 'Aktivasi corporate',
        ]);
        QuizAttempt::firstOrCreate(['quiz_id' => $quiz1->id, 'enrollment_id' => $enrollment2->id, 'attempt_number' => 1], [
            'user_id' => $student2->id,
            'answers' => ['1' => 'B', '2' => 'A', '3' => 'B', '4' => 'B'],
            'score' => 100,
            'is_passed' => true,
            'started_at' => now()->subDays(6)->subMinutes(10),
            'submitted_at' => now()->subDays(6),
        ]);
        Certificate::firstOrCreate(['enrollment_id' => $enrollment2->id], [
            'certificate_number' => 'NCA-2026-01001',
            'user_id' => $student2->id,
            'program_id' => $prog1->id,
            'recipient_name' => $student2->name,
            'final_score' => 100,
            'status' => 'approved',
            'approved_by' => $admin->id,
            'issued_at' => now()->subDays(5),
            'approved_at' => now()->subDays(4),
        ]);

        // 8. Sample Orders, Payments, Invoices
        $orderPaid = Order::firstOrCreate(['order_number' => 'INV-NRM-20261201'], [
            'user_id' => $student->id,
            'type' => 'b2c',
            'subtotal' => 490000,
            'discount' => 0,
            'tax' => 0,
            'total' => 490000,
            'payment_method' => 'manual_transfer',
            'status' => 'paid',
            'paid_at' => now()->subDays(10),
        ]);
        OrderItem::firstOrCreate(['order_id' => $orderPaid->id, 'program_id' => $prog1->id], [
            'training_schedule_id' => $sch1->id,
            'quantity' => 1,
            'unit_price' => 490000,
            'total_price' => 490000,
        ]);
        Payment::firstOrCreate(['order_id' => $orderPaid->id], [
            'method' => 'manual_transfer',
            'reference_number' => 'TRF-BCA-882199',
            'bank_name' => 'BCA',
            'account_name' => 'Alya Maharani',
            'amount' => 490000,
            'status' => 'verified',
            'verified_by' => $finance->id,
            'verified_at' => now()->subDays(10),
        ]);
        Invoice::firstOrCreate(['invoice_number' => 'INV/NCA/2026/00101'], [
            'order_id' => $orderPaid->id,
            'issued_date' => now()->subDays(10),
            'due_date' => now()->subDays(8),
            'amount' => 490000,
            'status' => 'paid',
        ]);

        // Pending manual transfer for Finance verification demo
        $orderPending = Order::firstOrCreate(['order_number' => 'ORD-NRM-20261224'], [
            'user_id' => $student->id,
            'type' => 'b2c',
            'subtotal' => 750000,
            'discount' => 0,
            'tax' => 0,
            'total' => 750000,
            'payment_method' => 'manual_transfer',
            'status' => 'awaiting_verification',
            'notes' => 'Mohon segera diverifikasi untuk cohort Januari.',
        ]);
        OrderItem::firstOrCreate(['order_id' => $orderPending->id, 'program_id' => $prog2->id], [
            'training_schedule_id' => $sch2->id,
            'quantity' => 1,
            'unit_price' => 750000,
            'total_price' => 750000,
        ]);
        Payment::firstOrCreate(['order_id' => $orderPending->id], [
            'method' => 'manual_transfer',
            'reference_number' => 'TRF-MDR-442100',
            'bank_name' => 'Mandiri',
            'account_name' => 'Alya Maharani',
            'amount' => 750000,
            'status' => 'pending',
        ]);
        Invoice::firstOrCreate(['invoice_number' => 'INV/NCA/2026/00102'], [
            'order_id' => $orderPending->id,
            'issued_date' => now(),
            'due_date' => now()->addDays(2),
            'amount' => 750000,
            'status' => 'unpaid',
        ]);

        // 9. Sample Group Booking + Quotation
        $orderCorp = Order::firstOrCreate(['order_number' => 'ORD-CORP-20261220'], [
            'user_id' => $student2->id,
            'company_id' => $company->id,
            'type' => 'corporate',
            'subtotal' => 4900000,
            'discount' => 0,
            'tax' => 0,
            'total' => 4900000,
            'payment_method' => 'manual_transfer',
            'status' => 'awaiting_verification',
        ]);
        OrderItem::firstOrCreate(['order_id' => $orderCorp->id, 'program_id' => $prog3->id], [
            'training_schedule_id' => $sch3->id,
            'quantity' => 5,
            'unit_price' => 980000,
            'total_price' => 4900000,
        ]);
        $booking = GroupBooking::firstOrCreate(['booking_code' => 'GRP-NCA-202601'], [
            'company_id' => $company->id,
            'program_id' => $prog3->id,
            'training_schedule_id' => $sch3->id,
            'order_id' => $orderCorp->id,
            'submitted_by' => $student2->id,
            'pic_name' => 'Ratna Dewi',
            'pic_email' => 'hrd@nusantaradigital.co.id',
            'pic_phone' => '0812-3456-7890',
            'participant_count' => 5,
            'estimated_total' => 4900000,
            'status' => 'quoted',
            'notes' => 'Pengajuan 5 supervisor divisi kreatif dan marketing.',
        ]);
        foreach ([
            ['name' => 'Andi Saputra', 'email' => 'andi.s@nusantaradigital.co.id', 'division' => 'Creative'],
            ['name' => 'Maya Puspita', 'email' => 'maya.p@nusantaradigital.co.id', 'division' => 'Marketing'],
            ['name' => 'Rendra Hakim', 'email' => 'rendra.h@nusantaradigital.co.id', 'division' => 'Product'],
            ['name' => 'Tika Lestari', 'email' => 'tika.l@nusantaradigital.co.id', 'division' => 'Brand'],
            ['name' => 'Bagas Setiawan', 'email' => 'bagas.s@nusantaradigital.co.id', 'division' => 'Sales'],
        ] as $bp) {
            BookingParticipant::firstOrCreate(
                ['group_booking_id' => $booking->id, 'email' => $bp['email']],
                ['name' => $bp['name'], 'division' => $bp['division']]
            );
        }
        Quotation::firstOrCreate(['quotation_number' => 'QTN/NCA/2026/00045'], [
            'group_booking_id' => $booking->id,
            'company_id' => $company->id,
            'issued_date' => now()->subDays(2),
            'valid_until' => now()->addDays(12),
            'amount' => 4900000,
            'status' => 'sent',
            'terms' => 'Pembayaran via transfer bank perusahaan maksimal 14 hari kalender setelah quotation diterbitkan.',
        ]);

        // 10. IHT Leads
        $lead1 = TrainingLead::firstOrCreate(['lead_code' => 'IHT-2026-001'], [
            'company_name' => 'Bank Daerah Jawa Barat',
            'pic_name' => 'Dedi Kurniawan',
            'email' => 'dedi.k@bankdaerah.co.id',
            'phone' => '0812-2200-3300',
            'topic' => 'Executive Communication & Customer Experience',
            'participant_count' => 35,
            'preferred_mode' => 'offline',
            'location' => 'Bandung',
            'preferred_date' => now()->addDays(35),
            'budget_range' => 'Rp 40 - 60 Juta',
            'notes' => 'Membutuhkan pelatihan 2 hari untuk frontliner & branch supervisor.',
            'status' => 'proposal',
            'assigned_to' => $admin->id,
        ]);
        LeadFollowUp::firstOrCreate(['training_lead_id' => $lead1->id, 'summary' => 'Proposal dan silabus awal telah dikirim melalui email dan WhatsApp Sales.'], [
            'user_id' => $admin->id,
            'channel' => 'whatsapp',
            'status_after' => 'proposal',
            'next_follow_up_at' => now()->addDays(2),
        ]);

        TrainingLead::firstOrCreate(['lead_code' => 'IHT-2026-002'], [
            'company_name' => 'PT Sinar Retail Indonesia',
            'pic_name' => 'Linda Hartono',
            'email' => 'linda@sinarretail.id',
            'phone' => '0813-5566-7788',
            'topic' => 'Social Media Content & Short-Video Production',
            'participant_count' => 20,
            'preferred_mode' => 'hybrid',
            'location' => 'Jakarta Selatan',
            'preferred_date' => now()->addDays(45),
            'budget_range' => 'Rp 25 - 35 Juta',
            'status' => 'new',
            'assigned_to' => $admin->id,
        ]);

        // 11. Blog Posts
        Post::firstOrCreate(['slug' => 'membangun-identitas-brand-konsisten-2026'], [
            'author_id' => $trainer1->id,
            'title' => 'Membangun Identitas Brand yang Konsisten di Era Digital',
            'category' => 'Branding',
            'excerpt' => 'Mengapa palet warna, tipografi, dan suara brand yang seragam menjadi keunggulan kompetitif utama bagi bisnis modern.',
            'content' => "Di tengah banjirnya konten digital setiap hari, audiens hanya membutuhkan beberapa detik untuk mengenali apakah sebuah komunikasi berasal dari brand yang terpercaya atau bukan.\n\nLangkah pertama membangun konsistensi adalah menyusun panduan visual yang jelas: tentukan warna primer untuk navigasi dan kredibilitas, warna aksen untuk tombol aksi utama, serta pasangan tipografi yang terbaca di layar mobile maupun desktop.\n\nDengan sistem brand yang terdokumentasi dengan baik, tim marketing, desain, hingga layanan pelanggan dapat bergerak selaras tanpa kehilangan karakter inti perusahaan.",
            'is_published' => true,
            'published_at' => now()->subDays(7),
        ]);

        Post::firstOrCreate(['slug' => 'strategi-corporate-training-terukur'], [
            'author_id' => $trainer3->id,
            'title' => 'Cara Merancang Corporate Training yang Terukur dan Berdampak',
            'category' => 'Corporate Learning',
            'excerpt' => 'Bukan sekadar absen hadir: pastikan setiap program pelatihan perusahaan memiliki evaluasi kuis, proyek praktik, dan sertifikat terverifikasi.',
            'content' => "Banyak perusahaan mengeluarkan anggaran besar untuk pelatihan karyawan namun kesulitan mengukur hasilnya setelah sesi selesai.\n\nPendekatan hybrid yang menggabungkan materi LMS mandiri, sesi praktik live/tatap muka, serta evaluasi nilai minimal 75/100 terbukti meningkatkan retensi belajar secara signifikan.\n\nMelalui dashboard HRD dan verifikasi sertifikat digital bernomor unik, manajemen dapat memantau progres setiap divisi dengan transparan.",
            'is_published' => true,
            'published_at' => now()->subDays(3),
        ]);

        // 12. Notifications & Activity Logs
        AppNotification::firstOrCreate(['user_id' => $student->id, 'title' => 'Selamat datang di Nirmana Creative Academy!'], [
            'body' => 'Progres belajar Anda di Brand Identity & Visual System Mastery sudah mencapai 60%. Lanjutkan ke Modul 2 untuk membuka kuis akhir.',
            'type' => 'info',
            'action_url' => '/belajar/brand-identity-mastery',
        ]);

        ActivityLog::create([
            'user_id' => $superAdmin->id,
            'action' => 'system.seeded',
            'entity_type' => 'System',
            'description' => 'Data awal platform Nirmana Creative Academy berhasil diinisialisasi sesuai System Blueprint Draft 1.0.',
            'ip_address' => '127.0.0.1',
        ]);
    }
}
