@extends('AdminPages.layout');

@section('content')
    <div class = "container">
        <div>
            <a href = "{{route('employees.create')}}">Enroll new Employee</a>
        </div>

    </div>
    <table border = "1" cellpadding = "20">
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Action</th>
        </tr>

        @foreach ($employees as $employee)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->mobile }}</td>
                <td>
                    <a href = "">Show</a>
                    <a href = "">Edit</a>
                    <form  style="display:inline;" >
                        @csrf
                        @method('DELETE')
                        <input type = "submit" name = "delete" value = "Delete">

                    </form>
                </td>


            </tr>
        @endforeach

    </table>
    </div>


    </div>
@endsection
