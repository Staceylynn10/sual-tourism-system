<?php

include "../../includes/session.php";
include "../../includes/db.php";



if($_SESSION['role'] != "Admin"){
    header("Location: ../../admin/dashboard.php");
    exit();
}

$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
}

$query = "
SELECT *
FROM admins
WHERE
fname LIKE '%$search%'
OR middle_name LIKE '%$search%'
OR lname LIKE '%$search%'
OR suffix LIKE '%$search%'
OR email LIKE '%$search%'
ORDER BY admin_id DESC
";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css?v=3">

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="mb-4">

<h2 class="page-title">
👤 Users Management
</h2>

<p class="page-subtitle">
Manage user accounts in the Sual Tourism Information Management System.
</p>

</div>

<div class="card">

<div class="card-body p-4">

<div class="d-flex justify-content-between mb-4">

<a href="add.php" class="btn btn-success">
+ Add User
</a>

</div>

<form method="GET" class="mb-4">

<div class="search-toolbar">

<input
type="text"
name="search"
class="form-control"
placeholder="Search User..."
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit" class="btn btn-success">
Search
</button>

<a href="index.php" class="btn btn-outline-secondary">
Refresh
</a>

</div>

</form>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>Picture</th>
<th>Full Name</th>
<th>Email</th>
<th>Role</th>
<th width="180">Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php

if(!empty($row['photo'])){

?>

<img
src="../../assets/images/users/<?php echo $row['photo']; ?>"
style="width:60px;height:60px;border-radius:50%;object-fit:cover;">

<?php

}else{

?>

<img
src="../../assets/images/users/default.png"
style="width:60px;height:60px;border-radius:50%;object-fit:cover;">

<?php

}

?>

</td>

<td>

<strong>

<?php

echo $row['fname'];

if(!empty($row['middle_name'])){
    echo " ".$row['middle_name'];
}

echo " ".$row['lname'];

if(!empty($row['suffix'])){
    echo " ".$row['suffix'];
}

?>

</strong>

</td>

<td>

<?php echo $row['email']; ?>

</td>

<td>

<?php if($row['role']=="Admin"){ ?>

<span class="badge bg-danger">
Admin
</span>

<?php }else{ ?>

<span class="badge bg-success">
Staff
</span>

<?php } ?>

</td>

<td>

<a
href="edit.php?id=<?php echo $row['admin_id']; ?>"
class="btn btn-warning btn-sm">
✏ Edit
</a>

<a
href="delete.php?id=<?php echo $row['admin_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this user?')">
🗑 Delete
</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center text-muted py-4">

No Users Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

</body>

</html>