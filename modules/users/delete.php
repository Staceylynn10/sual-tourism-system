<?php

include "../../includes/session.php";
include "../../includes/db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../../assets/css/dashboard.css">

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid mt-4">

<div class="card shadow border-0">

<div class="card-header py-3">

<h3 class="mb-0">
👤 Add User
</h3>

</div>

<div class="card-body">

<form action="save.php" method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-12 mb-4 text-center">

<label class="form-label fw-semibold">
Profile Picture
</label>

<input
type="file"
name="photo"
class="form-control">

</div>

<div class="col-md-4 mb-3">

<label class="form-label fw-semibold">
First Name
</label>

<input
type="text"
name="fname"
class="form-control"
required>

</div>

<div class="col-md-4 mb-3">

<label class="form-label fw-semibold">
Middle Name
</label>

<input
type="text"
name="middle_name"
class="form-control">

</div>

<div class="col-md-4 mb-3">

<label class="form-label fw-semibold">
Last Name
</label>

<input
type="text"
name="lname"
class="form-control"
required>

</div>

<div class="col-md-4 mb-3">

<label class="form-label fw-semibold">
Suffix
</label>

<input
type="text"
name="suffix"
class="form-control"
placeholder="Jr., Sr., III">

</div>

<div class="col-md-4 mb-3">

<label class="form-label fw-semibold">
Username
</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="col-md-4 mb-3">

<label class="form-label fw-semibold">
Email
</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Password
</label>

<div class="input-group">

<input
type="password"
name="password"
id="userPassword"
class="form-control"
required>

<button
type="button"
class="btn btn-outline-secondary"
id="toggleUserPassword"
aria-label="Show password">

<i class="bi bi-eye"></i>

</button>

</div>

</div>

<div class="col-md-6 mb-4">

<label class="form-label fw-semibold">
Role
</label>

<select
name="role"
class="form-select"
required>

<option value="">Select Role</option>

<option value="Admin">Admin</option>

<option value="Staff">Staff</option>

</select>

</div>

</div>

<button
type="submit"
name="save"
class="btn btn-success">

💾 Save User

</button>

<a
href="index.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

<script>

const userPassword = document.getElementById("userPassword");
const toggleUserPassword = document.getElementById("toggleUserPassword");

toggleUserPassword.addEventListener("click", function(){
    const isPassword = userPassword.type === "password";
    userPassword.type = isPassword ? "text" : "password";
    this.innerHTML = isPassword
        ? '<i class="bi bi-eye-slash"></i>'
        : '<i class="bi bi-eye"></i>';
    this.setAttribute("aria-label", isPassword ? "Hide password" : "Show password");
});

</script>

</body>

</html>