<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <form action="" method="POST">
        <table>
            <tr>
                <td colspan="2" style="text-align:center; padding-bottom:10px;">
                    <h2 style="color:#333;">Register</h2>
                </td>
            </tr>
            <tr>
                <td>ID</td>
                <td><input type="text" name="id"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="email"></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" name="register" value="Register"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:center; padding-top:10px;">
                    <a href="login.php" style="color:#667eea; text-decoration:none; font-size:14px;">Already have an account? Login</a>
                </td>
            </tr>
        </table>
    </form>

    <?php
    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $dbname = "se08101_SDLC";
    $connect = mysqli_connect($servername, $db_username, $db_password, $dbname);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id       = $_POST["id"];
        $username = $_POST["username"];
        $password = $_POST["password"];
        $email    = $_POST["email"];
        $role     = "user"; // Registration always creates a user role

        // Prepared statement to prevent SQL injection
        $sql = "INSERT INTO users (id, username, password, email, role) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $id, $username, $password, $email, $role);
        $result = mysqli_stmt_execute($stmt);

        if ($result) {
            echo "<div class='message success'>Đăng ký thành công - Registration successful! <a href='login.php'>Login here</a></div>";
        } else {
            echo "<div class='message error'>Đăng ký thất bại - " . mysqli_error($connect) . "</div>";
        }
    }
    ?>
</body>

</html>