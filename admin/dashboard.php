<?php

include "../includes/session.php";
include "../includes/db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Dashboard</title>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<link
    rel="stylesheet"
    href="../assets/css/dashboard.css?v=3"
>

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main-content">

<?php include "../includes/topbar.php"; ?>

<div class="container-fluid py-4">

<div class="row g-4">

<div class="col-lg-6">

<div class="recent-box">

<h4>Recent Feedback</h4>

<hr>

<?php

$recent = mysqli_query($conn,"
    SELECT *
    FROM feedback
    ORDER BY feedback_id DESC
    LIMIT 5
");

if(mysqli_num_rows($recent) > 0){

    while($row = mysqli_fetch_assoc($recent)){

?>

<div class="dashboard-item">

<div class="item-top">

<strong>
<?php
echo htmlspecialchars(
    $row['fname']." ".$row['lname']
);
?>
</strong>

<span class="rating">
⭐ <?php echo htmlspecialchars($row['rating']); ?>/5
</span>

</div>

<p class="item-message">

<?php

$message = htmlspecialchars($row['message']);

echo strlen($message) > 100
    ? substr($message,0,100)."..."
    : $message;

?>

</p>

<?php if($row['status'] == "Approved"){ ?>

<span class="status-badge approved">
Approved
</span>

<?php }else{ ?>

<span class="status-badge pending">
Pending
</span>

<?php } ?>

</div>

<?php

    }

}else{

?>

<div class="empty-state">

<div>💬</div>

<p>No feedback available.</p>

</div>

<?php

}

?>

</div>

</div>


<div class="col-lg-6">

<div class="recent-box">

<h4>Upcoming Events & Announcements</h4>

<hr>

<?php

$events = mysqli_query($conn,"
    SELECT *
    FROM events
    WHERE (content_type='Event' AND event_date >= CURDATE())
       OR (content_type='Announcement' AND status='Published')
    ORDER BY
        CASE WHEN content_type='Event' THEN event_date ELSE '9999-12-31' END ASC,
        event_id DESC
    LIMIT 5
");

if(mysqli_num_rows($events) > 0){

    while($row = mysqli_fetch_assoc($events)){

?>

<div class="dashboard-item">

<div class="item-top">

<strong>
<?php
echo htmlspecialchars($row['event_name']);
?>
</strong>

</div>

<?php
$type = !empty($row['content_type']) ? $row['content_type'] : 'Event';
$isAnnouncement = $type === 'Announcement';
?>

<p class="event-info">
📌 <?php echo htmlspecialchars($type); ?>
</p>

<?php if(!$isAnnouncement){ ?>

<?php if(!empty($row['event_date'])){ ?>
<p class="event-info">
📅 <?php echo date("F d, Y", strtotime($row['event_date'])); ?>
</p>
<?php } ?>

<?php if(!empty($row['start_time'])){ ?>
<p class="event-info">
🕐 <?php echo date("h:i A", strtotime($row['start_time'])); ?>
<?php if(!empty($row['end_time'])){ ?> - <?php echo date("h:i A", strtotime($row['end_time'])); ?><?php } ?>
</p>
<?php } ?>

<?php if(!empty($row['venue'])){ ?>
<p class="event-info">
📍 <?php echo htmlspecialchars($row['venue']); ?>
</p>
<?php } ?>

<?php } ?>

<span class="status-badge <?php echo $statusClass; ?>">

<?php
echo htmlspecialchars($row['status']);
?>

</span>

</div>

<?php

    }

}else{

?>

<div class="empty-state">

<div>📅</div>

<p>No upcoming events or announcements.</p>

</div>

<?php

}

?>

</div>

</div>

</div>

</div>

</div>

</body>

</html>