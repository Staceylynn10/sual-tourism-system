<footer class="bg-dark text-white text-center py-4 mt-5">

<div class="container">

<p class="mb-1">

&copy; <?php echo date("Y"); ?> Sual Tourism Information Management System

</p>

<p class="mb-0">

Developed by BSIT Students

</p>

</div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

window.addEventListener("scroll",function(){

const navbar=document.querySelector(".navbar");

if(navbar){

if(window.scrollY>80){

navbar.classList.add("scrolled");

}else{

navbar.classList.remove("scrolled");

}

}

});

</script>


<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>

AOS.init({

duration:1000,

once:true,

offset:100

});

</script>

</body>

</html>