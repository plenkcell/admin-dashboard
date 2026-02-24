<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Login</title>

  <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>

  <div class="login-wrapper">

    <div class="logo">
      <img src="assets/images/logo.png">
    </div>

    <div class="brand">My APP Modern 2026</div>

    <div class="login-card">

      <form id="loginForm">

        <div class="input-group">
          <input name="username" placeholder="Username" required>
        </div>

        <div class="input-group">
          <input id="password" type="password" name="password" placeholder="Password" required>
          <span class="toggle-pass" onclick="togglePassword()">SHOW</span>
        </div>

        <div class="remember">
          <input type="checkbox" name="remember">
          Remember me
        </div>

        <button id="loginBtn">Login</button>

      </form>

    </div>
  </div>

  <?php require __DIR__ . '/../app/Views/modal/modal_error_login.php'; ?>

  <script src="assets/js/login.js"></script>

</body>

</html>