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
FROM gallery
WHERE
title LIKE '%$search%'
OR category LIKE '%$search%'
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
SELECT *
FROM gallery
WHERE
title LIKE '%$search%'
OR category LIKE '%$search%'
ORDER BY gallery_id DESC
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

<title>Gallery</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../../assets/css/dashboard.css?v=3">

<style>

.gallery-preview{
    display:flex;
    gap:5px;
    flex-wrap:wrap;
    max-width:230px;
}

.gallery-preview img{
    width:70px;
    height:55px;
    object-fit:cover;
    border-radius:8px;
}

.image-count{
    font-size:12px;
    color:#6c757d;
    margin-top:4px;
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
🖼 Gallery Management
</h2>

<p class="page-subtitle">
Manage tourism photos and gallery images in the Sual Tourism Information Management System.
</p>

</div>

<div class="card">

<div class="card-body p-4">

<div class="d-flex justify-content-between mb-4">

<a
href="add.php"
class="btn btn-success">

+ Add Gallery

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
placeholder="Search Gallery..."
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

<table
class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Images</th>

<th>Title</th>

<th>Category</th>

<th>Status</th>

<th width="180">Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

$gallery_id = $row['gallery_id'];

$imageQuery = "
SELECT image
FROM gallery_images
WHERE gallery_id='$gallery_id'
ORDER BY image_id ASC
";

$imageResult = mysqli_query(
    $conn,
    $imageQuery
);

$imageCount = mysqli_num_rows(
    $imageResult
);

?>

<tr>

<td>

<?php echo $gallery_id; ?>

</td>

<td>

<div class="gallery-preview">

<?php

$previewCount = 0;

while(
    $imageRow = mysqli_fetch_assoc($imageResult)
){

if($previewCount >= 3){
    break;
}

if($imageRow['image'] != ""){

?>

<img
src="../../uploads/<?php echo htmlspecialchars($imageRow['image']); ?>"
alt="Gallery Image">

<?php

$previewCount++;

}

}

?>

</div>

<div class="image-count">

<?php

echo $imageCount;

echo $imageCount == 1
    ? " image"
    : " images";

?>

</div>

</td>

<td>

<strong>

<?php echo htmlspecialchars($row['title']); ?>

</strong>

</td>

<td>

<?php echo htmlspecialchars($row['category']); ?>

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

<span class="badge bg-secondary">
Hidden
</span>

<?php

}

?>

</td>

<td>

<a
href="edit.php?id=<?php echo $gallery_id; ?>"
class="btn btn-warning btn-sm">

✏ Edit

</a>

<a
href="delete.php?id=<?php echo $gallery_id; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this gallery?');">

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
colspan="6"
class="text-center text-muted py-4">

No Galleries Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

<nav class="mt-4">

<ul class="pagination justify-content-center">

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

<?php include "../../includes/footer.php"; ?>

</body>

</html>