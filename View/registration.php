<?php
    include "../Controller/RegistrationValid.php";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <Script src ="../Controller/JS/CheckEmail.js"> </Script>
    <link rel="stylesheet" href="../View/css/style.css">
    <title>Registration</title>
</head>
<body>
        <div class="container">
            <h1>Weclome to Bashundhara Library</h1>
        </div>

        <div class="form-container">
        <form method = "post" action="../Controller/RegistrationValid.php">
            <h1>Registration</h1>

            <table>
                <tr>
                    <td><p style = 'color: red '>*Required Field </p></td><br>
                </tr>
                <tr>
                    <td> <label for ="name">Name: </label></td>
                    <td> <input type ="text" id = "name" name = "name"></td>
                    <td> <p style = 'color: red'>*</p> </td>
                </tr>

                <tr>
                    <td> <label for ="email">Email: </label></td>
                    <td> <input type = "email" id="email" name ="email" onkeyup="CheckEmail()"></td>
                    <td> <p id="userresponse"> </p></td>
                </tr>

                <tr>
                    <td> <label for ="phone">Phone:</label></td>
                    <td> <input type = "text" id="phone" name ="phone"></td>
                </tr>

                <tr>
                    <td> <label for ="password">Password</label></td>
                    <td> <input type = "password" id="password" name ="password"></td>
                </tr>

                <tr>
                    <td> <label for="role">Role:</label></td>
                    <td>
                        <select id="role" name="role">
                            <option value="member">member</option>
                            <option value="librarian">librarian</option>
                            <option value="admin">admin</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td><label for="date">Creation Date:</label></td>
                    <td><input type="date" id="date" name="date"></td>
                </tr>

                <tr>
                    <td colspan="2"><a href="login.php">Already Registered? Login here</a></td>
                </tr>
                
                <tr>
                    <td></td>
                    <td><input type = "submit" id = "submit" name = "submit" value="Submit"> </td>
                </tr>

            </table>
        </form>
        </div>


</body>
</html>