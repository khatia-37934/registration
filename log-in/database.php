<?php
require "user.php";
class database
{
  private $conn;
  public function __construct($host, $dbname, $username, $password)
  {
    $this->conn = new mysqli($host, $dbname, $username, $password);
  }
  public function addUser(user $user)
  {
    $stmt = $this->conn->prepare("INSERT INTO user (name, surname, mail, tel, username, password) VALUES (?, ?, ?, ?, ?, ?)");
    $name = $user->getName();
    $surname = $user->getSurname();
    $mail = $user->getMail();
    $tel = $user->getTel();
    $username = $user->getUsername();
    $password = $user->getPassword();

    $stmt->bind_param("ssssss", $name, $surname, $mail, $tel, $username, $password);
    $stmt->execute();
    $stmt->close();
  }
  public function login($username, $password)
  {
    $stmt = $this->conn->prepare("SELECT * FROM user WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
      header("Location: profile.php");
      exit();
    } else {
      echo "<script>alert('User not found! Please register first.'); window.location.href='index.php';</script>";


    }
  }
}
