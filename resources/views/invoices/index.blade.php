@extends('layouts.dashboard')

@section('content')
    <div class="container">

        {{-- Header row --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-white mb-0">Invoices</h3>

            <a href="{{ route('invoices.create') }}"
               class="btn btn-primary">
                + Create Invoice
            </a>
        </div>

        {{-- Card --}}
        <div class="card bg-transparent border border-secondary">
            <div class="card-body p-0">

                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead class="border-bottom border-secondary">
                    <tr>
                        <th>#</th>
                        <th>Invoice No</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th class="text-end">Action</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $invoice->invoice_number ?? 'N/A' }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d') }}
                            </td>

                            <td>
                            <span class="badge bg-{{ $invoice->status === 'paid' ? 'success' : 'secondary' }}">
                                {{ ucfirst($invoice->status) }}
                            </span>
                            </td>

                            <td>
                                {{ $invoice->currency }} {{ number_format($invoice->amount, 2) }}
                            </td>

                            <td class="text-end">
                                <a href="{{ route('invoices.pdf', $invoice->id) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary">
                                    Show PDF
                                </a>

                                <a href="{{ route('invoices.download', $invoice->id) }}"
                                   class="btn btn-sm btn-outline-success ms-1">
                                    Download PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No invoices found.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $invoices->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection
