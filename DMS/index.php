<?php session_start(); ?>
<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Delivery Management System</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="login-container">
  <div class="login-box">
    <h1>DMS</h1>
    <p>Delivery Management System</p>

    <form action="actions/login.php" method="POST">

      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>

      <div class="form-group">
        <label>Role</label>
        <select name="role" required>
          <option value="">Select Role</option>
          <option value="admin">Administrator</option>
          <option value="dispatcher">Dispatcher</option>
          <option value="rider">Rider</option>
          <option value="manager">Manager</option>
        </select>
      </div>

      <button type="submit" class="login-btn">
        Login
      </button>

    </form>

  </div>
</div>

</body>
</html>