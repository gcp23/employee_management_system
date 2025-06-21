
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
    <title>Employee List - EMS</title>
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
              <a class="nav-link" href="#"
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
        <div class="col-lg-10">
          <div class="card employee-list p-4">
            <div class="d-flex align-items-center mb-4">
              <i class="bi bi-people icon" style="font-size: 2rem"></i>
              <h3 class="ms-2 mb-0 card-title">Employee List</h3>
            </div>
            <div class="mb-3">
              <input
                type="text"
                class="form-control"
                id="searchBox"
                placeholder="Search by name..."
              />
            </div>
            <div id="empTableContainer">
              <table class="table table-hover  mb-0">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Type</th>
                    <th>Salary</th>
                    <th>DOB</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody id="empTableBody">
                  <?php
                    include "database/dbconnection.php";

                   
                    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
                    $limit = 5;
                    $offset = ($page - 1) * $limit;

                  
                    $totalResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM employees");
                    $totalRow = mysqli_fetch_assoc($totalResult);
                    $totalEmployees = $totalRow['total'];
                    $totalPages = ceil($totalEmployees / $limit);

                   
                    $sql = "SELECT * FROM `employees` LIMIT $offset, $limit";
                    $result = mysqli_query($conn, $sql);

                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['position']}</td>
                                    <td>{$row['emptype']}</td>
                                    <td>{$row['salary']}</td>
                                    <td>{$row['birthdate']}</td>
                                    <td>
                                        <a href='updateEmp.php?id={$row['id']}' class='btn btn-sm btn-primary'>
                                            <i class='bi bi-pencil-square'></i> Edit
                                        </a>
                                        <a href='deleteEmp.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure you want to delete this employee?\")'>
                                            <i class='bi bi-trash'></i> Delete
                                        </a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center'>No employees found.</td></tr>";
                    }
                  ?>
                </tbody>
              </table>

              <?php if ($totalPages > 1): ?>
              <div class="mt-3 text-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                  <a href="?page=<?= $i ?>" class="btn btn-sm <?= ($i == $page) ? 'btn-primary' : 'btn-outline-primary' ?> mx-1">
                    <?= $i ?>
                  </a>
                <?php endfor; ?>
              </div>
              <?php endif; ?>
            </div>
            <div id="empListMsg" class="mt-2"></div>
          </div>
        </div>
      </div>
    </div>
    <div
      id="toastContainer"
      class="position-fixed top-0 end-0 p-3"
      style="z-index: 2000"
    ></div>
    <script src="assets/js/main.js"></script>
  </body>
</html>
