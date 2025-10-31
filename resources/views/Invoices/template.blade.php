<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Invoice</title>
  <style>
    body { font-family: sans-serif; }
    table { width: 100%; border-collapse: collapse; }
    td, th { border: 1px solid #000; padding: 5px; }
  </style>
</head>
<body>
  <h2>Invoice #{{ $data['invoice_number'] }}</h2>
  <p>Date: {{ $data['date'] }}</p>

  <table>
    <thead>
      <tr><th>Item</th><th>Qty</th><th>Price</th></tr>
    </thead>
    <tbody>
      @foreach ($data['items'] as $item)
        <tr>
          <td>{{ $item['name'] }}</td>
          <td>{{ $item['qty'] }}</td>
          <td>{{ $item['price'] }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
