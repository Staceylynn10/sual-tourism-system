<?php

include "../../includes/session.php";
include "../../includes/db.php";

date_default_timezone_set('Asia/Manila');

$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1){ $page = 1; }
$start = ($page - 1) * $limit;

$where = "
    event_name LIKE '%$search%'
    OR category LIKE '%$search%'
    OR venue LIKE '%$search%'
    OR barangay LIKE '%$search%'
    OR content_type LIKE '%$search%'
";

$countResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM events WHERE $where");
if(!$countResult){ die(mysqli_error($conn)); }
$totalRows = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalRows / $limit);

$query = mysqli_query(
    $conn,
    "SELECT * FROM events WHERE $where ORDER BY event_id DESC LIMIT $start,$limit"
);

if(!$query){ die(mysqli_error($conn)); }

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Events and Announcements</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/dashboard.css?v=3">
</head>
<body>

<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
<?php include "../../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="mb-4">
<h2 class="page-title">📢 Events and Announcements Management</h2>
<p class="page-subtitle">Manage tourism-related events and official announcements in the Sual Tourism Information Management System.</p>
</div>

<div class="card">
<div class="card-body p-4">

<div class="d-flex justify-content-between mb-4">
<a href="add.php" class="btn btn-success">+ Add Event or Announcement</a>
</div>

<form method="GET" class="mb-4">
<div class="search-toolbar">
<input type="text" name="search" class="form-control" placeholder="Search event, announcement, category, venue, or barangay..." value="<?php echo htmlspecialchars($search); ?>">
<button type="submit" class="btn btn-success">Search</button>
<a href="index.php" class="btn btn-outline-secondary">Refresh</a>
</div>
</form>

<p class="page-subtitle">
Showing <strong><?php echo $totalRows == 0 ? 0 : $start + 1; ?></strong> to
<strong><?php echo min($start + $limit, $totalRows); ?></strong> of
<strong><?php echo $totalRows; ?></strong> records.
</p>

<div class="table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr>
<th>ID</th>
<th>Image</th>
<th>Type</th>
<th>Title</th>
<th>Category</th>
<th>Details</th>
<th>Status</th>
<th width="170">Action</th>
</tr>
</thead>
<tbody>

<?php if(mysqli_num_rows($query) > 0): ?>
<?php while($row = mysqli_fetch_assoc($query)): ?>
<?php
    $type = !empty($row['content_type']) ? $row['content_type'] : 'Event';
    $isAnnouncement = $type === 'Announcement';
    $currentStatus = $row['status'];

    if(!$isAnnouncement && !empty($row['event_date']) && !empty($row['start_time']) && !empty($row['end_time'])){
        $startDateTime = new DateTime($row['event_date'].' '.$row['start_time'], new DateTimeZone('Asia/Manila'));
        $endDateTime = new DateTime($row['event_date'].' '.$row['end_time'], new DateTimeZone('Asia/Manila'));
        $now = new DateTime('now', new DateTimeZone('Asia/Manila'));
        if($now < $startDateTime){ $currentStatus = 'Upcoming'; }
        elseif($now <= $endDateTime){ $currentStatus = 'Ongoing'; }
        else{ $currentStatus = 'Finished'; }
    }
?>
<tr>
<td><?php echo $row['event_id']; ?></td>
<td>
<?php if(!empty($row['image'])): ?>
<img src="../../uploads/<?php echo htmlspecialchars($row['image']); ?>" style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
<?php else: ?><span class="text-muted">No Image</span><?php endif; ?>
</td>
<td>
<?php if($isAnnouncement): ?>
<span class="badge bg-info text-dark">Announcement</span>
<?php else: ?>
<span class="badge bg-primary">Event</span>
<?php endif; ?>
</td>
<td><strong><?php echo htmlspecialchars($row['event_name']); ?></strong></td>
<td><?php echo htmlspecialchars($row['category']); ?></td>
<td>
<?php if($isAnnouncement): ?>
<span class="text-muted">Official announcement</span>
<?php else: ?>
<div><?php echo !empty($row['event_date']) ? date('F d, Y', strtotime($row['event_date'])) : 'No date'; ?></div>
<?php if(!empty($row['venue'])): ?><small class="text-muted"><?php echo htmlspecialchars($row['venue']); ?></small><?php endif; ?>
<?php endif; ?>
</td>
<td>
<?php
$statusClass = 'secondary';
if($currentStatus === 'Upcoming'){ $statusClass = 'warning'; }
elseif($currentStatus === 'Ongoing'){ $statusClass = 'success'; }
elseif($currentStatus === 'Published'){ $statusClass = 'success'; }
elseif($currentStatus === 'Hidden'){ $statusClass = 'secondary'; }
?>
<span class="badge bg-<?php echo $statusClass; ?><?php echo $statusClass === 'warning' ? ' text-dark' : ''; ?>">
<?php echo htmlspecialchars($currentStatus); ?>
</span>
</td>
<td>
<a href="edit.php?id=<?php echo $row['event_id']; ?>" class="btn btn-warning btn-sm">✏ Edit</a>
<a href="delete.php?id=<?php echo $row['event_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');">🗑 Delete</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="8" class="text-center text-muted py-4">No Events or Announcements Found</td></tr>
<?php endif; ?>

</tbody>
</table>
</div>

<?php if($totalPages > 1): ?>
<nav class="mt-4">
<ul class="pagination justify-content-center">
<?php for($i=1; $i <= $totalPages; $i++): ?>
<li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
<a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
</li>
<?php endfor; ?>
</ul>
</nav>
<?php endif; ?>

</div>
</div>
</div>
</div>

<?php include "../../includes/footer.php"; ?>
</body>
</html>
