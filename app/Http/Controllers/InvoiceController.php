<?php

namespace App\Http\Controllers;

use App\Models\InvoicePayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{

    public function index()
    {
        $invoices = InvoicePayment::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('invoices.index', compact('invoices'));
    }
    public function create()
    {
        return view('invoices.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'from_name' => 'required',
            'from_address' => 'required',
            'from_contact' => 'nullable',
            'from_number' => 'nullable',
            'to_name' => 'required',
            'to_address' => 'required',
            'to_country' => 'required',
            'currency' => 'required',
            'invoice_date' => 'required|date',
            'billing_period' => 'nullable',
            'status' => 'required',
            'description' => 'required',
            'amount' => 'required|numeric',
            'logo' => 'nullable|image',
            'payment_method' => 'required|string',
            'payment_info' => 'required|string',
            'reference' => 'nullable',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $data['user_id'] = Auth::user()->id;
        $invoiceNo = 'INV-' . now()->format('Ymd') . '-' . random_int(1000, 9999);
        $data['invoice_number'] =  $invoiceNo ;
       // dd($data);
        $invoice = InvoicePayment::create($data);

        return redirect()->route('invoices.pdf', $invoice->id);
    }

    public function pdf($id)
    {
        $invoice = InvoicePayment::findOrFail($id);

        return Pdf::loadView('invoices.pdf', compact('invoice'))
            ->stream('invoice.pdf');
    }

    public function download(InvoicePayment $invoice)
    {
        // Security: only owner can download
        abort_if($invoice->user_id !== Auth::id(), 403);

        return Pdf::loadView('invoices.pdf', compact('invoice'))
            ->download('invoice-'.$invoice->invoice_no.'.pdf');
    }
}
