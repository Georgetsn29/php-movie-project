let slideIndex = 1;
showSlides(slideIndex);

// ღილაკებზე დაჭერისას სლაიდის შეცვლა
function plusSlides(n) {
    showSlides(slideIndex += n);
}

// სლაიდების გამოჩენის მთავარი ფუნქცია
function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName("mySlides");
    
    // თუ გვერდზე სლაიდერი საერთოდ არ არის, ფუნქცია ჩერდება (ერორები რომ არ ამოაგდოს)
    if (slides.length === 0) return;
    
    if (n > slides.length) { slideIndex = 1 }    
    if (n < 1) { slideIndex = slides.length }
    
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    
    slides[slideIndex - 1].style.display = "block";  
}