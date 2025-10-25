<?php
session_start();
include 'db_connect.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $conn->real_escape_string($_POST['username']);
    $pass = md5(trim($_POST['password']));

    $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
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
<html>
<head>
<title>Login</title>
<style>
body {font-family:Arial; display:flex; justify-content:center; align-items:center; height:100vh; background:#eee;}
.box {background:#fff;padding:30px;border-radius:10px; width:350px; text-align:center; box-shadow:0 5px 15px rgba(0,0,0,0.2);}
input,button{width:100%; padding:10px;margin:8px 0;border-radius:5px;border:1px solid #ccc;}
button{background:#007bff;color:white;border:none;}
button:hover{background:#0056b3;}
</style>
</head>
<body>
<div class="box">
<h2>FABBIES CATERINGS</h2>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
</form>
</div>
</body>
</html>
