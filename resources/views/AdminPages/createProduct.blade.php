@extends('AdminPages.layout');

@section('content')
    <div class = "content">
        <h1>Create New Product</h1>
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <label for="name">Product Name:</label>
            <input type="text" name="name" required><br><br>

            <label for="price">Product Price:</label>
            <input type="number" name="price" required><br><br>

            <label for="detail">Product Description:</label>
            <textarea name="detail" required></textarea><br><br>

            <input type="submit" value="Create Product">
            <a href = "{{route('products.index')}}"> Back to Products</a>
        </form>
    </div>



@endsection
