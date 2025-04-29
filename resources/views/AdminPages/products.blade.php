@extends('AdminPages.layout');


@section('content')
    <a href = "{{route('products.create')}}"> Create New Product</a>

    <table border = "1" cellpadding = "8">
        <tr>
            <th>Product ID</th>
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
                    <a href="{{ route('products.edit', $product->productId) }}">Edit</a>
                    <a href = "{{route('products.show',$product->productId)}}">Show</a>
                    <form action="{{ route('products.destroy', $product->productId) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>

                </td>
            </tr>

        @endforeach


    </table>
@endsection
