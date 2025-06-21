<?php
    session_start();
    if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true){
        header("location: login.php");
        exit;
    }
?>
<?php
 include "database/dbconnection.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Invalid ID");
}
$sql = "SELECT * FROM employees WHERE id = $id";
$result = mysqli_query($conn, $sql);
$employee = mysqli_fetch_assoc($result);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $emptype = $_POST['emptype'];
    $salary = $_POST['salary'];
    $birthdate = $_POST['birthdate'];

    $updateQ = "UPDATE employees SET 
                    name='$name', 
                    email='$email', 
                    position='$position', 
                    emptype='$emptype', 
                    salary='$salary', 
                    birthdate='$birthdate' 
                  WHERE id = $id";

    if (mysqli_query($conn, $updateQ)) {
        header("Location: employeeList.php");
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
              <a class="nav-link" href="addEmployee.html"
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
              <h3 class="card-title mb-4">Edit Employee</h3>
              <form method="POST">
                <div class="mb-3">
                  <label for="empName" class="form-label">Name</label>
                  <input
                    type="text"
                    class="form-control"
                    id="empName"
                    name="name"
                    value="<?= ($employee['name']) ?>"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label for="empEmail" class="form-label">Email</label>
                  <input
                    type="email"
                    class="form-control"
                    id="empEmail"
                    name="email"
                    value="<?= ($employee['email']) ?>"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label for="empPosition" class="form-label">Position</label>
                  <input
                    type="text"
                    class="form-control"
                    id="empPosition"
                    name="position"
                    value="<?= ($employee['position']) ?>"
                    required
                  />
                </div>
                <div class="mb-3">
                  <label for="empType" class="form-label">Employee Type</label>
                  <select class="form-control" id="empType" name="emptype" required>
                    <option value="Full-time" <?= $employee['emptype'] == 'Full-time' ? 'selected' : '' ?>>Full-time</option>
                    <option value="Part-time" <?= $employee['emptype'] == 'Part-time' ? 'selected' : '' ?>>Part-time</option>
                    <option value="Contract" <?= $employee['emptype'] == 'Contract' ? 'selected' : '' ?>>Contract</option>
                  </select>
                </div>
                <!-- <div class="mb-3">
                  <label for="empSalary" class="form-label"> Base Salary</label>
                  <input
                    type="number"
                    class="form-control"
                    id="empSalary"
                    name="salary"
                    oninput="calculateSalary()"
                    value="<?= ($employee['salary']) ?>"
                    required
                  />
                </div> -->
                <div class="mb-3">
                  <label class="form-label">Calculated Salary</label>
                  <input
                    type="text"
                    class="form-control"
                    name = "salary"
                    id="calculatedSalary"
                    readonly
                    value="<?= ($employee['salary']) ?>"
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
                    id="empDOB"
                    name="birthdate"
                    value="<?= ($employee['birthdate']) ?>"
                    required
                  />
                </div>
                <button type="submit" class="btn btn-primary w-100">
                  <i class="bi bi-pencil-square icon"></i>Save Changes
                </button>
                <a href="employeeList.php" class="btn btn-secondary w-100 mt-2">Back</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="assets/js/main.js"></script>
  </body>
</html>
