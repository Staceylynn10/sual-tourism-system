<?php

include "../../includes/session.php";
include "../../includes/db.php";

$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$limit = 10;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$start = ($page - 1) * $limit;

$countQuery = "
SELECT COUNT(*) AS total
FROM tourist_spots
WHERE
spot_name LIKE '%$search%'
OR category LIKE '%$search%'
OR location LIKE '%$search%'
";

$countResult = mysqli_query($conn, $countQuery);

$totalRows = mysqli_fetch_assoc($countResult)['total'];

$totalPages = ceil($totalRows / $limit);

$query = "
SELECT *
FROM tourist_spots
WHERE
spot_name LIKE '%$search%'
OR category LIKE '%$search%'
OR location LIKE '%$search%'
ORDER BY spot_id DESC
LIMIT $start,$limit
";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tourist Spots</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css?v=2">

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="mb-4">

<h2 class="page-title">
📍 Tourist Spots Management
</h2>

<p class="page-subtitle">
Manage all tourist destinations in the Sual Tourism Information Management System.
</p>

</div>

<div class="card">

<div class="card-body p-4">

<div class="d-flex justify-content-between mb-4">

<a href="add.php" class="btn btn-success">
+ Add Tourist Spot
</a>

</div>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search tourist spot..."
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit" class="btn btn-success">
Search
</button>

<a href="index.php" class="btn btn-outline-secondary">
Refresh
</a>

</div>

</form>

<p class="page-subtitle">

Showing

<strong>
<?php echo ($totalRows == 0) ? 0 : $start + 1; ?>
</strong>

to

<strong>

<?php

$end = $start + $limit;

if ($end > $totalRows) {
    $end = $totalRows;
}

echo $end;

?>

</strong>

of

<strong>
<?php echo $totalRows; ?>
</strong>

records.

</p>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Image</th>

<th>Name</th>

<th>Category</th>

<th>Location</th>

<th>Status</th>

<th width="190">Action</th>

</tr>

</thead>

<tbody>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>

<tr>

<td>
<?php echo $row['spot_id']; ?>
</td>

<td>

<?php

$images = mysqli_query(
    $conn,
    "
    SELECT *
    FROM tourist_images
    WHERE spot_id='" . $row['spot_id'] . "'
    ORDER BY image_id ASC
    LIMIT 3
    "
);

if (mysqli_num_rows($images) > 0) {

    while ($img = mysqli_fetch_assoc($images)) {

?>

<a
href="../../uploads/<?php echo htmlspecialchars($img['image']); ?>"
target="_blank">

<img
src="../../uploads/<?php echo htmlspecialchars($img['image']); ?>"
style="
width:70px;
height:70px;
object-fit:cover;
border-radius:8px;
margin:2px;
border:1px solid #ddd;
">

</a>

<?php

    }

} else {

?>

<span class="text-muted">
No Images
</span>

<?php

}

?>

</td>

<td>

<strong>
<?php echo htmlspecialchars($row['spot_name']); ?>
</strong>

</td>

<td>
<?php echo htmlspecialchars($row['category']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['location']); ?>
</td>

<td>

<?php if ($row['status'] == "Open") { ?>

<span class="badge bg-success">
Open
</span>

<?php } else { ?>

<span class="badge bg-danger">
Closed
</span>

<?php } ?>

</td>

<td>

<a
href="edit.php?id=<?php echo $row['spot_id']; ?>"
class="btn btn-warning btn-sm">

✏ Edit

</a>

<a
href="delete.php?id=<?php echo $row['spot_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this tourist spot?')">

🗑 Delete

</a>

</td>

</tr>

<?php

    }

} else {

?>

<tr>

<td colspan="7" class="text-center text-muted py-4">

No Tourist Spots Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

<nav>

<ul class="pagination pagination-lg justify-content-center mt-4">

<?php

for ($i = 1; $i <= $totalPages; $i++) {

?>

<li class="page-item <?php if ($page == $i) echo 'active'; ?>">

<a
class="page-link"
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">

<?php echo $i; ?>

</a>

</li>

<?php

}

?>

</ul>

</nav>

</div>

</div>

</div>

</div>

</body>

</html>