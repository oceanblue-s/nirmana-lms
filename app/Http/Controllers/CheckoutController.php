<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\TrainingSchedule;
use App\Services\EnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function show(TrainingSchedule $schedule)
    {
        $schedule->load(['program.category', 'program.trainingMethod', 'trainer']);
        return view('checkout.show', compact('schedule'));
    }

    public function store(Request $request, TrainingSchedule $schedule)
    {
        $schedule->load('program');
        $data = $request->validate([
            'payment_method' => 'required|in:manual_transfer,midtrans',
            'bank_name' => 'nullable|string|max:60',
            'account_name' => 'nullable|string|max:120',
            'reference_number' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $price = $schedule->effective_price;

        $order = Order::create([
            'order_number' => 'ORD-NRM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => $user->id,
            'type' => 'b2c',
            'subtotal' => $price,
            'discount' => 0,
            'tax' => 0,
            'total' => $price,
            'payment_method' => $data['payment_method'],
            'status' => $data['payment_method'] === 'midtrans' ? 'paid' : 'awaiting_verification',
            'notes' => $data['notes'] ?? null,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'program_id' => $schedule->program_id,
            'training_schedule_id' => $schedule->id,
            'quantity' => 1,
            'unit_price' => $price,
            'total_price' => $price,
        ]);

        Invoice::create([
            'invoice_number' => 'INV/NCA/' . now()->format('Y') . '/' . str_pad((string) (Invoice::count() + 100), 5, '0', STR_PAD_LEFT),
            'order_id' => $order->id,
            'issued_date' => now(),
            'due_date' => now()->addDays(2),
            'amount' => $price,
            'status' => $data['payment_method'] === 'midtrans' ? 'paid' : 'unpaid',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'method' => $data['payment_method'],
            'bank_name' => $data['payment_method'] === 'midtrans' ? 'Midtrans Sandbox' : ($data['bank_name'] ?? 'BCA'),
            'account_name' => $data['account_name'] ?? $user->name,
            'reference_number' => $data['reference_number'] ?? ('PAY-' . strtoupper(Str::random(8))),
            'amount' => $price,
            'status' => $data['payment_method'] === 'midtrans' ? 'verified' : 'pending',
            'verified_at' => $data['payment_method'] === 'midtrans' ? now() : null,
            'gateway_payload' => $data['payment_method'] === 'midtrans' ? ['mode' => 'sandbox_simulation', 'status' => 'settlement'] : null,
        ]);

        if ($data['payment_method'] === 'midtrans') {
            EnrollmentService::activateOrder($order);
            return redirect()->route('dashboard')
                ->with('success', "Pembayaran Midtrans (Sandbox) untuk {$order->order_number} berhasil! Akses kelas & tiket QR Anda langsung aktif.");
        }

        return redirect()->route('invoice.show', $order->invoice->id)
            ->with('success', "Order {$order->order_number} berhasil dibuat! Tim Finance akan memverifikasi transfer manual Anda.");
    }

    public function showInvoice(Invoice $invoice)
    {
        $invoice->load(['order.items.program', 'order.items.schedule', 'order.user', 'order.payments', 'company']);
        if (! Auth::user()->canAccessBackoffice() && $invoice->order->user_id !== Auth::id()) {
            abort(403);
        }
        return view('checkout.invoice', compact('invoice'));
    }

    public function showQuotation(Quotation $quotation)
    {
        $quotation->load(['company', 'groupBooking.program', 'groupBooking.schedule', 'groupBooking.participants']);
        return view('checkout.quotation', compact('quotation'));
    }
}
