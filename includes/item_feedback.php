<?php
include_once __DIR__ . '/feedback_setup.php';

$feedbackType = $feedbackType ?? '';
$feedbackItemId = (int)($feedbackItemId ?? 0);
$feedbackItemName = $feedbackItemName ?? 'this item';
$feedbackMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_item_feedback'])) {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $rating = (int)($_POST['rating'] ?? 0);
    $message = trim($_POST['message'] ?? '');
    $allowedTypes = ['Tourist Spot','Activity','Accommodation'];

    if ($feedbackItemId > 0 && in_array($feedbackType, $allowedTypes, true) && $fname !== '' && $lname !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $rating >= 1 && $rating <= 5 && $message !== '') {
        $stmt = mysqli_prepare($conn, "INSERT INTO feedback (item_type,item_id,fname,lname,email,rating,message,status) VALUES (?,?,?,?,?,?,?,'Pending')");
        mysqli_stmt_bind_param($stmt, 'sisssis', $feedbackType, $feedbackItemId, $fname, $lname, $email, $rating, $message);
        if (mysqli_stmt_execute($stmt)) {
            $feedbackMessage = 'Your review has been submitted and is awaiting approval.';
        } else {
            $feedbackMessage = 'Unable to submit your review right now.';
        }
        mysqli_stmt_close($stmt);
    } else {
        $feedbackMessage = 'Please complete all fields and choose a rating from 1 to 5.';
    }
}

$summary = ['average' => 0, 'total' => 0];
$summaryQuery = mysqli_prepare($conn, "SELECT COUNT(*) AS total, COALESCE(AVG(rating),0) AS average FROM feedback WHERE item_type=? AND item_id=? AND status='Approved'");
mysqli_stmt_bind_param($summaryQuery, 'si', $feedbackType, $feedbackItemId);
mysqli_stmt_execute($summaryQuery);
$summaryResult = mysqli_stmt_get_result($summaryQuery);
if ($summaryResult) $summary = mysqli_fetch_assoc($summaryResult);
mysqli_stmt_close($summaryQuery);

$reviews = mysqli_prepare($conn, "SELECT feedback_id,fname,lname,rating,message,created_at FROM feedback WHERE item_type=? AND item_id=? AND status='Approved' ORDER BY feedback_id DESC");
mysqli_stmt_bind_param($reviews, 'si', $feedbackType, $feedbackItemId);
mysqli_stmt_execute($reviews);
$reviewResult = mysqli_stmt_get_result($reviews);
?>
<section class="item-feedback-section" style="padding:50px 0;">
<style>
.item-feedback-card{background:#fff;border-radius:18px;padding:28px;box-shadow:0 8px 25px rgba(0,0,0,.07);margin-bottom:20px}.item-feedback-summary{display:flex;gap:24px;align-items:center;flex-wrap:wrap}.item-feedback-score{font-size:38px;font-weight:700}.item-feedback-stars{letter-spacing:2px;font-size:20px}.item-feedback-review{border-top:1px solid #eee;padding:18px 0}.item-feedback-form{display:grid;grid-template-columns:1fr 1fr;gap:14px}.item-feedback-form .full{grid-column:1/-1}@media(max-width:700px){.item-feedback-form{grid-template-columns:1fr}.item-feedback-form .full{grid-column:auto}}
</style>
<div class="container">
<div class="item-feedback-card">
<h2>Ratings & Reviews</h2>
<div class="item-feedback-summary">
<div><div class="item-feedback-score"><?php echo number_format((float)$summary['average'],1); ?>/5</div><div class="item-feedback-stars"><?php echo str_repeat('★', (int)round((float)$summary['average'])); ?><?php echo str_repeat('☆', 5-(int)round((float)$summary['average'])); ?></div></div>
<div><strong><?php echo (int)$summary['total']; ?> Reviews</strong><br><span class="text-muted">Reviews for <?php echo htmlspecialchars($feedbackItemName); ?></span></div>
</div>
</div>
<div class="item-feedback-card">
<h3>Leave a Review</h3>
<?php if($feedbackMessage): ?><div class="alert alert-info"><?php echo htmlspecialchars($feedbackMessage); ?></div><?php endif; ?>
<form method="POST" class="item-feedback-form">
<input class="form-control" name="fname" placeholder="First Name" required>
<input class="form-control" name="lname" placeholder="Last Name" required>
<input class="form-control" type="email" name="email" placeholder="Email" required>
<select class="form-select" name="rating" required><option value="">Rating</option><option value="5">★★★★★ 5</option><option value="4">★★★★☆ 4</option><option value="3">★★★☆☆ 3</option><option value="2">★★☆☆☆ 2</option><option value="1">★☆☆☆☆ 1</option></select>
<textarea class="form-control full" name="message" rows="4" placeholder="Write your review..." required></textarea>
<button class="btn btn-primary full" type="submit" name="submit_item_feedback">Submit Review</button>
</form>
</div>
<div class="item-feedback-card">
<h3>What visitors said</h3>
<?php if($reviewResult && mysqli_num_rows($reviewResult) > 0): while($review = mysqli_fetch_assoc($reviewResult)): ?>
<div class="item-feedback-review"><strong><?php echo htmlspecialchars($review['fname'].' '.$review['lname']); ?></strong><div class="item-feedback-stars"><?php echo str_repeat('★',(int)$review['rating']); ?><?php echo str_repeat('☆',5-(int)$review['rating']); ?></div><p class="mb-1"><?php echo nl2br(htmlspecialchars($review['message'])); ?></p><small class="text-muted"><?php echo htmlspecialchars(date('M d, Y', strtotime($review['created_at']))); ?></small></div>
<?php endwhile; else: ?><p class="text-muted mb-0">No approved reviews yet.</p><?php endif; ?>
</div>
</div>
</section>
<?php mysqli_stmt_close($reviews); ?>
