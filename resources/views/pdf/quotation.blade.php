<!DOCTYPE html>
<html>
<head>
    <title>Quotation</title>
    <style>
        img {
            width: 100%;
        }
    </style>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .quotation {
            border: 1px solid #ccc;
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
        }
        .quotation-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .quotation-header h1 {
            font-size: 24px;
        }
        .quotation-details {
            margin-bottom: 20px;
        }
        .quotation-details p {
            margin: 5px 0;
        }
        .quotation-items {
            margin-bottom: 20px;
        }
        .quotation-items table {
            width: 100%;
            border-collapse: collapse;
        }
        .quotation-items th, .quotation-items td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        .quotation-total {
            text-align: right;
        }
    </style>
</head>
<body>
{{--<img src="{{ asset('assets/images/header.jpg') }}">--}}
<div class="quotation">
    <div class="quotation-header">
        <h1>Quotation</h1>
    </div>
    <div class="quotation-details">
        <p><strong>Client:</strong>{{ $quotation->customer->name }}</p>
        <p><strong>Date:</strong> {{ $quotation->date }}</p>
    </div>
    <div class="quotation-items">
        <table>
            <thead>
            <tr>
                <th>Item</th>
                <th>Description</th>
                <th>Quantity</th>
                <th>Unit Type</th>
                <th>Price</th>
            </tr>
            </thead>
            <tbody>
            @foreach($quotationItems as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->type }}</td>
                <td>{{ $item->price }}</td>
            </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="quotation-total">
        <p><strong>Total:</strong>{{ $quotation->total }}</p>
    </div>
</div>
</body>
</html>