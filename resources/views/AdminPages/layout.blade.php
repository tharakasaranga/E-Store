<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        .container {
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .topic {
            margin-bottom: 20px;
            text-align: center;
        }

        .navbars {
            display: flex;
            justify-content: space-around;
            width: 100%;
            background-color: #f1f1f1;
            padding: 10px;
        }

        .navbars div {
            margin: 0 20px;
        }

        .navbars a {
            text-decoration: none;
            color: black;
        }
        .navbars a:hover {
            color: #4CAF50;
        }

        .content{
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 20px;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class = "container">
        <div class = "topic">
            <h1>E-Store</h1>
        </div>


        <div class = "content">
            <div class = "navbars">
                <div>Name</div>
                <div><a href = "{{route('products.index')}}">Products</a></div>
                <div><a href = "{{route('employees.index')}}">Employees</a></div>
                <div><a href = "{{route('index')}}">Logout</a></div>

            </div>
        </div>

        <div class = "content">
            @yield('content')
        </div>

    </div>



</body>

</html>
