<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $r = $con->query("SELECT * FROM users WHERE username='" . $con->real_escape_string($_POST['username']) . "'")->fetch_assoc();
    if ($r && password_verify($_POST['password'], $r['password'])) {
        $_SESSION['uid'] = $r['id']; header('Location: admin.php'); exit;
    } else $err = "Invalid username or password";
}
?>
<!DOCTYPE html>
<html>
<head><title>ResQ Admin Login</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="box" style="max-width:350px;margin-top:80px">
<h2>🚑 ResQ Admin</h2>
<?php if (isset($err)) echo "<p class='err'>$err</p>"; ?>
<form method="post">
<input name="username" placeholder="Username" required><br>
<input name="password" type="password" placeholder="Password" required><br>
<button>Login</button>
</form>
</div>
</body>
</html>
