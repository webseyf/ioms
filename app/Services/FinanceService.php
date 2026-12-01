<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class FinanceService
{
    public function convertQuotationToInvoice(Quotation $quotation, User $actor): Invoice
    {
        return DB::transaction(function () use ($quotation, $actor) {
            $quotation = Quotation::with('items')->lockForUpdate()->findOrFail($quotation->id);

            if ($quotation->status === 'converted' || $quotation->invoice()->exists()) {
                throw new RuntimeException("Quotation {$quotation->quotation_number} has already been converted to an invoice.");
            }

            if ($quotation->status !== 'approved') {
                throw new RuntimeException("Only approved quotations can be converted to invoices (current status: {$quotation->status}).");
            }

            $invoice = Invoice::create([
                'invoice_number' => 'INV-'.date('Y').'-'.strtoupper(Str::random(5)),
                'quotation_id' => $quotation->id,
                'guest_id' => $quotation->guest_id,
                'customer_name' => $quotation->customer_name,
                'customer_email' => $quotation->customer_email,
                'customer_phone' => $quotation->customer_phone,
                'customer_organization' => $quotation->customer_organization,
                'issue_date' => now()->toDateString(),
                'due_date' => now()->addDays(14)->toDateString(),
                'subtotal' => $quotation->subtotal,
                'discount_amount' => $quotation->discount_amount,
                'tax_rate' => $quotation->tax_rate,
                'tax_amount' => $quotation->tax_amount,
                'total_amount' => $quotation->total_amount,
                'paid_amount' => 0,
                'outstanding_balance' => $quotation->total_amount,
                'status' => 'sent',
                'notes' => $quotation->notes,
                'created_by' => $actor->id,
            ]);

            foreach ($quotation->items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->total,
                ]);
            }

            $quotation->update(['status' => 'converted']);

            AuditService::log('quotation.converted', $quotation, null, ['invoice_id' => $invoice->id, 'invoice_number' => $invoice->invoice_number], "Converted quotation {$quotation->quotation_number} to invoice {$invoice->invoice_number}");

            return $invoice;
        });
    }

    public function recordPayment(array $data, ?User $actor = null): Payment
    {
        return DB::transaction(function () use ($data, $actor) {
            $invoice = ! empty($data['invoice_id'])
                ? Invoice::lockForUpdate()->findOrFail($data['invoice_id'])
                : null;

            $amount = (float) $data['amount'];
            if ($amount <= 0) {
                throw new RuntimeException('Payment amount must be greater than zero.');
            }

            if ($invoice && $amount > (float) $invoice->outstanding_balance) {
                throw new RuntimeException("Payment amount ({$amount} ETB) exceeds outstanding balance ({$invoice->outstanding_balance} ETB).");
            }

            $method = $data['payment_method'] ?? 'cash';
            $isDemoGateway = str_ends_with($method, '_demo');
            $status = $data['payment_status'] ?? 'successful';

            $payment = Payment::create([
                'payment_reference' => 'PAY-'.strtoupper(Str::random(8)),
                'transaction_id' => 'TXN-'.strtoupper(Str::random(10)),
                'invoice_id' => $invoice?->id,
                'reservation_id' => $data['reservation_id'] ?? $invoice?->reservation_id,
                'payer_name' => $data['payer_name'] ?? $invoice?->customer_name ?? 'Walk-in Guest',
                'amount' => $amount,
                'payment_method' => $method,
                'payment_status' => $status,
                'is_demo_gateway' => $isDemoGateway,
                'paid_at' => $status === 'successful' ? now() : null,
                'notes' => $data['notes'] ?? ($isDemoGateway ? 'Recorded via Sandbox Demonstration Payment Gateway' : null),
                'recorded_by' => $actor?->id,
            ]);

            if ($status === 'successful') {
                if ($invoice) {
                    $newPaid = round((float) $invoice->paid_amount + $amount, 2);
                    $outstanding = max(0, round((float) $invoice->total_amount - $newPaid, 2));
                    $invoice->update([
                        'paid_amount' => $newPaid,
                        'outstanding_balance' => $outstanding,
                        'status' => $outstanding <= 0 ? 'paid' : 'partially_paid',
                    ]);
                }

                if ($payment->reservation) {
                    $res = $payment->reservation;
                    $res->update([
                        'paid_amount' => round((float) $res->paid_amount + $amount, 2),
                    ]);
                }

                Transaction::create([
                    'transaction_reference' => 'TRX-'.strtoupper(Str::random(8)),
                    'payment_id' => $payment->id,
                    'type' => 'income',
                    'category' => $invoice ? 'Invoice Payment' : 'Reservation Payment',
                    'amount' => $amount,
                    'currency' => 'ETB',
                    'description' => "Payment {$payment->payment_reference} from {$payment->payer_name}".($isDemoGateway ? ' [DEMO GATEWAY]' : ''),
                    'transaction_date' => now()->toDateString(),
                    'recorded_by' => $actor?->id,
                ]);
            }

            AuditService::log('payment.recorded', $payment, null, $payment->toArray(), "Recorded {$status} payment {$payment->payment_reference} ({$amount} ETB)");

            return $payment;
        });
    }
}
