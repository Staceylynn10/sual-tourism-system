<?php

include "../../includes/session.php";
include "../../includes/db.php";

$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );
}

$limit = 10;

$page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

$countQuery = "
SELECT COUNT(*) AS total
FROM activities a
LEFT JOIN tourist_spots t
ON a.spot_id = t.spot_id
WHERE
a.activity_name LIKE '%$search%'
OR a.description LIKE '%$search%'
OR a.duration LIKE '%$search%'
OR a.price LIKE '%$search%'
OR t.spot_name LIKE '%$search%'
";

$countResult = mysqli_query(
    $conn,
    $countQuery
);

$totalRows = mysqli_fetch_assoc(
    $countResult
)['total'];

$totalPages = ceil(
    $totalRows / $limit
);

$query = "
SELECT
    a.*,
    t.spot_name
FROM activities a
LEFT JOIN tourist_spots t
ON a.spot_id = t.spot_id
WHERE
a.activity_name LIKE '%$search%'
OR a.description LIKE '%$search%'
OR a.duration LIKE '%$search%'
OR a.price LIKE '%$search%'
OR t.spot_name LIKE '%$search%'
ORDER BY a.activity_id DESC
LIMIT $start,$limit
";

$result = mysqli_query(
    $conn,
    $query
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Activities</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../../assets/css/dashboard.css?v=3">

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="mb-4">

<h2 class="page-title">
🎯 Activities Management
</h2>

<p class="page-subtitle">
Manage activities available at tourist destinations in the Sual Tourism Information Management System.
</p>

</div>

<div class="card">

<div class="card-body p-4">

<div class="d-flex justify-content-between mb-4">

<a
href="add.php"
class="btn btn-success">

+ Add Activity

</a>

</div>

<form
method="GET"
class="mb-4">

<div class="search-toolbar">

<input
type="text"
name="search"
class="form-control"
placeholder="Search activity or tourist spot..."
value="<?php echo htmlspecialchars($search); ?>">

<button
type="submit"
class="btn btn-success">

Search

</button>

<a
href="index.php"
class="btn btn-outline-secondary">

Refresh

</a>

</div>

</form>

<p class="page-subtitle">

Showing

<strong>

<?php

echo ($totalRows == 0)
    ? 0
    : $start + 1;

?>

</strong>

to

<strong>

<?php

$end = $start + $limit;

if($end > $totalRows){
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

<th>Activity</th>

<th>Tourist Spot</th>

<th>Duration</th>

<th>Price</th>

<th>Status</th>

<th width="180">Action</th>

</tr>

</thead>

<tbody>

<?php

if($result && mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php echo $row['activity_id']; ?>

</td>

<td>

<?php

$images = mysqli_query(
    $conn,
    "
    SELECT *
    FROM activity_images
    WHERE activity_id='".$row['activity_id']."'
    ORDER BY image_id ASC
    LIMIT 3
    "
);

if($images && mysqli_num_rows($images) > 0){

while($img = mysqli_fetch_assoc($images)){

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

}else{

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

<?php echo htmlspecialchars(
    $row['activity_name']
); ?>

</strong>

</td>

<td>

<?php

if(!empty($row['spot_name'])){

?>

<span class="badge bg-light text-dark border">

📍 <?php echo htmlspecialchars(
    $row['spot_name']
); ?>

</span>

<?php

}elseif($row['spot_id'] === null || $row['spot_id'] === ''){

?>

<span class="text-muted">

Not Connected to a Tourist Spot

</span>

<?php

}else{

?>

<span class="text-danger">

Tourist Spot Deleted

</span>

<?php

}

?>

</td>

<td>

<?php

if(!empty($row['duration'])){

echo htmlspecialchars(
    $row['duration']
);

}else{

echo "—";

}

?>

</td>

<td>

<?php

if(!empty($row['price'])){

echo htmlspecialchars(
    $row['price']
);

}else{

echo "Free Entrance";

}

?>

</td>

<td>

<?php

if($row['status'] == "Open"){

?>

<span class="badge bg-success">
Open
</span>

<?php

}else{

?>

<span class="badge bg-danger">
Closed
</span>

<?php

}

?>

</td>

<td>

<a
href="edit.php?id=<?php echo $row['activity_id']; ?>"
class="btn btn-warning btn-sm">

✏ Edit

</a>

<a
href="delete.php?id=<?php echo $row['activity_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this activity?')">

🗑 Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td
colspan="8"
class="text-center text-muted py-4">

No Activities Found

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

for(
    $i = 1;
    $i <= $totalPages;
    $i++
){

?>

<li
class="page-item <?php if($page == $i) echo 'active'; ?>">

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