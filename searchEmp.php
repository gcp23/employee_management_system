<?php
    session_start();
    if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true){
        header("location: login.php");
        exit;
    }
?>
<?php
include "database/dbconnection.php";

$search = $_GET['q'] ?? '';
$search = mysqli_real_escape_string($conn, $search);

$sql = "SELECT * FROM employees 
        WHERE name LIKE '%$search%' OR email LIKE '%$search%' 
        LIMIT 0, 5";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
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
    echo "<tr><td colspan='8' class='text-center'>No matching employees found.</td></tr>";
}
?>
<script src="assets/js/main.js"></script>