
# Employee Management System (EMS)

A simple **web-based Employee Management System** built using **PHP, MySQL, HTML, CSS, Bootstrap, and JavaScript**.
This system allows an admin to manage employees, including adding, updating, deleting, and viewing employee information.

---

## Features

* **User login** with email & password
* **Admin dashboard** for logged-in users

  * Dynamic count of total employees
  * Search employees by name
* **Employee management**

  * Add new employees
  * Update employee information
  * Delete employees
* **Responsive design** using **Bootstrap 5**
* **Pagination** for employee list (10 employees per page)
* Alerts for success/failure messages
* Basic client-side validation and gross salary calculation
* Sample employee data included

---

## Technologies Used

* **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
* **Backend:** PHP
* **Database:** MySQL (via phpMyAdmin)

---

## Database Setup

1. Open **phpMyAdmin**.
2. Create a new database, e.g., `Coditron`.
3. Go to the **Import** tab.
4. Upload the `database.sql` file from the `database/` folder of this project.
5. Click **Go**.

After this, your database will have the following tables with sample data:

* `registration` (stores admin/user login information)
* `employees` (stores employee information including salary and joining date)

---

## How to Run the Project

1. Install [XAMPP](https://www.apachefriends.org/index.html).
2. Move the `CoditronAssign/` folder into `htdocs/`.
3. Start **Apache** and **MySQL** from XAMPP control panel.
4. Open your browser and access the project at:

   ```
   http://localhost/EmployeeManagementSystem/login.php
   ```

---

## Default Test Credentials

* **Email:** `admin@gmail.com`
* **Password:** `admin`

> These credentials work after importing the SQL file.

---

## Assumptions & Limitations

* Passwords are **hashed** using PHP `password_hash()` in the current version.
* Suitable for **demo/testing purposes** only.
* Employee salary **cannot be manually changed** in the update form; gross salary is automatically calculated.
* Client-side validation implemented, but additional server-side validation is recommended for production.
* Search is performed dynamically via AJAX.

---

## Folder Structure

```
CoditronAssign/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
├── database/
│   └── database.sql
├── addEmployee.php
├── employeeList.php
├── updateEmp.php
├── deleteEmp.php
├── dashboard.php
├── login.php
└── logout.php
```

---

## Notes

* Ensure **Bootstrap CSS/JS** and **Bootstrap Icons** are loaded via CDN for proper styling.
* Pagination shows **10 employees per page**.
* Alerts use Bootstrap's **alert-dismissible** for user feedback.

---
