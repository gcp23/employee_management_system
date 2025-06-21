<?php
    session_start();
    if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true){
        header("location: login.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Employee - EMS</title>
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
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">EMS</a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="dashboard.php"
                ><i class="bi bi-house icon"></i>Home</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link" href="addEmployee.php"
                ><i class="bi bi-person-plus icon"></i>Add Employee</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link" href="employeeList.php"
                ><i class="bi bi-people icon"></i>Employee List</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link" href="logout.php" id="logoutBtn"
                ><i class="bi bi-box-arrow-right icon"></i>Logout</a
              >
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
              <h3 class="card-title mb-4">Add New Employee</h3>
                <?php
                include "database/dbconnection.php";
                if($_SERVER['REQUEST_METHOD'] == 'POST'){
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $position = $_POST['position'];
                    $emptype = $_POST['emptype'];
                    $salary = $_POST['salary'];
                    $birthdate = $_POST['birthdate'];
                    

                    $sql = "INSERT INTO `employees` (`name`, `email`, `position`, `emptype`, `salary`, `birthdate`, `created_at`) 
                    VALUES ('$name','$email','$position','$emptype','$salary','$birthdate', current_timestamp());";

                    $result = mysqli_query($conn,$sql);

                    if($result){
                         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> Employee added successful. You will be redirecting to the login page.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>';
                    }else{
                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Registration Failed</strong> Could not add  '. mysqli_error($conn) . '
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>'  ;
                    }
                }
                ?>
              <form id="addEmployeeForm" action = "addEmployee.php" method = "POST">
                <div class="mb-3">
                  <label for="empName" class="form-label">Name</label>
                  <input
                    type="text"
                    class="form-control"
                    name = "name"
                    id="empName"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label for="empEmail" class="form-label">Email</label>
                  <input
                    type="email"
                    class="form-control"
                    name = "email"
                    id="empEmail"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label for="empPosition" class="form-label">Position</label>
                  <input
                    type="text"
                    class="form-control"
                     name = "position"
                    id="empPosition"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label for="empType" class="form-label">Employee Type</label>
                  <select class="form-control" name = "emptype" id="empType" required>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Contract">Contract</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label for="empSalary" class="form-label">Base Salary</label>
                  <input
                    type="number"
                    class="form-control"
                    id="baseSalary"
                    oninput="calculateSalary()"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label class="form-label">Calculated Salary</label>
                  <input
                    type="text"
                    class="form-control"
                    name = "salary"
                    id="calculatedSalary"
                    readonly
                    placeholder="Calculated salary will appear here"
                    style="
                      background: rgba(24, 26, 27, 0.5);
                      color: #00bcd4;
                      font-weight: 600;
                    "
                  />
                </div>
                <div class="mb-3">
                  <label for="empDOB" class="form-label">Date of Birth</label>
                  <input
                    type="date"
                    class="form-control"
                    name  = "birthdate"
                    id="empDOB"
                    required
                  />
                </div>
                <button type="submit" class="btn btn-success w-100">
                  <i class="bi bi-person-plus icon"></i>Add Employee
                </button>
              </form>
              <div id="addEmpMsg" class="mt-2"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="assets/js/main.js"></script>
  </body>
</html>
