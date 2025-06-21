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
    <title>Dashboard - EMS</title>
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
      <!-- <h2>Welcome, <span id="userName"><?php echo $_SESSION['email']?> </span>!</h2>
      <p>Admin Dashboard.</p> -->
      <div class="alert alert-dark" role="alert">
  <h4 class="alert-heading">Welcome! to EMS</h4>
  <p>You are logged in into EMS 
     Admin Dashboard as <?php echo $_SESSION['email']?></p>
  <?php
     include "database/dbconnection.php";
    $sql = "select count(*) as empCount from employees";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $empCount = $row['empCount'];
    
  ?>
  <p>Total Employees: <?php echo $empCount;?></p>
</div>
    </div>
    <script src="assets/js/main.js"></script>
  </body>
</html>
