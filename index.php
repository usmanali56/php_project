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
           height: 300px;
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
        #login{
            background: blue;
            color: white;
            cursor: pointer;
        }

    </style>
</head>
<body>
    <div class="container">
        <form method="post">
<div class="form-group">
    <label for="email">username</label>
    <input type="email" name="username" id="email" required>
</div>
<div class="form-group">
    <label for="password">password</label>
    <input type="password" name="password" id="password" required>
</div>
<div class="form-group">
    <input type="submit" value="login" name="btnlogin" id="login">
</div>
<div class="register-link">
    <p>Dont't have an account? <a href="register.php">Register now</a></p>
</div>
        </form>
    </div>
</body>
</html>
<?php 
include("connect.php");
if(isset($_POST['btnlogin'])){
    $username=($_POST['username']);
     $password=($_POST['password']);
     $query="select * from table1 where username='$username' or password='$password'";
     $run=mysqli_query($conn, $query);
     $row=mysqli_fetch_assoc($run);
     if(mysqli_num_rows($run)>0){
        if($password==$row['password']){
            header("location:home.php");
        }
        else{
            echo "password not found";
        }
     }
}

?>