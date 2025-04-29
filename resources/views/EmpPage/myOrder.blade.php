@extends('EmpPage.layout');

@section('content')
    <h1>Order Details</h1>
    <form>
        @csrf
        <table border="1" cellpadding = "10">
            <tr>
                <th>No</th>
                <th>Product Name</th>
                <th>Detail</th>
                <th>Price</th>
                <th>Customer Name</th>
                <th>Customer Address</th>
                <th>Customer Mobile No</th>
                <th>Date</th>
            </tr>

        </table>

    </form>
@endsection
