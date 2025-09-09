<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        header{
            text-align: center;
        }
        .container{
            width: 500px;
            height: 100px;
            box-shadow: 0px 10px 10px 0px red;
            text-align: center;
            margin-left: 500px;
            margin-top: 50px;
           
        }
        .logout{
            padding: 10px 20px;
            background-color: red;
            border-radius: 100px;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <header><h1>welcome</h1></header>
    <div class="container">
        <h1>Hello user</h1>
        <form action="logout.php" method="post">
            <button type="submit" class="logout">logout</button>
        </form>
    </div>
</body>
</html>