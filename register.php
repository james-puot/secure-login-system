<?php
include "db.php";
$message= "";

if (isset($_POST["register"])){
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $password = trim($_POST["password"]);
  $gender = trim($_POST["gender"])??"";
  $course = trim($_POST["course"])??"";

  if ($name===""|| $email==="" || $password==="" || $gender==="" || $course===""){
    $message ="Please fill all the fields";
  } else{
    $hashed = password_hash($password,PASSWORD_DEFAULT);
    $sql= "INSERT INTO users(username,email, password_hash, gender, course)VALUES(?,?,?,?,?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt,"sssss", $name, $email,$hashed,$gender,$course);
    if(mysqli_stmt_execute($stmt)){
      echo $message = "Registered successfully";
    } else{
      echo $message = "Registration failed";
    }
    mysqli_stmt_close($stmt);
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
</head>

<body>
  <form action="" method="POST">
    <input type="text" name="name" id="name" placeholder="Full name">
    <input type="email" name="email" id="email" placeholder="Email">
    <input type="password" name="password" id="password" placeholder="Password">
    <button type="submit" name="register">Register</button>

  </form>
  <p><?php echo $message ?></p>
</body>

</html>