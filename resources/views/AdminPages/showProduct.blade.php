

    @extends('AdminPages.layout');

    @section('content')
        <div class = "container">
            <h1>{{ $product->name }}</h1>

            <p>Price: {{ $product->price }}</p>
            <p>Description : {{ $product->detail }}</p>
            <a href = "{{ route('products.index') }}">Back to Products</a>

        </div>
    @endsection
