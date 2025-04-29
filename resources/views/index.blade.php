<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        .registerbtn{
            margin-left: 40px;
            text-decoration: none;
            color: white;
            background-color: #4CAF50;
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>

</head>
<body>
    <div class = "container">
        <div class = "topic">
            <h1>E-Store</h1>
        </div>

        <div class = "content">
            <form action = "{{route('CusLogin')}}" method="POST">
                @csrf

                <label>Email:</label>
                <input type = "email" name = "email" required><br><br>

                <label>Password:</label>
                <input type = "password" name = "password" required><br><br>


                <div style = "display: flex;">
                    <input type = "submit" name = "login" value = "Login"> <br>
                    <a class = "registerbtn" href = "{{route('customerRegister')}}">Register Now</a>
                </div>


            </form>
        </div>


    </div>
</body>
</html>
