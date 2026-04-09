<?php 
session_start();
require_once '../fungsi/helper.php';
if (isset($_SESSION['admin'])) header("Location: dashboard.php");

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (loginAdmin($_POST['username'], $_POST['password'])) header("Location: dashboard.php");
    else $error = "Username / Password salah";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <style>
        body { max-width:400px; margin:50px auto; font-family:Arial; }
        input { width:100%; padding:8px; margin:10px 0; }
        button { width:100%; background:#2196F3; color:white; padding:10px; border:none; }
        .error { background:#f8d7da; color:#721c24; padding:10px; }
    </style>
</head>
<body>
    <h1>Login Admin</h1>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
</body>
</html>