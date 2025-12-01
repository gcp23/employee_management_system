<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
    header("location: login.php");
    exit;
}

include "database/dbconnection.php";

$search = $_GET['q'] ?? '';
$search = mysqli_real_escape_string($conn, $search);

$sql = "SELECT * FROM employees 
        WHERE employee_name LIKE '%$search%' 
        OR email LIKE '%$search%' 
        OR phone LIKE '%$search%' 
        OR department LIKE '%$search%' 
        OR designation LIKE '%$search%'
        LIMIT 0, 10";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['employee_name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['department']}</td>
                <td>{$row['designation']}</td>
                <td>{$row['basic_salary']}</td>
                <td>{$row['gross_salary']}</td>
                <td>{$row['joining_date']}</td>

                <td>
                    <a href='updateEmp.php?id={$row['id']}' class='btn btn-sm btn-primary'>
                        <i class='bi bi-pencil-square'></i> Edit
                    </a>

                    <a href='deleteEmp.php?id={$row['id']}' 
                       class='btn btn-sm btn-danger' 
                       onclick='return confirm(\"Are you sure you want to delete this employee?\")'>
                        <i class='bi bi-trash'></i> Delete
                    </a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='10' class='text-center'>No matching employees found.</td></tr>";
}
