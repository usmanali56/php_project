<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container{
            display: flex;
            justify-content: center;
            text-align: center;
           margin-top:120px;
           width: 300px;
           height: 400px;
           box-shadow: 0px 0px 10px 10px green;
           margin-left: 590px;
           border-radius: 10px;
        }
        form{
           display: flex;
           flex-direction: column;
           gap: 20px;
           padding-top: 60px;
        }
        .form-group{
            display: flex;
            flex-direction:column;
            gap: 5px;
        }
        label{
            font-size: 20px;
            padding-right: 150px;
        }
        #register{
            background: blue;
            color: white;
            cursor: pointer;
        }

    </style>
</head>
<body>
    <div class="container" autocomplete="off">
        <form method="post">
<div class="form-group">
    <label for="name">Fullname</label>
    <input type="text" name="name" id="name" required>
</div>
<div class="form-group">
    <label for="email">username</label>
    <input type="email" name="username" id="email" required>
</div>
<div class="form-group">
    <label for="password">password</label>
    <input type="password" name="password" id="password" required>
</div>
<div class="form-group">
    <input type="submit" value="register" name="register" id="register">
</div>
<div class="register-link">
    <p>Already have an account? <a href="index.php">Login now</a></p>
</div>
        </form>
    </div>
</body>
</html>


<?php 
include("connect.php");
if(isset($_POST['register'])){
    $fullname=$_POST['name'];
    $username=$_POST['username'];
    $password=$_POST['password'];
    $query=" INSERT INTO `table1` (`fullname`, `username`, `password`) VALUES ('$fullname', '$username', '$password');";
    $run=mysqli_query($conn, $query);
    if(mysqli_query($conn, $query)){
header("location:index.php");
    }
    else{
        echo "not register successfully";
    }
}

?>