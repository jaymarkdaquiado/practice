<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Practice</title>
</head>
<style>
  *{
    margin: 0;
    padding: 0;
  }
</style>
<body style="display: flex; justify-content: center; align-items: center; height: 100vh;">
  <form action="prac.php" method="post" style="border: 1px solid red; border-radius: 10px; padding: 20px; min-width: 350px;">
    <h1 style="text-align: center; margin-bottom: 10px;">Practice</h1>
    <input type="text" name="name" id="" placeholder="Name" style="display: block; font-size: 16px; padding: 5px; outline: none; border: 1px solid black; border-radius: 3px; margin-bottom: 10px; width: 98%; text-align: center;">
    <input type="password" name="password" id="" placeholder="Password" style="display: block; font-size: 16px; padding: 5px; outline: none; border: 1px solid black; border-radius: 3px; margin-bottom: 10px; width: 98%; text-align: center;">
    <button type="submit" name="login" style="width: 100%; background-color: red; color: white; border: 1px solid red; border-radius: 20px; font-size: 15px; padding: 8px;">Log In</button>
  </form>
</body>
</html>

<?php

$serve = 'localhost';
$user = 'root';
$pass = '';
$db = 'test';

$conn = new mysqli($serve, $user, $pass, $db);

if(isset($_POST['login']) && ($_SERVER['REQUEST_METHOD']) === 'POST'){
  $name = filter_var(trim($_POST['name']), FILTER_SANITIZE_SPECIAL_CHARS);
  $password = filter_var(trim($_POST['password']), FILTER_SANITIZE_SPECIAL_CHARS);

  if(empty($name) || empty($password)){
    header("Location: prac.php?empty field");
  }else{
    $prac = $conn->prepare("SELECT * FROM login WHERE username = ? AND password = ?");
    $prac->bind_param("ss", $name, $password);
    $prac->execute();

    $res = $prac->get_result();
    if($res->num_rows > 0 ){
      Header("Location: prac.php?welcome");
    }else{
      Header("Location: prac.php?invalid");
    }

    $prac->close();
    $conn->close();

  }
}
?>