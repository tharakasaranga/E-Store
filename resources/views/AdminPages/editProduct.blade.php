@extends('AdminPages.layout');

@section('content')
    <div class = "content">
        <h1>Edit Product</h1>
        <form action="{{ route('products.update', $product->productId) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="name">Product Name:</label>
            <input type="text" name="name" value="{{ $product->name }}" required><br><br>

            <label for="price">Product Price:</label>
            <input type="number" name="price" value="{{ $product->price }}" required><br><br>

            <label for="detail">Product Description:</label>
            <textarea name="detail" required>{{ $product->detail }}</textarea><br><br>

            <input type="submit" value="Update Product">
            <a href = "{{route('products.index')}}"> Back to Products</a>
        </form>
    </div>




@endsection
