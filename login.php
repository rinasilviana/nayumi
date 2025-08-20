<?php
session_start();

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Dummy login admin
  if ($user === 'admin' && $pass === 'admin123') {
    $_SESSION['username'] = 'admin';  // Tambahkan ini
    $_SESSION['role'] = 'admin';
    header("Location: index.php");
    exit;
}
 else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login Admin</title>
  <style>
    body { font-family: sans-serif; padding: 40px; text-align: center; }
    form { display: inline-block; text-align: left; }
    input { display: block; margin: 10px 0; padding: 10px; width: 250px; }
    button { padding: 10px 20px; background: #bf324e; color: white; border: none; cursor: pointer; }
    button:hover { background: #a1233e; }
  </style>
</head>
<body>
  <h2>Login Admin</h2>

  <?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required />
    <input type="password" name="password" placeholder="Password" required />
    <button type="submit">Login</button>
  </form>
</body>
</html>
