<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
    if(isset($_POST["submit"])){
        $_SESSION['name'] = $_POST['fullname'];
        $_SESSION['age'] = $_POST['age'];
        $_SESSION['citizen'] = $_POST['citizenship'];
        $_SESSION['grade'] = $_POST['gradeLevel'];
        $_SESSION['sex'] = $_POST['sex'];
        $_SESSION['address'] = $_POST['address'];
        $_SESSION['email'] = $_POST['email'];
        $_SESSION['password'] = $_POST['password'];
    }
?>



<center>

<h1>Register</h1>
<form method="post">
    <input type="text" name="fullname" placeholder="Enter your full name:">
    <input type="number" name="age" placeholder="Enter your age:">
    <select name="citizenship" id="Citizen-id" >
        <option value="">Citizenship</option>
        <option value="pinoy">Filipino</option>
        <option value="amerikano">American</option>
        <option value="hapon">Japanese</option>
        <option value="indiano">Indian</option>
        <option value="chino">Chinese</option>
    </select>

    <select name="gradeLevel" id="Grades">
        <option value="11">Grade11</option>
         <option value="12">Grade12</option>
    </select>


    <select name="sex">
        <option value="">Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select>

    <input type="text" name="address" placeholder="Enter your address">
    
 <input type="email" name="email" placeholder="Enter your email">
  <input type="password" name="password" placeholder="Enter your password">

<br>
<br>
<!-- submit -->
<input type="submit" name="submit">

</form>




<?php
if(isset($_POST['login-submit'])){
    $login_email = $_POST['login-email'];
    $login_password = $_POST['login-password'];

    $stored_email = $_SESSION['email'];
    $stored_password = $_SESSION['password'];

    if($login_email == $stored_email && $login_password == $stored_password) {
    $remarks = "Log in successful!!";
    }
    else {
        $remarks = "Log in Failed!!";
    }
}

?>




<hr>

<h1>LOGIN</h1>
<form method="post">
    <input type="email" name="login-email" placeholder="Enter your email">
    <input type="password" name="login-password" placeholder="Enter your password">
    <input type="submit" name="login-submit">
</form>

<br>
<br>

<h2>
    <?= $remarks ?? '' ?>
</h2>
</center>
    <link rel="stylesheet" href="style.css">
</body>
</html>
