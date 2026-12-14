<?php
include "../../includes/session.php";
include "../../includes/db.php";
include "../../includes/feedback_setup.php";

if(isset($_POST['update_status'])){
    $feedback_id=(int)$_POST['feedback_id'];
    $status=$_POST['status'] ?? 'Pending';
    if(in_array($status,['Pending','Approved','Rejected'],true)){
        $stmt=mysqli_prepare($conn,"UPDATE feedback SET status=? WHERE feedback_id=?");
        mysqli_stmt_bind_param($stmt,'si',$status,$feedback_id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
    }
    header("Location: index.php"); exit();
}
$search=trim($_GET['search'] ?? '');
$searchSafe=mysqli_real_escape_string($conn,$search);
$limit=10; $page=max(1,(int)($_GET['page'] ?? 1)); $start=($page-1)*$limit;
$where="CONCAT_WS(' ',f.fname,f.lname,f.email,f.item_type) LIKE '%$searchSafe%' OR f.item_id LIKE '%$searchSafe%'";
$count=mysqli_query($conn,"SELECT COUNT(*) total FROM feedback f WHERE $where"); $totalRows=$count?(int)mysqli_fetch_assoc($count)['total']:0; $totalPages=max(1,(int)ceil($totalRows/$limit));
$query="SELECT f.*,
CASE f.item_type
 WHEN 'Tourist Spot' THEN (SELECT spot_name FROM tourist_spots WHERE spot_id=f.item_id LIMIT 1)
 WHEN 'Activity' THEN (SELECT activity_name FROM activities WHERE activity_id=f.item_id LIMIT 1)
 WHEN 'Accommodation' THEN (SELECT accommodation_name FROM accommodations WHERE accommodation_id=f.item_id LIMIT 1)
END AS item_name
FROM feedback f WHERE $where ORDER BY f.feedback_id DESC LIMIT $start,$limit";
$result=mysqli_query($conn,$query); if(!$result) die(mysqli_error($conn));
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Feedback Management</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../../assets/css/dashboard.css?v=3"></head><body>
<?php include "../../includes/sidebar.php"; ?><div class="main-content"><?php include "../../includes/topbar.php"; ?><div class="container-fluid py-4">
<div class="mb-4"><h2 class="page-title">⭐ Feedback & Reviews</h2><p class="page-subtitle">Manage reviews submitted for tourist spots, activities, and accommodations.</p></div>
<div class="card"><div class="card-body p-4"><form method="GET" class="mb-4"><div class="search-toolbar"><input type="text" name="search" class="form-control" placeholder="Search visitor, email, type, or item..." value="<?php echo htmlspecialchars($search); ?>"><button class="btn btn-success">Search</button><a href="index.php" class="btn btn-outline-secondary">Refresh</a></div></form>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Visitor</th><th>Type</th><th>Item</th><th>Rating</th><th>Review</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php if(mysqli_num_rows($result)>0): while($row=mysqli_fetch_assoc($result)): ?><tr>
<td><strong><?php echo htmlspecialchars($row['fname'].' '.$row['lname']); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($row['email']); ?></small></td>
<td><?php echo htmlspecialchars($row['item_type'] ?: 'General'); ?></td>
<td><?php echo htmlspecialchars($row['item_name'] ?: ('#'.$row['item_id'])); ?></td>
<td>⭐ <?php echo (int)$row['rating']; ?>/5</td>
<td style="min-width:220px;max-width:330px;"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
<td><?php echo !empty($row['created_at']) ? htmlspecialchars(date('M d, Y',strtotime($row['created_at']))) : '-'; ?></td>
<td><form method="POST"><input type="hidden" name="feedback_id" value="<?php echo (int)$row['feedback_id']; ?>"><input type="hidden" name="update_status" value="1"><select name="status" class="form-select form-select-sm" onchange="this.form.submit()"><option <?php echo $row['status']==='Pending'?'selected':''; ?>>Pending</option><option <?php echo $row['status']==='Approved'?'selected':''; ?>>Approved</option><option <?php echo $row['status']==='Rejected'?'selected':''; ?>>Rejected</option></select></form></td>
<td><a href="delete.php?id=<?php echo (int)$row['feedback_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this review?');">🗑 Delete</a></td>
</tr><?php endwhile; else: ?><tr><td colspan="8" class="text-center text-muted py-4">No feedback found.</td></tr><?php endif; ?></tbody></table></div>
<?php if($totalPages>1): ?><nav><ul class="pagination justify-content-center"><?php for($i=1;$i<=$totalPages;$i++): ?><li class="page-item <?php echo $i===$page?'active':''; ?>"><a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a></li><?php endfor; ?></ul></nav><?php endif; ?>
</div></div></div></div></body></html>
