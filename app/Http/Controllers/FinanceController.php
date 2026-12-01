<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Transaction;
use App\Services\AuditService;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class FinanceController extends Controller
{
    public function index(): View
    {
        $quotations = Quotation::with('items')->latest()->get();
        $invoices = Invoice::with(['items', 'quotation'])->latest()->get();
        $payments = Payment::with('invoice')->latest()->get();
        $transactions = Transaction::latest('transaction_date')->take(25)->get();

        $summary = [
            'total_invoiced' => Invoice::sum('total_amount'),
            'total_collected' => Payment::where('payment_status', 'successful')->sum('amount'),
            'outstanding' => Invoice::sum('outstanding_balance'),
            'pending_quotes' => Quotation::whereIn('status', ['draft', 'sent', 'approved'])->count(),
        ];

        return view('finance.index', compact('quotations', 'invoices', 'payments', 'transactions', 'summary'));
    }

    public function storeQuotation(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'customer_organization' => ['nullable', 'string', 'max:255'],
            'item_description' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data) {
            $subtotal = round((float) $data['quantity'] * (float) $data['unit_price'], 2);
            $tax = round($subtotal * ((float) $data['tax_rate'] / 100), 2);
            $total = round($subtotal + $tax, 2);

            $quote = Quotation::create([
                'quotation_number' => 'QT-'.date('Y').'-'.strtoupper(Str::random(5)),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'customer_organization' => $data['customer_organization'] ?? null,
                'issue_date' => now()->toDateString(),
                'expiry_date' => now()->addDays(30)->toDateString(),
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'tax_rate' => $data['tax_rate'],
                'tax_amount' => $tax,
                'total_amount' => $total,
                'status' => 'approved',
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
                'approved_by' => auth()->id(),
            ]);

            QuotationItem::create([
                'quotation_id' => $quote->id,
                'description' => $data['item_description'],
                'quantity' => $data['quantity'],
                'unit_price' => $data['unit_price'],
                'total' => $subtotal,
            ]);

            AuditService::log('quotation.created', $quote);
        });

        return back()->with('success', 'Quotation created and approved.');
    }

    public function convertToInvoice(Quotation $quotation, FinanceService $service): RedirectResponse
    {
        try {
            $invoice = $service->convertQuotationToInvoice($quotation, auth()->user());

            return back()->with('success', "Quotation {$quotation->quotation_number} converted to Invoice {$invoice->invoice_number}.");
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function recordPayment(Request $request, FinanceService $service): RedirectResponse
    {
        $data = $request->validate([
            'invoice_id' => ['required', 'exists:invoices,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'in:cash,bank_transfer,telebirr_demo,chapa_demo,cbe_birr_demo,card_demo'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $payment = $service->recordPayment($data, auth()->user());

            return back()->with('success', "Payment {$payment->payment_reference} recorded successfully.");
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function printInvoice(Invoice $invoice): View
    {
        $invoice->load(['items', 'payments', 'quotation']);

        return view('finance.invoice-print', compact('invoice'));
    }

    public function printQuotation(Quotation $quotation): View
    {
        $quotation->load('items');

        return view('finance.quotation-print', compact('quotation'));
    }
}
