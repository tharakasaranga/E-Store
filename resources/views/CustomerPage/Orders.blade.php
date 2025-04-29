@extends('CustomerPage.Cuslayout');


@section('content')
    <table border = "1" cellpadding = "8">
        <tr>
            <th>No</th>
            <th>Product Name</th>
            <th>Product Price</th>
            <th>Product Description</th>
            <th>Action</th>
        </tr>

        @foreach($products as $product)
            <tr>
                <td>{{ $product->productId }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->detail }}</td>
                <td>
                    <a href="{{ route('customers.placeOrder', $product->productId) }}">Place Order</a>

                </td>
            </tr>

        @endforeach


    </table>
@endsection
