<?php
session_start();
include 'db_connect.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $conn->real_escape_string(trim($_POST['username']));
    $pass = $conn->real_escape_string(trim($_POST['password']));

    $sql = "SELECT * FROM users WHERE username='$user' AND password='0192023a7bbd73250516f069df18b500'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $_SESSION['loggedIn'] = true;
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "❌ Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Fabbies Catering</title>
<style>
body { background: url("lo.jpg") no-repeat center center fixed; background-size: cover; font-family: Arial; display:flex; justify-content:center; align-items:center; height:100vh; }
.box { background: rgba(255,255,0,0.9); padding:30px; border-radius:10px; width:350px; text-align:center; }
input { width:100%; padding:10px; margin:8px 0; border-radius:5px; border:1px solid #ccc; }
button { width:100%; padding:10px; border:none; border-radius:5px; background:#007bff; color:white; }
button:hover { background:#0056b3; }
</style>
</head>
<body>
<div class="box">
<h2>FABBIES CATERINGS</h2>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
</form>
</div>
</body>
</html>
