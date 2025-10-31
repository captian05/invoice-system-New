@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Invoices</h2>
    <table class="table table-bordered table-striped mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Invoice Number</th>
                <th>Status</th>
                <th>Created</th>
                <th>PDF</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoices as $invoice)
            <tr>
                <td>{{ $invoice->id }}</td>
                <td><a href="{{ route('invoices.show', $invoice->id) }}">{{ $invoice->invoice_number }}</a></td>
                <td>
                    @if ($invoice->status === 'pdf_generated')
                        <span class="badge bg-success">PDF Generated</span>
                    @elseif ($invoice->status === 'sent')
                        <span class="badge bg-primary">Sent</span>
                    @else
                        <span class="badge bg-warning">Pending</span>
                    @endif
                </td>
                <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                <td>
                    @if ($invoice->pdf_path)
                        <a href="{{ Storage::url($invoice->pdf_path) }}" target="_blank" class="btn btn-sm btn-outline-info">View PDF</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $invoices->links() }}
</div>
@endsection
