<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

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

<body>
    <div class = "container">
        <div class = "topic">
            <h1>Customer Registration</h1>
        </div>

        <div class = "content">

            <form method="POST" action="{{route('customers.store')}}">
                @csrf

                <label>Name</label>
                <input type = "text" name = "name" required><br><br>

                <label>Email:</label>
                <input type = "email" name = "email" required><br><br>

                <label>Gender</label>
                <select name = "gender">
                    <option name = "Male" value = "Male">Male
                    <option name = "Female" value = "Female">Female
                </select><br><br>

                <label>Address</label>
                <input type = "text" name = "address" required><br><br>

                <label>Mobile Number</label>
                <input type = "text" name = "mobile" required><br><br>

                <label>Password:</label>
                <input type = "password" name = "password" required><br><br>
                <div style = "display: flex;">
                    <input type = "submit" value = "Sign Up" name = "signup"><br><br>
                    <a class = "backbtn" href = "{{route('index')}}">Back to Login </a>
                </div>
            </form>
        </div>
    </div>


</body>

</html>
