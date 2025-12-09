<?php
class user
{
  private ?int $userID;
  private string $name;
  private string $surname;
  private string $mail;
  private string $tel;
  private string $username;
  private string $password;

  public function __construct(?int $userID, string $name, string $surname, string $mail, string $tel, string $username, string $password)
  {
    $this->userID = $userID;
    $this->name = $name;
    $this->surname = $surname;
    $this->mail = $mail;
    $this->tel = $tel;
    $this->username = $username;
    $this->password = $password;
  }
  public function getUserID()
  {
    return $this->userID;
  }
  public function getName()
  {
    return $this->name;
  }
  public function getSurname()
  {
    return $this->surname;
  }
  public function getMail()
  {
    return $this->mail;
  }
  public function getTel()
  {
    return $this->tel;
  }
  public function getUsername()
  {
    return $this->username;
  }
  public function getPassword()
  {
    return $this->password;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function setSurname($surname)
  {
    $this->surname = $surname;
  }
  public function setMail($mail)
  {
    $this->mail = $mail;
  }
  public function setTel($tel)
  {
    $this->tel = $tel;
  }
  public function setUsername($username)
  {
    $this->username = $username;
  }
  public function setPassword($password)
  {
    $this->password = $password;
  }
}
