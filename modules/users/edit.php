<?php

include "../../includes/session.php";
include "../../includes/db.php";

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit();
}

$id = mysqli_real_escape_string($conn,$_GET['id']);

$query = mysqli_query($conn,"
SELECT *
FROM admins
WHERE admin_id='$id'
");

if(mysqli_num_rows($query)==0){
    header("Location:index.php");
    exit();
}

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css?v=3">

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid mt-4">

<div class="card shadow border-0">

<div class="card-header py-3">

<h3 class="mb-0">
✏ Edit User
</h3>

</div>

<div class="card-body">

<form
action="update.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="admin_id"
value="<?php echo $row['admin_id']; ?>">

<div class="row">

<div class="col-md-12 text-center mb-4">

<?php if(!empty($row['photo'])){ ?>

<img
src="../../assets/images/users/<?php echo $row['photo']; ?>"
width="120"
height="120"
style="border-radius:50%;object-fit:cover;">

<?php }else{ ?>

<img
src="../../assets/images/users/default.png"
width="120"
height="120"
style="border-radius:50%;object-fit:cover;">

<?php } ?>

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Profile Picture
</label>

<input
type="file"
name="photo"
class="form-control"
accept="image/*">

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Email
</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo $row['email']; ?>"
required>

</div>

<div class="col-md-3 mb-3">

<label class="form-label fw-semibold">
First Name
</label>

<input
type="text"
name="fname"
class="form-control"
value="<?php echo $row['fname']; ?>"
required>

</div>

<div class="col-md-3 mb-3">

<label class="form-label fw-semibold">
Middle Name
</label>

<input
type="text"
name="middle_name"
class="form-control"
value="<?php echo $row['middle_name']; ?>">

</div>

<div class="col-md-3 mb-3">

<label class="form-label fw-semibold">
Last Name
</label>

<input
type="text"
name="lname"
class="form-control"
value="<?php echo $row['lname']; ?>"
required>

</div>

<div class="col-md-3 mb-3">

<label class="form-label fw-semibold">
Suffix
</label>

<input
type="text"
name="suffix"
class="form-control"
value="<?php echo $row['suffix']; ?>"
placeholder="Jr., Sr., III">

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
Role
</label>

<select
name="role"
class="form-select"
required>

<option value="Admin"
<?php if($row['role']=="Admin") echo "selected"; ?>>

Admin

</option>

<option value="Staff"
<?php if($row['role']=="Staff") echo "selected"; ?>>

Staff

</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label fw-semibold">
New Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Leave blank to keep current password">

<small class="text-muted">

Leave blank if you don't want to change the password.

</small>

</div>

</div>

<div class="d-flex gap-2">

<button
type="submit"
name="update"
class="btn btn-success">

💾 Update User

</button>

<a
href="index.php"
class="btn btn-secondary">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</body>

</html>