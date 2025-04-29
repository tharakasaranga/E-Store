@extends('Customerpage.Cuslayout');

@section('content')
    <div class="container">
        <form action = "">
            @csrf
            <label>Product Name </label>
            <input type="text" name="name" value="{{ $product->name }}" readonly><br><br>

            <label>Employee Name </label>
            <select name = "emmployee">
            @foreach ($employees as $employee)

                <option value="{{ $employee->name }}">{{ $employee->name }}</option>

            @endforeach

            </select><br><br>

            <label>Product Price </label>
            <input type="text" name="price" value="{{ $product->price }}" readonly><br><br>

            <input type = "submit" name = "submit" value = "Order">
        </form>

@endsection
