<?php
require_once "database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['name']) && isset($_POST['surname']) && isset($_POST['mail']) && isset($_POST['tel']) && isset($_POST['username']) && isset($_POST['password'])) {
    $db = new database("127.0.0.1", "root", "", "user");
    $user = new user(null, $_POST['name'], $_POST['surname'], $_POST['mail'], $_POST['tel'], $_POST['username'], $_POST['password']);
    $db->addUser($user);
    header("Location: profile.php");
    exit();
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
</head>

<body>
  <h1>Sign Up</h1>
  <div class="form-style">
    <form action="" method="post">
      <label for="name" class="index">Name:</label>
      <input type="text" class="value" name="name" required>

      <label for="surname" class="index">Surname:</label>
      <input type="text" class="value" name="surname" required>

      <label for="mail" class="index">Email:</label>
      <input type="email" class="value" name="mail" required>

      <label for="tel" class="index">Telephone:</label>
      <input type="tel" class="value" name="tel" required>

      <label for="username" class="index">Username:</label>
      <input type="text" class="value" name="username" required>

      <label for="password" class="index">Password:</label>
      <input type="password" class="value" name="password" required>

      <input type="submit" value="Sign Up">
    </form>
</body>

</html>