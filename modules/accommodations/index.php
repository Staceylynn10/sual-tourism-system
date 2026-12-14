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
FROM accommodations e
LEFT JOIN tourist_spots t
ON e.spot_id = t.spot_id
WHERE
e.accommodation_name LIKE '%$search%'
OR e.category LIKE '%$search%'
OR e.address LIKE '%$search%'
OR e.barangay LIKE '%$search%'
OR t.spot_name LIKE '%$search%'
";

$countResult = mysqli_query(
    $conn,
    $countQuery
);

if(!$countResult){

    die(mysqli_error($conn));

}

$totalRows = mysqli_fetch_assoc(
    $countResult
)['total'];

$totalPages = ceil($totalRows / $limit);

$query = "

SELECT

e.accommodation_id,
e.accommodation_name,
e.category,
e.description,
e.address,
e.barangay,
e.contact,
e.operating_hours,
e.status,
t.spot_name,

(
    SELECT ai.image
    FROM accommodations_images ai
    WHERE ai.accommodation_id = e.accommodation_id
    ORDER BY ai.image_id ASC
    LIMIT 1
) AS image

FROM accommodations e

LEFT JOIN tourist_spots t
ON e.spot_id = t.spot_id

WHERE

e.accommodation_name LIKE '%$search%'
OR e.category LIKE '%$search%'
OR e.address LIKE '%$search%'
OR e.barangay LIKE '%$search%'
OR t.spot_name LIKE '%$search%'

ORDER BY e.accommodation_id DESC

LIMIT $start,$limit

";

$result = mysqli_query(
    $conn,
    $query
);

if(!$result){

    die(mysqli_error($conn));

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Nearby Accommodation</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../../assets/css/dashboard.css?v=3">

<style>

.accommodation-table th{

    white-space: nowrap;
    font-size:14px;

}

.accommodation-table td{

    vertical-align:middle;

}

.accommodation-image{

    width:70px;
    height:55px;
    object-fit:cover;
    border-radius:10px;

}

.accommodation-name{

    font-weight:600;

}

.barangay-text{

    font-size:14px;
    color:#555;

}

.category-badge{

    font-size:12px;

}

.action-buttons{

    white-space:nowrap;

}

</style>

</head>

<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="mb-4">

<h2 class="page-title">

🏨 Accommodations

</h2>

<p class="page-subtitle">

Manage hotels, resorts, inns, lodges, guesthouses, homestays,
and other accommodation options in the Sual Tourism Information
Management System.

</p>

</div>

<a
href="add.php"
class="btn btn-success rounded-pill px-4">

➕ Add Accommodation

</a>

<form
method="GET"
class="mb-4 mt-4">

<div class="search-toolbar">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by name, category, barangay, or tourist spot..."
value="<?php echo htmlspecialchars($search); ?>">

<button
type="submit"
class="btn btn-success">

🔍 Search

</button>

<a
href="index.php"
class="btn btn-outline-secondary">

Refresh

</a>

</div>

</form>

<div class="d-flex justify-content-between align-items-center mb-3">

<p class="text-muted mb-0">

<?php

if($totalRows == 0){

    echo "No accommodation found.";

}else{

    $end = $start + $limit;

    if($end > $totalRows){

        $end = $totalRows;

    }

    echo "Showing ";

    echo "<strong>".($start + 1)."</strong>";

    echo "–";

    echo "<strong>".$end."</strong>";

    echo " of ";

    echo "<strong>".$totalRows."</strong>";

    echo " accommodation.";

}

?>

</p>

</div>

<div class="table-responsive">

<table
class="table table-hover align-middle accommodation-table">

<thead>

<tr>

<th>Image</th>

<th>Accommodation</th>

<th>Category</th>

<th>Barangay</th>

<th>Nearby Tourist Spot</th>

<th>Status</th>

<th width="160">Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php

if(
    !empty($row['image']) &&
    file_exists("../../uploads/".$row['image'])
){

?>

<img
src="../../uploads/<?php echo htmlspecialchars($row['image']); ?>"
class="accommodation-image"
alt="<?php echo htmlspecialchars($row['accommodation_name']); ?>">

<?php

}else{

?>

<div
class="bg-light rounded d-flex align-items-center justify-content-center"
style="width:70px;height:55px;">

<span
class="text-muted"
style="font-size:11px;">

No Image

</span>

</div>

<?php

}

?>

</td>

<td>

<div class="accommodation-name">

<?php

echo htmlspecialchars(
    $row['accommodation_name']
);

?>

</div>

<?php

if(!empty($row['address'])){

?>

<small class="text-muted">

<?php

echo htmlspecialchars(
    $row['address']
);

?>

</small>

<?php

}

?>

</td>

<td>

<span class="badge bg-primary category-badge">

<?php

echo htmlspecialchars(
    $row['category']
);

?>

</span>

</td>

<td>

<span class="barangay-text">

📍

<?php

echo htmlspecialchars(
    $row['barangay']
);

?>

</span>

</td>

<td>

<?php

if(!empty($row['spot_name'])){

?>

<span>

<?php

echo htmlspecialchars(
    $row['spot_name']
);

?>

</span>

<?php

}else{

?>

<span class="text-muted">

Not linked

</span>

<?php

}

?>

</td>

<td>

<?php

if($row['status'] == "Open"){

?>

<span class="badge bg-success">

● Open

</span>

<?php

}else{

?>

<span class="badge bg-danger">

● Closed

</span>

<?php

}

?>

</td>

<td class="action-buttons">

<a
href="edit.php?id=<?php echo $row['accommodation_id']; ?>"
class="btn btn-warning btn-sm rounded-pill px-3">

✏ Edit

</a>

<a
href="delete.php?id=<?php echo $row['accommodation_id']; ?>"
class="btn btn-danger btn-sm rounded-pill px-3"
onclick="return confirm('Are you sure you want to delete this accommodation?');">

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
colspan="7"
class="text-center text-muted py-5">

<h5 class="mb-2">

No Nearby Accommodation Found

</h5>

<p class="mb-0">

Try searching using another keyword.

</p>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

<?php

if($totalPages > 1){

?>

<nav class="mt-4">

<ul class="pagination justify-content-center">

<?php

if($page > 1){

?>

<li class="page-item">

<a
class="page-link"
href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">

‹

</a>

</li>

<?php

}

?>

<?php

for(
    $i = 1;
    $i <= $totalPages;
    $i++
){

?>

<li
class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">

<a
class="page-link"
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">

<?php echo $i; ?>

</a>

</li>

<?php

}

?>

<?php

if($page < $totalPages){

?>

<li class="page-item">

<a
class="page-link"
href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">

›

</a>

</li>

<?php

}

?>

</ul>

</nav>

<?php

}

?>

</div>

</div>

</body>

</html>