<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('restaurant', 'subscription.plan')->orderByDesc('issued_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return Inertia::render('Admin/Invoices/Index', [
            'invoices' => $query->paginate(25)->withQueryString(),
            'filters' => $request->only('status'),
        ]);
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('restaurant', 'subscription.plan');

        return Inertia::render('Admin/Invoices/Show', [
            'invoice' => $invoice,
        ]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,sent,paid,overdue,cancelled',
        ]);

        $invoice->update($validated);

        if ($validated['status'] === 'paid' && !$invoice->paid_at) {
            $invoice->update(['paid_at' => now()]);
        }

        return back()->with('success', 'Status faktury zmieniony.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Faktura usunięta.');
    }
}
