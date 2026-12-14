<?php

include "../../includes/session.php";
include "../../includes/db.php";

$query = "
SELECT
user_logs.*,
admins.fname,
admins.lname
FROM user_logs
LEFT JOIN admins
ON user_logs.admin_id = admins.admin_id
ORDER BY created_at DESC
";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Logs</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css?v=3">

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="mb-4">

<h2 class="page-title">
📋 User Logs
</h2>

<p class="page-subtitle">
View all administrator activities within the system.
</p>

</div>

<div class="card">

<div class="card-body p-4">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>#</th>

<th>Administrator</th>

<th>Module</th>

<th>Action</th>

<th>Date & Time</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td>
<?php echo $row['log_id']; ?>
</td>

<td>

<?php

if($row['fname']!=""){

echo htmlspecialchars($row['fname']." ".$row['lname']);

}else{

echo "<span class='text-muted'>Unknown User</span>";

}

?>

</td>

<td>

<span class="badge bg-primary">
<?php echo htmlspecialchars($row['module']); ?>
</span>

</td>

<td>

<?php echo htmlspecialchars($row['action']); ?>

</td>

<td>

<?php echo date("F d, Y h:i A",strtotime($row['created_at'])); ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center text-muted py-4">

No logs found.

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