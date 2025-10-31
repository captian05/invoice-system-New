@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Invoice #{{ $invoice->invoice_number }}</h2>
    <p>Status: {{ ucfirst($invoice->status) }}</p>
    <p>Date: {{ $data['date'] ?? 'N/A' }}</p>
    <p>Customer: {{ $data['customer_name'] ?? 'N/A' }}</p>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['items'] ?? [] as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ $item['price'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Total: ₹{{ $data['total'] ?? 0 }}</h4>
</div>
@endsection
