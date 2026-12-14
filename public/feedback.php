<?php

include "../includes/public_header.php";
include "../includes/public_navbar.php";
include "../includes/db.php";

$bannerImage = "sual-feedback-banner.jpg";
$pageTitle = "Visitor Feedback";
$pageSubtitle = "Share your experience and help us improve tourism in the Municipality of Sual.";

include "../includes/page_banner.php";

$success = false;

if(isset($_POST['submit'])){

    $fname = mysqli_real_escape_string(
        $conn,
        trim($_POST['fname'] ?? '')
    );

    $lname = mysqli_real_escape_string(
        $conn,
        trim($_POST['lname'] ?? '')
    );

    $email = mysqli_real_escape_string(
        $conn,
        trim($_POST['email'] ?? '')
    );

    $rating = (int)($_POST['rating'] ?? 0);

    $message = mysqli_real_escape_string(
        $conn,
        trim($_POST['message'] ?? '')
    );

    if(
        $fname != "" &&
        $lname != "" &&
        $email != "" &&
        $rating >= 1 &&
        $rating <= 5 &&
        $message != ""
    ){

        $sql = "
        INSERT INTO feedback
        (
            fname,
            lname,
            email,
            rating,
            message,
            status
        )
        VALUES
        (
            '$fname',
            '$lname',
            '$email',
            '$rating',
            '$message',
            'Pending'
        )
        ";

        if(mysqli_query($conn,$sql)){

            $feedback_id = mysqli_insert_id($conn);

            if(
                isset($_FILES['images']) &&
                isset($_FILES['images']['name'])
            ){

                $total = count(
                    $_FILES['images']['name']
                );

                $allowed = [
                    'jpg',
                    'jpeg',
                    'png',
                    'gif',
                    'webp'
                ];

                for(
                    $i = 0;
                    $i < $total;
                    $i++
                ){

                    if(
                        $_FILES['images']['error'][$i] != 0
                    ){
                        continue;
                    }

                    $originalName =
                        basename(
                            $_FILES['images']['name'][$i]
                        );

                    $extension =
                        strtolower(
                            pathinfo(
                                $originalName,
                                PATHINFO_EXTENSION
                            )
                        );

                    if(
                        !in_array(
                            $extension,
                            $allowed
                        )
                    ){
                        continue;
                    }

                    $baseName =
                        pathinfo(
                            $originalName,
                            PATHINFO_FILENAME
                        );

                    $safeName =
                        preg_replace(
                            '/[^A-Za-z0-9_-]/',
                            '_',
                            $baseName
                        );

                    $filename =
                        time()
                        . "_"
                        . $i
                        . "_"
                        . uniqid()
                        . "_"
                        . $safeName
                        . "."
                        . $extension;

                    $target =
                        "../uploads/"
                        . $filename;

                    if(
                        move_uploaded_file(
                            $_FILES['images']['tmp_name'][$i],
                            $target
                        )
                    ){

                        $filenameSafe =
                            mysqli_real_escape_string(
                                $conn,
                                $filename
                            );

                        mysqli_query(
                            $conn,
                            "
                            INSERT INTO feedback_images
                            (
                                feedback_id,
                                image
                            )
                            VALUES
                            (
                                '$feedback_id',
                                '$filenameSafe'
                            )
                            "
                        );

                    }

                }

            }

            $success = true;

        }

    }

}

?>

<style>

.feedback-page{
    padding:70px 0;
    background:#f8f9fa;
}

.feedback-form-card{
    background:#fff;
    border-radius:20px;
    padding:35px;
    box-shadow:0 8px 30px rgba(0,0,0,.07);
}

.feedback-form-card h2{
    font-size:28px;
    font-weight:700;
    margin-bottom:8px;
}

.feedback-form-subtitle{
    color:#777;
    margin-bottom:30px;
}

.feedback-form-card label{
    font-weight:600;
    margin-bottom:7px;
}

.feedback-form-card .form-control,
.feedback-form-card .form-select{
    border-radius:10px;
    padding:11px 14px;
    border:1px solid #ddd;
}

.feedback-form-card .form-control:focus,
.feedback-form-card .form-select:focus{
    border-color:#198754;
    box-shadow:0 0 0 .15rem rgba(25,135,84,.12);
}

.feedback-submit{
    border:none;
    border-radius:30px;
    padding:13px 25px;
    font-weight:600;
    background:#198754;
    color:#fff;
    width:100%;
}

.feedback-submit:hover{
    opacity:.9;
}

.review-section-title{
    font-size:28px;
    font-weight:700;
    margin-bottom:6px;
}

.review-section-subtitle{
    color:#777;
    margin-bottom:25px;
}

.review-card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    margin-bottom:20px;
    box-shadow:0 6px 25px rgba(0,0,0,.06);
}

.review-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:15px;
    margin-bottom:12px;
}

.review-name{
    font-size:18px;
    font-weight:700;
    margin:0;
}

.review-stars{
    margin-top:5px;
    font-size:17px;
    letter-spacing:1px;
}

.review-message{
    color:#555;
    line-height:1.7;
    margin-bottom:18px;
}

.review-photos{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:8px;
}

.review-photo{
    width:100%;
    height:90px;
    object-fit:cover;
    border-radius:10px;
    cursor:pointer;
    transition:.2s;
}

.review-photo:hover{
    transform:scale(1.03);
}

.photo-count{
    color:#777;
    font-size:14px;
    margin-top:10px;
}

.no-reviews{
    background:#fff;
    border-radius:18px;
    padding:40px 25px;
    text-align:center;
    color:#777;
    box-shadow:0 6px 25px rgba(0,0,0,.05);
}

.image-preview-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:10px;
    margin-top:15px;
}

.preview-item{
    position:relative;
}

.preview-item img{
    width:100%;
    height:90px;
    object-fit:cover;
    border-radius:10px;
}

.preview-remove{
    position:absolute;
    top:5px;
    right:5px;
    width:25px;
    height:25px;
    border:none;
    border-radius:50%;
    background:rgba(0,0,0,.7);
    color:#fff;
    font-size:15px;
    line-height:20px;
    cursor:pointer;
}

.feedback-lightbox{
    display:none;
    position:fixed;
    z-index:9999;
    inset:0;
    background:rgba(0,0,0,.92);
    align-items:center;
    justify-content:center;
    padding:30px;
}

.feedback-lightbox.show{
    display:flex;
}

.feedback-lightbox img{
    max-width:90%;
    max-height:85vh;
    object-fit:contain;
    border-radius:8px;
}

.lightbox-close{
    position:absolute;
    top:20px;
    right:30px;
    border:none;
    background:none;
    color:#fff;
    font-size:45px;
    cursor:pointer;
}

.lightbox-prev,
.lightbox-next{
    position:absolute;
    top:50%;
    transform:translateY(-50%);
    border:none;
    background:rgba(255,255,255,.15);
    color:#fff;
    width:50px;
    height:50px;
    border-radius:50%;
    font-size:24px;
    cursor:pointer;
}

.lightbox-prev{
    left:25px;
}

.lightbox-next{
    right:25px;
}

.lightbox-counter{
    position:absolute;
    bottom:25px;
    left:50%;
    transform:translateX(-50%);
    color:#fff;
    font-size:15px;
}

@media(max-width:768px){

    .feedback-page{
        padding:45px 0;
    }

    .feedback-form-card{
        padding:25px;
    }

    .review-photos{
        grid-template-columns:repeat(3,1fr);
    }

    .image-preview-grid{
        grid-template-columns:repeat(3,1fr);
    }

}

@media(max-width:480px){

    .review-photos{
        grid-template-columns:repeat(2,1fr);
    }

    .image-preview-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .review-photo{
        height:100px;
    }

}

</style>

<section class="feedback-page">

<div class="container">

<div class="row g-5">

<div class="col-lg-6">

<div class="feedback-form-card">

<h2>
Share Your Experience
</h2>

<p class="feedback-form-subtitle">
We'd love to hear about your experience in Sual.
</p>

<?php if($success){ ?>

<div class="alert alert-success rounded-3">

<strong>Thank you!</strong>

Your feedback has been submitted successfully and is awaiting approval.

</div>

<?php } ?>

<form
method="POST"
enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label>
First Name
</label>

<input
type="text"
name="fname"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>
Last Name
</label>

<input
type="text"
name="lname"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label>
Email Address
</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>
Rating
</label>

<select
name="rating"
class="form-select"
required>

<option value="">
Choose your rating
</option>

<option value="5">
⭐⭐⭐⭐⭐ Excellent
</option>

<option value="4">
⭐⭐⭐⭐ Very Good
</option>

<option value="3">
⭐⭐⭐ Good
</option>

<option value="2">
⭐⭐ Fair
</option>

<option value="1">
⭐ Poor
</option>

</select>

</div>

<div class="mb-3">

<label>
Your Message
</label>

<textarea
name="message"
rows="6"
class="form-control"
placeholder="Tell us about your experience..."
required></textarea>

</div>

<div class="mb-4">

<label>
Upload Photos
</label>

<input
type="file"
name="images[]"
id="feedbackImages"
class="form-control"
accept="image/*"
multiple>

<small class="text-muted">
You may upload multiple photos of your experience.
</small>

<div
id="imageCount"
class="text-muted mt-2">

No photos selected.

</div>

<div
id="previewContainer"
class="image-preview-grid">

</div>

</div>

<button
type="submit"
name="submit"
class="feedback-submit">

Submit Feedback

</button>

</form>

</div>

</div>

<div class="col-lg-6">

<h2 class="review-section-title">
Visitor Reviews
</h2>

<p class="review-section-subtitle">
See what visitors have shared about their experience in Sual.
</p>

<?php

$query = mysqli_query(
    $conn,
    "
    SELECT *
    FROM feedback
    WHERE status='Approved'
    ORDER BY feedback_id DESC
    LIMIT 10
    "
);

if(
    $query &&
    mysqli_num_rows($query) > 0
){

while(
    $row = mysqli_fetch_assoc($query)
){

?>

<div class="review-card">

<div class="review-header">

<div>

<h5 class="review-name">

<?php

echo htmlspecialchars(
    $row['fname']
    . " "
    . $row['lname']
);

?>

</h5>

<div class="review-stars">

<?php

for($i=1;$i<=5;$i++){

if($i <= $row['rating']){

echo "⭐";

}else{

echo "☆";

}

}

?>

</div>

</div>

</div>

<p class="review-message">

<?php

echo nl2br(
    htmlspecialchars(
        $row['message']
    )
);

?>

</p>

<?php

$images = mysqli_query(
    $conn,
    "
    SELECT image
    FROM feedback_images
    WHERE feedback_id='"
    .$row['feedback_id'].
    "'
    ORDER BY image_id ASC
    "
);

$reviewImages = [];

if(
    $images &&
    mysqli_num_rows($images) > 0
){

while(
    $img = mysqli_fetch_assoc($images)
){

if(!empty($img['image'])){

$reviewImages[] =
    $img['image'];

}

}

}

$reviewImageCount =
    count($reviewImages);

if($reviewImageCount > 0){

?>

<div class="review-photos">

<?php

foreach(
    $reviewImages
    as $index => $image
){

?>

<img
src="../uploads/<?php echo htmlspecialchars($image); ?>"
class="review-photo"
data-review="<?php echo $row['feedback_id']; ?>"
data-index="<?php echo $index; ?>"
alt="Visitor photo">

<?php

}

?>

</div>

<div class="photo-count">

📷

<?php echo $reviewImageCount; ?>

<?php

echo $reviewImageCount == 1
    ? " Photo"
    : " Photos";

?>

</div>

<?php

}

?>

</div>

<?php

}

}else{

?>

<div class="no-reviews">

<h5>
No Reviews Yet
</h5>

<p class="mb-0">
Be the first visitor to share your experience!
</p>

</div>

<?php

}

?>

</div>

</div>

</div>

</section>

<div
class="feedback-lightbox"
id="feedbackLightbox">

<button
type="button"
class="lightbox-close"
onclick="closeFeedbackLightbox()">

× </button>

<button
type="button"
class="lightbox-prev"
onclick="changeFeedbackImage(-1)">

❮

</button>

<img
id="feedbackLightboxImage"
src=""
alt="Visitor photo">

<button
type="button"
class="lightbox-next"
onclick="changeFeedbackImage(1)">

❯

</button>

<div
class="lightbox-counter"
id="feedbackLightboxCounter">

</div>

</div>

<script>

const feedbackImages = {};

<?php

$approvedFeedback =
    mysqli_query(
        $conn,
        "
        SELECT feedback_id
        FROM feedback
        WHERE status='Approved'
        "
    );

if(
    $approvedFeedback &&
    mysqli_num_rows($approvedFeedback) > 0
){

while(
    $feedbackRow =
    mysqli_fetch_assoc($approvedFeedback)
){

$feedbackId =
    $feedbackRow['feedback_id'];

$imageQuery =
    mysqli_query(
        $conn,
        "
        SELECT image
        FROM feedback_images
        WHERE feedback_id='$feedbackId'
        ORDER BY image_id ASC
        "
    );

$tempImages = [];

if(
    $imageQuery &&
    mysqli_num_rows($imageQuery) > 0
){

while(
    $image =
    mysqli_fetch_assoc($imageQuery)
){

if(!empty($image['image'])){

$tempImages[] =
    "../uploads/"
    . $image['image'];

}

}

}

if(count($tempImages) > 0){

echo "feedbackImages["
    . $feedbackId
    . "] = "
    . json_encode($tempImages)
    . ";";

}

}

}

?>

let currentFeedbackImages = [];
let currentFeedbackImage = 0;

const feedbackLightbox =
    document.getElementById(
        "feedbackLightbox"
    );

const feedbackLightboxImage =
    document.getElementById(
        "feedbackLightboxImage"
    );

const feedbackLightboxCounter =
    document.getElementById(
        "feedbackLightboxCounter"
    );

document
    .querySelectorAll(".review-photo")
    .forEach(
        function(photo){

            photo.addEventListener(
                "click",
                function(){

                    const reviewId =
                        this.dataset.review;

                    const imageIndex =
                        parseInt(
                            this.dataset.index
                        );

                    currentFeedbackImages =
                        feedbackImages[reviewId] || [];

                    currentFeedbackImage =
                        imageIndex;

                    showFeedbackImage();

                    feedbackLightbox.classList.add(
                        "show"
                    );

                }
            );

        }
    );

function showFeedbackImage(){

    if(
        currentFeedbackImages.length === 0
    ){
        return;
    }

    if(
        currentFeedbackImage < 0
    ){

        currentFeedbackImage =
            currentFeedbackImages.length - 1;

    }

    if(
        currentFeedbackImage >=
        currentFeedbackImages.length
    ){

        currentFeedbackImage = 0;

    }

    feedbackLightboxImage.src =
        currentFeedbackImages[
            currentFeedbackImage
        ];

    feedbackLightboxCounter.textContent =
        (
            currentFeedbackImage + 1
        )
        + " / "
        +
        currentFeedbackImages.length;

}

function changeFeedbackImage(direction){

    currentFeedbackImage += direction;

    showFeedbackImage();

}

function closeFeedbackLightbox(){

    feedbackLightbox.classList.remove(
        "show"
    );

}

feedbackLightbox.addEventListener(
    "click",
    function(event){

        if(
            event.target ===
            feedbackLightbox
        ){

            closeFeedbackLightbox();

        }

    }
);

document.addEventListener(
    "keydown",
    function(event){

        if(
            !feedbackLightbox.classList.contains(
                "show"
            )
        ){

            return;

        }

        if(event.key === "ArrowLeft"){

            changeFeedbackImage(-1);

        }

        if(event.key === "ArrowRight"){

            changeFeedbackImage(1);

        }

        if(event.key === "Escape"){

            closeFeedbackLightbox();

        }

    }
);

const feedbackImageInput =
    document.getElementById(
        "feedbackImages"
    );

const previewContainer =
    document.getElementById(
        "previewContainer"
    );

const imageCount =
    document.getElementById(
        "imageCount"
    );

feedbackImageInput.addEventListener(
    "change",
    function(){

        previewContainer.innerHTML = "";

        const files = Array.from(
            this.files
        );

        if(files.length === 0){

            imageCount.textContent =
                "No photos selected.";

            imageCount.className =
                "text-muted mt-2";

            return;

        }

        imageCount.textContent =
            files.length
            +
            (
                files.length === 1
                ? " photo selected."
                : " photos selected."
            );

        imageCount.className =
            "text-success mt-2";

        files.forEach(
            function(file){

                const reader =
                    new FileReader();

                reader.onload =
                    function(e){

                        const wrapper =
                            document.createElement(
                                "div"
                            );

                        wrapper.className =
                            "preview-item";

                        const img =
                            document.createElement(
                                "img"
                            );

                        img.src =
                            e.target.result;

                        wrapper.appendChild(
                            img
                        );

                        previewContainer.appendChild(
                            wrapper
                        );

                    };

                reader.readAsDataURL(file);

            }
        );

    }
);

</script>

<?php

include "../includes/public_footer.php";

?>
