<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

date_default_timezone_set("Asia/Manila");

if(!isset($_GET['id'])){

    header("Location: events.php");
    exit();

}

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "
    SELECT *
    FROM events
    WHERE event_id='$id'
    AND status IN ('Upcoming','Ongoing')
    LIMIT 1
    "
);

if(!$query || mysqli_num_rows($query) == 0){

    header("Location: events.php");
    exit();

}

$row = mysqli_fetch_assoc($query);

$imageRows = [];

if(!empty($row['image'])){

    $imageRows[] = [
        'image' => $row['image']
    ];

}

$images = mysqli_query(
    $conn,
    "
    SELECT image_id, event_id, image
    FROM event_images
    WHERE event_id='".$row['event_id']."'
    ORDER BY image_id ASC
    "
);

if($images){

    while($img = mysqli_fetch_assoc($images)){

        if(!empty($img['image'])){

            $exists = false;

            foreach($imageRows as $existing){

                if($existing['image'] === $img['image']){

                    $exists = true;
                    break;

                }

            }

            if(!$exists){

                $imageRows[] = $img;

            }

        }

    }

}

?>

<style>

*{
    box-sizing:border-box;
}

.event-page{
    background:#fff8f8;
    min-height:100vh;
    padding-bottom:50px;
}

.event-hero{
    position:relative;
    width:100%;
    height:500px;
    overflow:hidden;
    background:#eee;
}

.event-hero-image{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

.event-hero-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        to top,
        rgba(0,0,0,.78),
        rgba(0,0,0,.08)
    );
}

.event-hero-content{
    position:absolute;
    left:0;
    right:0;
    bottom:0;
    padding:70px 2vw 50px;
    color:#fff;
}

.event-hero-inner{
    width:98%;
    max-width:2000px;
    margin:auto;
}

.event-category{
    display:inline-flex;
    align-items:center;
    gap:7px;
    background:#f45b63;
    color:#fff;
    padding:10px 20px;
    border-radius:30px;
    font-size:14px;
    font-weight:800;
    margin-bottom:15px;
}

.event-hero h1{
    color:#fff;
    font-size:60px;
    line-height:1.05;
    font-weight:900;
    margin:0 0 12px;
    text-shadow:0 3px 12px rgba(0,0,0,.35);
}

.event-location{
    margin:0;
    font-size:18px;
    font-weight:500;
}

.event-wrapper{
    width:95%;
    max-width:1400px;
    margin:18px auto 0;
}

.content-card{
    background:#fff;
    border-radius:18px;
    border:1px solid #f1dddd;
    box-shadow:0 7px 22px rgba(0,0,0,.06);
    margin-bottom:12px;
    overflow:hidden;
}

.card-heading{
    display:flex;
    align-items:center;
    gap:11px;
    padding:16px 18px 8px;
}

.card-heading-icon{
    width:34px;
    height:34px;
    min-width:34px;
    border-radius:50%;
    background:#fff0f0;
    color:#e24d54;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
}

.card-heading h2{
    color:#d94a4f;
    font-size:17px;
    font-weight:900;
    margin:0;
}

.about-content{
    padding:0 18px 17px;
}

.description-text{
    color:#666;
    font-size:13px;
    line-height:1.6;
    margin:0;
    overflow-wrap:anywhere;
}

.main-grid{
    display:grid;
    grid-template-columns:1fr;
    gap:12px;
    align-items:start;
}

.event-info-content{
    padding:0 18px 18px;
}

.event-info-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    column-gap:28px;
}

.event-info-item{
    display:flex;
    align-items:center;
    gap:11px;
    min-height:62px;
    padding:9px 0;
    border-bottom:1px solid #f0dddd;
}

.event-info-icon{
    width:34px;
    height:34px;
    min-width:34px;
    border-radius:50%;
    background:#fff0f0;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#e24d54;
    font-size:13px;
}

.event-info-text{
    min-width:0;
}

.event-info-text strong{
    display:block;
    color:#444;
    font-size:10px;
    font-weight:800;
    margin-bottom:3px;
}

.event-info-text span{
    display:block;
    color:#666;
    font-size:11px;
    line-height:1.4;
    overflow-wrap:anywhere;
}

.status-upcoming{
    display:inline-block!important;
    width:max-content;
    background:#fff0d6;
    color:#b56b00!important;
    padding:5px 10px;
    border-radius:20px;
    font-size:10px!important;
    font-weight:800;
}

.status-ongoing{
    display:inline-block!important;
    width:max-content;
    background:#e4f7e9;
    color:#21853b!important;
    padding:5px 10px;
    border-radius:20px;
    font-size:10px!important;
    font-weight:800;
}

.gallery-content{
    padding:0 12px 12px;
}

.gallery-grid{
    display:grid;
    grid-template-columns:repeat(5,minmax(0,1fr));
    gap:10px;
}

.gallery-item{
    width:100%;
    height:100px;
    object-fit:cover;
    border-radius:11px;
    display:block;
    border:1px solid #f1dddd;
    transition:.25s;
}

.gallery-item:hover{
    transform:scale(1.02);
}

.event-summary{
    padding:0 10px 10px;
}

.event-summary-card{
    background:#fff;
    border:1px solid #f1dddd;
    border-radius:13px;
    overflow:hidden;
}

.event-summary-image{
    width:100%;
    height:180px;
    object-fit:cover;
    display:block;
}

.event-summary-placeholder{
    width:100%;
    height:180px;
    background:#f8eeee;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#df4b52;
    font-size:45px;
}

.event-summary-body{
    padding:13px 12px;
}

.event-summary-body h3{
    color:#df4b52;
    font-size:17px;
    font-weight:900;
    line-height:1.2;
    margin:0 0 10px;
}

.event-summary-item{
    display:flex;
    align-items:flex-start;
    gap:8px;
    margin-bottom:8px;
}

.event-summary-item i{
    color:#df4b52;
    font-size:11px;
    margin-top:2px;
    min-width:12px;
}

.event-summary-item span{
    color:#666;
    font-size:10px;
    line-height:1.4;
}

.event-summary-item strong{
    color:#444;
}

.back-area{
    display:flex;
    justify-content:flex-start;
    margin-top:-2px;
    margin-bottom:8px;
}

.back-button{
    display:inline-flex;
    align-items:center;
    gap:5px;
    color:#d94a4f;
    border:1px solid #d94a4f;
    padding:7px 13px;
    border-radius:20px;
    text-decoration:none;
    font-size:10px;
    font-weight:800;
    background:#fff;
    transition:.25s;
}

.back-button:hover{
    background:#d94a4f;
    color:#fff;
}

.no-image{
    width:100%;
    height:500px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#eee;
    color:#999;
    font-size:20px;
}

@media(max-width:1000px){

    .main-grid{
        grid-template-columns:1fr;
    }

    .gallery-grid{
        grid-template-columns:repeat(4,1fr);
    }

}

@media(max-width:768px){

    .event-hero{
        height:380px;
    }

    .event-hero h1{
        font-size:39px;
    }

    .event-hero-content{
        padding:40px 20px 30px;
    }

    .event-wrapper{
        width:94%;
    }

    .event-info-grid{
        grid-template-columns:1fr;
    }

    .gallery-grid{
        grid-template-columns:repeat(3,1fr);
    }

}

@media(max-width:480px){

    .event-hero{
        height:320px;
    }

    .event-hero h1{
        font-size:32px;
    }

    .gallery-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .gallery-item{
        height:130px;
    }

}

</style>

<div class="event-page">

<?php if(count($imageRows) > 0){ ?>

<section class="event-hero">

<img
src="../uploads/<?php echo htmlspecialchars($imageRows[0]['image']); ?>"
class="event-hero-image"
alt="<?php echo htmlspecialchars($row['event_name']); ?>">

<div class="event-hero-overlay"></div>

<div class="event-hero-content">

<div class="event-hero-inner">

<?php if(!empty($row['category'])){ ?>

<span class="event-category">

<i class="bi bi-calendar-event-fill"></i>

<?php echo htmlspecialchars($row['category']); ?>

</span>

<?php } ?>

<h1>

<?php echo htmlspecialchars($row['event_name']); ?>

</h1>

<?php if(!empty($row['venue'])){ ?>

<p class="event-location">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($row['venue']); ?>

<?php if(!empty($row['barangay'])){ ?>

, <?php echo htmlspecialchars($row['barangay']); ?>

<?php } ?>

, Sual, Pangasinan

</p>

<?php } ?>

</div>

</div>

</section>

<?php }else{ ?>

<section class="event-hero">

<div class="no-image">

No Image Available

</div>

<div class="event-hero-overlay"></div>

<div class="event-hero-content">

<div class="event-hero-inner">

<?php if(!empty($row['category'])){ ?>

<span class="event-category">

<i class="bi bi-calendar-event-fill"></i>

<?php echo htmlspecialchars($row['category']); ?>

</span>

<?php } ?>

<h1>

<?php echo htmlspecialchars($row['event_name']); ?>

</h1>

<?php if(!empty($row['venue'])){ ?>

<p class="event-location">

<i class="bi bi-geo-alt-fill"></i>

<?php echo htmlspecialchars($row['venue']); ?>

<?php if(!empty($row['barangay'])){ ?>

, <?php echo htmlspecialchars($row['barangay']); ?>

<?php } ?>

, Sual, Pangasinan

</p>

<?php } ?>

</div>

</div>

</section>

<?php } ?>

<div class="event-wrapper">

<div class="content-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-file-text-fill"></i>

</div>

<h2>

About This Event

</h2>

</div>

<div class="about-content">

<?php if(!empty($row['description'])){ ?>

<p class="description-text">

<?php echo nl2br(htmlspecialchars($row['description'])); ?>

</p>

<?php }else{ ?>

<p class="description-text">

No description is currently available for this event.

</p>

<?php } ?>

</div>

</div>

<div class="main-grid">

<div>

<div class="content-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-info-circle-fill"></i>

</div>

<h2>

Event Information

</h2>

</div>

<div class="event-info-content">

<div class="event-info-grid">

<?php if(!empty($row['venue'])){ ?>

<div class="event-info-item">

<div class="event-info-icon">

<i class="bi bi-geo-alt-fill"></i>

</div>

<div class="event-info-text">

<strong>

Venue

</strong>

<span>

<?php echo htmlspecialchars($row['venue']); ?>

<?php if(!empty($row['barangay'])){ ?>

, <?php echo htmlspecialchars($row['barangay']); ?>

<?php } ?>

, Sual, Pangasinan

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['event_date'])){ ?>

<div class="event-info-item">

<div class="event-info-icon">

<i class="bi bi-calendar-event-fill"></i>

</div>

<div class="event-info-text">

<strong>

Date

</strong>

<span>

<?php echo date("F d, Y", strtotime($row['event_date'])); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['start_time']) || !empty($row['end_time'])){ ?>

<div class="event-info-item">

<div class="event-info-icon">

<i class="bi bi-clock-fill"></i>

</div>

<div class="event-info-text">

<strong>

Time

</strong>

<span>

<?php if(!empty($row['start_time'])){ ?>

<?php echo date("g:i A", strtotime($row['start_time'])); ?>

<?php } ?>

<?php if(!empty($row['start_time']) && !empty($row['end_time'])){ ?>

 -

<?php } ?>

<?php if(!empty($row['end_time'])){ ?>

<?php echo date("g:i A", strtotime($row['end_time'])); ?>

<?php } ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['category'])){ ?>

<div class="event-info-item">

<div class="event-info-icon">

<i class="bi bi-tag-fill"></i>

</div>

<div class="event-info-text">

<strong>

Category

</strong>

<span>

<?php echo htmlspecialchars($row['category']); ?>

</span>

</div>

</div>

<?php } ?>

<?php if(!empty($row['status'])){ ?>

<div class="event-info-item">

<div class="event-info-icon">

<i class="bi bi-check-circle-fill"></i>

</div>

<div class="event-info-text">

<strong>

Status

</strong>

<?php if($row['status'] == "Upcoming"){ ?>

<span class="status-upcoming">

Upcoming

</span>

<?php }elseif($row['status'] == "Ongoing"){ ?>

<span class="status-ongoing">

Ongoing

</span>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

<?php if(count($imageRows) > 1){ ?>

<div class="content-card">

<div class="card-heading">

<div class="card-heading-icon">

<i class="bi bi-images"></i>

</div>

<h2>

Gallery

</h2>

</div>

<div class="gallery-content">

<div class="gallery-grid">

<?php foreach($imageRows as $galleryImage){ ?>

<img
src="../uploads/<?php echo htmlspecialchars($galleryImage['image']); ?>"
class="gallery-item"
alt="<?php echo htmlspecialchars($row['event_name']); ?>">

<?php } ?>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<div class="back-area">

<a
href="events.php"
class="back-button">

<i class="bi bi-arrow-left"></i>

Back to Events

</a>

</div>

</div>

</div>

<?php include "../includes/public_footer.php"; ?>

</div>

</body>
</html>