
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register - EMS</title>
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
    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-md-4">
          <div class="card">
            <div class="card-body">
              <h3 class="card-title text-center mb-4">Register</h3>


              <?php
                  include "database/dbconnection.php";

                  if($_SERVER['REQUEST_METHOD'] == 'POST'){
                      $name = $_POST['name'];
                      $email = $_POST['email'];
                      $password = $_POST['password'];
                      $birthdate = $_POST['birthdate'];
                      $position = $_POST['position'];
                      $sql = "INSERT INTO `registration` (`name`, `email`, `password`, `birthdate`, `position`) 
                      VALUES ('$name', '$email' , '$password', '$birthdate', '$position' )";
                      
                      $result = mysqli_query($conn, $sql);
                      if($result){
                          echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> Registration successful. You will be redirecting to the login page.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>';
                          echo '
                          <script>
                              setTimeout(function() {
                                  window.location.href = "login.php";
                              }, 3000); // 3000ms = 3 seconds
                          </script>
                          ';
                          exit();
                        
                      }else{
                          echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Registration Failed</strong> Registration Failed '. mysqli_error($conn) . '
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>';

                      }
    }
              ?>
             <form id="registerForm" action="register.php" method="post">
                <div class="mb-3">
                  <label for="name" class="form-label">Name</label>
                  <input type="text" class="form-control" name = "name" id="name" required />
                </div>
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    class="form-control"
                    name="email"
                    id="email"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input
                    type="password"
                    class="form-control"
                    name="password"    
                    id="password"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label for="dob" class="form-label">Date of Birth</label>
                  <input type="date" class="form-control" name="birthdate" id="dob" required />
                </div>
                <div class="mb-3">
                  <label for="position" class="form-label">Position</label>
                  <input
                    type="text"
                    class="form-control"
                    name="position"
                    id="position"
                    required
                  />
                </div>
                <button type="submit" class="btn btn-success w-100">
                  <i class="bi bi-person-plus icon"></i>Register
                </button>
              </form>
              <div class="mt-3 text-center">
                <a href="login.php">Already have an account? Login</a>
              </div>
              <div id="registerMsg" class="mt-2"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
