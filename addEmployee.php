<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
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

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>

<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">EMS</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-house"></i> Home</a></li>
          <li class="nav-item"><a class="nav-link" href="addEmployee.php"><i class="bi bi-person-plus"></i> Add Employee</a></li>
          <li class="nav-item"><a class="nav-link" href="employeeList.php"><i class="bi bi-people"></i> Employee List</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ADD EMPLOYEE FORM -->
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <div class="card">
          <div class="card-body">
            <h3 class="card-title mb-4">Add New Employee</h3>

            <?php
            include "database/dbconnection.php";

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {

              $name         = $_POST['name'];
              $email        = $_POST['email'];
              $phone        = $_POST['phone'];
              $department   = $_POST['department'];
              $designation  = $_POST['designation'];
              $basic_salary = $_POST['salary'];
              $gross_salary = $_POST['gross_salary'];
              $joining_date = $_POST['joining_date'];

              if ($gross_salary == "" || !is_numeric($gross_salary)) {
                $gross_salary = $basic_salary * 1.30;
              }

              $sql = "INSERT INTO employees 
                    (employee_name, email, phone, department, designation, basic_salary, gross_salary, joining_date)
                    VALUES
                    ('$name', '$email', '$phone', '$department', '$designation', '$basic_salary', '$gross_salary', '$joining_date')";

              $result = mysqli_query($conn, $sql);


              if ($result) {
                echo '<div class="alert alert-success alert-dismissible fade show">
                                <strong>Success!</strong> Employee added successfully.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                              </div>';
              } else {
                echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
              }
            }
            ?>

            <!-- FORM START -->
            <form method="POST" action="addEmployee.php">

              <div class="mb-3">
                <label class="form-label text-white">Employee Name</label>
                <input type="text" class="form-control" name="name" required />
              </div>

              <div class="mb-3">
                <label class="form-label text-white">Email</label>
                <input type="email" class="form-control" name="email" required />
              </div>

              <div class="mb-3">
                <label class="form-label text-white">Phone</label>
                <input type="text" class="form-control" name="phone" required />
              </div>

              <div class="mb-3">
                <label class="form-label text-white">Department</label>
                <input type="text" class="form-control" name="department" required />
              </div>

              <div class="mb-3">
                <label class="form-label text-white">Designation</label>
                <input type="text" class="form-control" name="designation" required />
              </div>

              <div class="mb-3">
                <label class="form-label text-white">Basic Salary</label>
                <input
                  type="number"
                  class="form-control"
                  id="basicSalary"
                  name="salary"
                  oninput="calculateGrossSalary()"
                  required />
              </div>

              <div class="mb-3">
                <label class="form-label text-white">Gross Salary (Auto)</label>
                <input
                  type="text"
                  class="form-control"
                  id="grossSalaryOutput"
                  name="gross_salary"
                  readonly />
              </div>

              <div class="mb-3">
                <label class="form-label text-white">Date of Joining</label>
                <input type="date" class="form-control" name="joining_date" required />
              </div>

              <button type="submit" class="btn btn-success w-100">
                <i class="bi bi-person-plus"></i> Add Employee
              </button>
            </form>
            <!-- FORM END -->

          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- JS FILE -->
  <script>
    function calculateGrossSalary() {
      let base = parseFloat(document.getElementById("basicSalary").value);

      if (!base || base <= 0) {
        document.getElementById("grossSalaryOutput").value = "";
        return;
      }

      let hra = base * 0.20;
      let allowance = base * 0.10;
      let gross = base + hra + allowance;

      document.getElementById("grossSalaryOutput").value = gross.toFixed(2);
    }
  </script>
</body>

</html>