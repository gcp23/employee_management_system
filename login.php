<?php
        $login = false;
        $showError = false;       
                if($_SERVER['REQUEST_METHOD'] == 'POST'){
                     include "database/dbconnection.php";

                    $email = $_POST['email'];
                    $password = $_POST['password'];
                    
                    $sql = "SELECT * FROM registration WHERE email = '$email' AND password = '$password'";
                    $result = mysqli_query($conn, $sql);
                   
                    $num = mysqli_num_rows($result);
                   
                    if($num == 1){
                        $login = true;
                       session_start();
                        $_SESSION['loggedin'] = true;
                        $_SESSION['email'] = $email;
                        header("location: dashboard.php");
                       
                    }else{
                        $showError = "Invalid Credentials";
                    
                    }
                }
?>





<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - EMS</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/css/style.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
      rel="stylesheet"
    />
  </head>
  <body class="bg-light">

  <?php
  if($login){
     echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> Login successful. You will be redirecting to the Home page.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>';
  }
  if($showError){
     echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Login Failed</strong> '. $showError . '
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>'  ;
    echo "error" . mysqli_error($conn) . "Please try again";
  }
  ?>

    <h2 class="text-center mt-3">Employee Management System</h2>
    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-md-4">
          <div class="card">
            <div class="card-body">
              <h3 class="card-title text-center mb-4">Login</h3>
              <form id="loginForm" action = "login.php" method = "POST">
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    class="form-control"
                    name = "email"
                    id="email"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input
                    type="password"
                    class="form-control" 
                    name = "password"
                    id="password"
                    required
                  />
                </div>
                <button type="submit" class="btn btn-primary w-100">
                  <i class="bi bi-box-arrow-in-right icon"></i>Login
                </button>
              </form>
              <div class="mt-3 text-center">
                <a href="register.php">Don't have an account? Register</a>
              </div>
              <div id="loginMsg" class="mt-2"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- <script src="assets/js/main.js"></script> -->
  </body>
</html>
