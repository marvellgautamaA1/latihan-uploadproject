<?php
session_start();
include 'knksi.php';

if (isset($_SESSION['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        header('Location: indx.php');
        exit;
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}


?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Login</h1>
    <form method="post" action="login.php">
        <table>
            <tr>
                <td><input type="text" name="username" placeholder="Username" required></td>
            </tr>
            <tr>
                <td><input type="password" name="password" placeholder="Password"></td>
            </tr>
            <tr>
                <td><input type="submit" name="LOGIN"></td>
            </tr>
        </table>
    </form>
    <p>Register Akun <a href="register.php">Daftar di sini</a></p>
</body>
</html>