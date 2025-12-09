<?php
require_once "database.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['username']) && isset($_POST['password'])) {
    $db = new database("localhost", "root", "", "user");
    $db->login($_POST['username'], $_POST['password']);
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>log in</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
</head>

<body>
  <h1 class="log">Log In</h1>
  <div class="form-style" class="log">
    <form action="login.php" method="post">
      <label for="username">Username:</label>
      <input type="text" name="username">

      <label for="password">Password:</label>
      <input type="password" name="password">
      <input type="submit" value="Login">
    </form>
    <div><small>Don't have an account?  <a href="index.php">Sign Up Here! </a></small></div>
  </div>
</body>

</html>