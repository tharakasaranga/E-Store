<style>
    .backbtn{
        margin-left: 20px;
        text-decoration: none;
        color: white;
        background-color: #4CAF50;
        padding: 10px 20px;
        border-radius: 5px;
    }
</style>

@extends('AdminPages.layout');

@section('content')
    <h1>Enroll a new Employee</h1>

    <form action = "{{route('employees.store')}}"  method = "POST">
        @csrf

        <label>Name</label>
        <input type="text" name="name" required><br><br>

        <label>Email</label>
        <input type="email" name="email" required><br><br>

        <label>Gender</label>
        <select name = "gender">
            <option name = "Male" value = "Male">Male</option>
            <option name = "Female" value = "Female">Female</option>
        </select><br><br>



        <label>Address</label>
        <input type="text" name="address" required><br><br>

        <label>Mobile Number</label>
        <input type="text" name="mobile" required><br><br>

        <label>Password</label>
        <input type="text" name="password" required><br><br>

        <label>Role</label>
        <select name = "role">
            <option name = "admin" value = "Admin">Admin
            <option name = "employee" value = "employee">Employee
        </select><br><br>


        <div style = "display: flex;">
            <input type ="submit" name = "enroll" value = "Enroll"><br><br>
            <a class = "backbtn" href = "{{route('employees.index')}}">Back to Employee Page </a>
        </div>

    </form>
@endsection
