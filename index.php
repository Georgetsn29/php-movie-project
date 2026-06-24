<?php 
include 'includes/db.php';
include 'includes/header.php'; 
?>

<div class="slideshow-container">
    <div class="mySlides fade">
        <img src="https://i.pinimg.com/736x/80/e0/fc/80e0fc659e54a51ed365d959eabd927a.jpg" alt="Movie 1">
    </div>
    <div class="mySlides fade">
        <img src="https://i.pinimg.com/1200x/b0/78/6f/b0786fa018ee0aaa9769727169f5064a.jpg" alt="Movie 2">
    </div>
    <div class="mySlides fade">
        <img src="https://i.pinimg.com/736x/d5/6d/bc/d56dbcdcad4edebccbfffb923aabefac.jpg" alt="Movie 3">
    </div>

    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>
</div>

<div class="movies-wrapper">
    <div class="section-title">
        <h2>პოპულარული ფილმები</h2>
        <p>აღმოაჩინე ყველაზე რეიტინგული და მოთხოვნადი კინოსურათები</p>
    </div>

    <div class="movies-grid">
        <div class="movie-card">
            <div class="movie-poster">
                <img src="https://i.pinimg.com/1200x/d7/9d/48/d79d48acfd82a802dbef2a6c02e55336.jpg" alt="Movie Title">
                <div class="movie-rating">8.5</div>
            </div>
            <div class="movie-info">
                <h3>ფილმის სათაური</h3>
                <p>ჟანრი • 2026</p>
                <a href="movie-details.php?id=1" class="btn-watch">ყურება</a>
            </div>
        </div>

        <div class="movie-card">
            <div class="movie-poster">
                <img src="https://i.pinimg.com/1200x/d8/3d/f7/d83df7c8dc79a4eeb0e3391df3c53d10.jpg" alt="Movie Title">
                <div class="movie-rating">7.9</div>
            </div>
            <div class="movie-info">
                <h3>კიდევ ერთი ფილმი</h3>
                <p>ჟანრი • 2025</p>
                <a href="movie-details.php?id=2" class="btn-watch">ყურება</a>
            </div>
        </div>

        <div class="movie-card">
            <div class="movie-poster">
                <img src="https://i.pinimg.com/736x/61/44/70/614470864df4c4a37ed2186adbddbecc.jpg" alt="Movie Title">
                <div class="movie-rating">9.1</div>
            </div>
            <div class="movie-info">
                <h3>ლეგენდარული კინო</h3>
                <p>ჟანრი • 2026</p>
                <a href="movie-details.php?id=3" class="btn-watch">ყურება</a>
            </div>
        </div>

        <div class="movie-card">
            <div class="movie-poster">
                <img src="https://i.pinimg.com/736x/48/1d/4f/481d4f9e4e0505cc0892bdce6c02cdd5.jpg" alt="Movie Title">
                <div class="movie-rating">9.1</div>
            </div>
            <div class="movie-info">
                <h3>ლეგენდარული კინო</h3>
                <p>ჟანრი • 2026</p>
                <a href="movie-details.php?id=3" class="btn-watch">ყურება</a>
            </div>
        </div>
    </div>
</div>

<script>
let slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
    showSlides(slideIndex += n);
}

function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName("mySlides");
    if (n > slides.length) {slideIndex = 1}    
    if (n < 1) {slideIndex = slides.length}
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    if(slides[slideIndex-1]) {
        slides[slideIndex-1].style.display = "block";  
    }
}

// ავტომატური გადართვა ყოველ 5 წამში
setInterval(() => {
    plusSlides(1);
}, 5000);
</script>

<?php include 'includes/footer.php'; ?>