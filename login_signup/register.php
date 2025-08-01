<?php
require_once "config.php";

$username = $email = $password = $confirm_password = "";
$username_err = $email_err = $password_err = $confirm_password_err = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (empty(trim($_POST["username"]))) {
        $username_err = "Username cannot be blank";
    } else {
        $sql = "SELECT id FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = trim($_POST['username']);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $username_err = "This username is already taken";
                } else {
                    $username = trim($_POST['username']);
                }
            }
        }
        mysqli_stmt_close($stmt);
    }

    if (empty(trim($_POST["email"]))) {
        $email_err = "Email cannot be blank";
    } else {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = trim($_POST['email']);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $email_err = "This email is already taken";
                } else {
                    $email = trim($_POST['email']);
                }
            }
        }
        mysqli_stmt_close($stmt);
    }

    if (empty(trim($_POST['password']))) {
        $password_err = "Password cannot be blank";
    } elseif (strlen(trim($_POST['password'])) < 5) {
        $password_err = "Password must be at least 5 characters";
    } else {
        $password = trim($_POST['password']);
    }

    if ($_POST['password'] !== $_POST['confirm_password']) {
        $password_err = "Passwords do not match";
    }

    if (empty($username_err) && empty($email_err) && empty($password_err)) {
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_email, $param_password);
            $param_username = $username;
            $param_email = $email;
            $param_password = password_hash($password, PASSWORD_DEFAULT);
            if (mysqli_stmt_execute($stmt)) {
                header("location: login.php");
            } else {
                echo "Something went wrong... cannot redirect!";
            }
        }
        mysqli_stmt_close($stmt);
    }

    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up - Code Playground</title>
  <link rel="icon" type="image/x-icon" href="../assets/favicon-196.png" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(135deg, #4ae1ff, #941b8a);
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .signup-wrapper {
      background-color: white;
      padding: 20px 20px;
      border-radius: 10px;
      width: 100%;
      max-width: 360px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .result_msg {
      color: red;
      font-size: 13px;
      margin-top: 3px;
      margin-bottom: 8px;
    }

    .navbar {
      position: absolute;
      top: 0;
      width: 100%;
    }

    #terms {
      font-size: 11px;
    }

    .form-label {
      font-weight: 500;
      margin-bottom: 5px;
    }

    .form-control {
      padding: 8px;
      font-size: 14px;
    }

    .btn {
      padding: 10px;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <nav class="navbar" style="background-color: #3C445C;">
    <div class="container-fluid px-4">
      <a class="navbar-brand text-white" href="../index.html">
        <img src="../assets/icon-rounded-192x192.png" style="height: 40px" alt="logo" />
        Code Playground
      </a>
    </div>
  </nav>

  <div class="signup-wrapper">
    <h4 class="mb-2 text-center">Create Account</h4>
    <form action="" method="post">
      <div class="form-group mb-1">
        <label class="form-label">Username</label>
        <input type="text" class="form-control" name="username" placeholder="Enter username">
        <div class="result_msg"><?php echo $username_err ?></div>
      </div>
      <div class="form-group mb-1">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" placeholder="Enter email">
        <div class="result_msg"><?php echo $email_err ?></div>
      </div>
      <div class="form-group mb-1">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" placeholder="Enter password">
      </div>
      <div class="form-group mb-1">
        <label class="form-label">Confirm Password</label>
        <input type="password" class="form-control" name="confirm_password" placeholder="Confirm password">
        <div class="result_msg"><?php echo $password_err ?></div>
      </div>
      <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="gridCheck">
        <label id="terms" class="form-check-label" for="gridCheck">
          Agree with terms and conditions
        </label>
      </div>
      <button type="submit" class="btn btn-primary w-100">Sign Up</button>
    </form>
    <p class="mt-3 text-center" style="font-size: 13px;">
      Already have an account?
      <a href="login.php" style="color: #083978; font-weight: bold;">Login</a>
    </p>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
