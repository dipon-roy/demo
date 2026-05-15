<?php

session_start();

    $isloggedIn =$_SESSION["loggedIn"] ?? false;

    if($isloggedIn)
    {
        $role = $_SESSION["role"];
        if($role == "member")
         {
            header("Location: member_dashboard.php");
        }elseif($role == "librarian")
        {
        
        header("Location: librarian_dashboard.php");
        }
    elseif($role == "admin")
        {
        header("Location: admin_dashboard.php");
        }
}

?>

<!DOCTYPE html>

<html>

<head>
       <link rel="stylesheet" href="../View/css/style.css">
    <title>Login</title>

</head>
<body>

    <div class="container">
        <h1>Welcome to Bashundhara Library</h1>
    </div>


<div class="login-container">

<form method="post" action="../Controller/loginValid.php">

    <?php
        echo "<h1 style='color: red'>
              Login Page
              </h1>";
    ?>

    <table>

        <tr>
            <td>Email:</td>
            <td><input type="email" name="email"></td>
        </tr>
        <tr>
            <td>Password:</td>
            <td><input type="password" name="password"></td>
        </tr>
        <tr>
            <td colspan="2"><a href="registration.php">Not Registered? Register here</a></td>
        </tr>
        <tr>
            <td></td>
            <td>
                <input type="submit" value="Login">
            </td>

        </tr>

    </table>

</form>

</body>
</html>