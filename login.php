<?php
include("config.php");
$msg = "";

// login.php
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows>0) {
        $user = $res->fetch_assoc();
        if (password_verify($password,$user['password'])) {
            $_SESSION['user_id']=$user['id'];
            $_SESSION['user']=$user['username'];
            $_SESSION['role']=$user['role'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error="Invalid login!";
}

?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - POS</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="login-box">
    <h2>🔑 Login</h2>
    <form method="POST">
      <label>Username</label>
      <input type="text" name="username" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button type="submit" name="login" class="btn">Login</button>
    </form>
    <p class="error"><?= $msg; ?></p>
  </div>
</body>
</html>
