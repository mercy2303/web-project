<?php include "db.php"; ?>


<?php
$success = false;

$fullname = "";
$email = "";
$password = "";

$nameError = "";
$emailError = "";
$passwordError = "";

if (isset($_POST['register'])) {

    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($fullname)) {
        $nameError = "Full name is required";
    }

    if (empty($email)) {
        $emailError = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format";
    }

    if (empty($password)) {
        $passwordError = "Password is required";
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must be at least 6 characters";
    }

    if ($nameError === "" && $emailError === "" && $passwordError === "") {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <style>
    body { font-family: Arial; }
    .container {
      width: 400px;
      margin: 50px auto;
      padding: 25px;
      background: #e8eae5;
      border-radius: 20px;
      text-align: center;
    }
    input {
      width: 90%;
      padding: 8px;
      margin-top: 10px;
    }
    button {
      margin-top: 15px;
      padding: 10px 20px;
    }
    .error {
      color: red;
      font-size: 13px;
      text-align: left;
      margin-left: 5%;
    }
    .success {
      color: green;
      font-weight: bold;
      margin-top: 15px;
    }
    .result {
      margin-top: 20px;
      border-top: 1px solid #aaa;
      padding-top: 15px;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Registration</h2>

  <form method="POST">
 
    <input type="text" name="fullname" placeholder="Full Name"
           value="<?php echo htmlspecialchars($fullname); ?>">
    <?php if ($nameError): ?>
      <div class="error"><?php echo $nameError; ?></div>
    <?php endif; ?>

    <input type="email" name="email" placeholder="Email"
           value="<?php echo htmlspecialchars($email); ?>">
    <?php if ($emailError): ?>
      <div class="error"><?php echo $emailError; ?></div>
    <?php endif; ?>

   
    <input type="password" name="password" placeholder="Password">
    <?php if ($passwordError): ?>
      <div class="error"><?php echo $passwordError; ?></div>
    <?php endif; ?>

    <button type="submit" name="register">Register</button>
  </form>

<?php
  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (fullname, email, password)
        VALUES ('$fullname', '$email', '$hashedPassword')";

if (mysqli_query($conn, $sql)) {
    $success = true;
} else {
    $emailError = "Email already exists";
}

?>
</div>

</body>
</html>
