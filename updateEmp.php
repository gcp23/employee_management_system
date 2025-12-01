<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
  header("location: login.php");
  exit;
}

include "database/dbconnection.php";

// Validate ID
$id = $_GET['id'] ?? null;
if (!$id) {
  die("Invalid ID");
}

// Fetch employee data
$sql = "SELECT * FROM employees WHERE id = $id";
$result = mysqli_query($conn, $sql);
$employee = mysqli_fetch_assoc($result);

if (!$employee) {
  die("Employee not found!");
}

// UPDATE EMPLOYEE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $name         = $_POST['name'];
  $email        = $_POST['email'];
  $phone        = $_POST['phone'];
  $department   = $_POST['department'];
  $designation  = $_POST['designation'];
  $basic_salary = $_POST['salary'];
  $gross_salary = $_POST['gross_salary'];
  $joining_date = $_POST['joining_date'];

  // Auto-calculate if empty
  if ($gross_salary == "" || !is_numeric($gross_salary)) {
    $gross_salary = $basic_salary * 1.30;
  }

  $updateQ = "UPDATE employees SET 
                    employee_name='$name',
                    email='$email',
                    phone='$phone',
                    department='$department',
                    designation='$designation',
                    basic_salary='$basic_salary',
                    gross_salary='$gross_salary',
                    joining_date='$joining_date'
                WHERE id = $id";

  if (mysqli_query($conn, $updateQ)) {
    header("Location: employeeList.php");
    exit;
  } else {
    echo "Update failed: " . mysqli_error($conn);
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Employee - EMS</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">EMS</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-house"></i> Home</a></li>
          <li class="nav-item"><a class="nav-link" href="addEmployee.php"><i class="bi bi-person-plus"></i> Add Employee</a></li>
          <li class="nav-item"><a class="nav-link" href="employeeList.php"><i class="bi bi-people"></i> Employee List</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <div class="card">
          <div class="card-body">
            <h3 class="card-title mb-4">Edit Employee</h3>

            <form method="POST">

              <div class="mb-3">
                <label class="form-label">Employee Name</label>
                <input type="text" class="form-control" name="name" value="<?= $employee['employee_name'] ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="<?= $employee['email'] ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" value="<?= $employee['phone'] ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Department</label>
                <input type="text" class="form-control" name="department" value="<?= $employee['department'] ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Designation</label>
                <input type="text" class="form-control" name="designation" value="<?= $employee['designation'] ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Basic Salary</label>
                <input type="number" id="basicSalary" class="form-control" name="salary"
                  value="<?= $employee['basic_salary'] ?>" oninput="calculateGrossSalary()" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Gross Salary (Auto)</label>
                <input type="text" id="grossSalaryOutput" class="form-control" name="gross_salary"
                  value="<?= $employee['gross_salary'] ?>" readonly>
              </div>

              <div class="mb-3">
                <label class="form-label">Date of Joining</label>
                <input type="date" class="form-control" name="joining_date"
                  value="<?= $employee['joining_date'] ?>" required>
              </div>

              <button type="submit" class="btn btn-primary w-100">Save Changes</button>
              <a href="employeeList.php" class="btn btn-secondary w-100 mt-2">Back</a>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>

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