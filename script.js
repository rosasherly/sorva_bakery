/* ==========================
   SIDEBAR
========================== */
const sidebar = document.querySelector(".sidebar");
const toggleBtn = document.querySelector(".toggle-btn");

if (toggleBtn) {
    toggleBtn.addEventListener("click", () => {
        sidebar.classList.toggle("close");
    });
}

/* ==========================
   COOKIES CAROUSEL (MAIN)
========================== */

const imgSlider = document.querySelector(".img-slider");
const imgCrumbs = document.querySelectorAll(".img-item.crumbs");
const infoSlider = document.querySelector(".info-slider");
const bgs = document.querySelectorAll(".bg");

const nextBtn = document.querySelector(".next-btn");
const prevBtn = document.querySelector(".prev-btn");

const ROTATION_DEGREE = 72; 
const INFO_HEIGHT = 200;     

let indexSlider = 0;
let index = 0;

function updateSlider() {
    // Putar gambar cookies
    imgSlider.style.transform = `rotate(${indexSlider * -ROTATION_DEGREE}deg)`;

    // Crumbs
    document.querySelector(".crumbs.active")?.classList.remove("active");
    imgCrumbs[index].classList.add("active");

    // Background
    document.querySelector(".bg.active")?.classList.remove("active");
    bgs[index].classList.add("active");

    // Info text
    infoSlider.style.transition = "transform .5s cubic-bezier(0.645,0.045,0.355,1)";
    infoSlider.style.transform = `translateY(-${index * INFO_HEIGHT}px)`;
}

nextBtn?.addEventListener("click", () => {
    indexSlider++;
    index++;

    if (index > imgCrumbs.length - 1) index = 0;

    updateSlider();
});

prevBtn?.addEventListener("click", () => {
    indexSlider--;
    index--;

    if (index < 0) index = imgCrumbs.length - 1;

    updateSlider();
});

// Inisialisasi awal
updateSlider();

/* ==========================
   TESTIMONI SLIDER (optional)
========================== */

const testiSlider = document.querySelector(".testi-slider");
const testiItems = document.querySelectorAll(".testi-item");
let testiIndex = 0;

function updateTestimoni() {
    testiSlider.style.transform = `translateX(-${testiIndex * 100}%)`;
}

document.querySelector(".testi-next")?.addEventListener("click", () => {
    testiIndex++;
    if (testiIndex >= testiItems.length) testiIndex = 0;
    updateTestimoni();
});

document.querySelector(".testi-prev")?.addEventListener("click", () => {
    testiIndex--;
    if (testiIndex < 0) testiIndex = testiItems.length - 1;
    updateTestimoni();
});

/* ==========================
   PARALLAX (optional)
========================== */
window.addEventListener("scroll", () => {
    const parallax = document.querySelector(".parallax");
    if (!parallax) return;

    let scrollPos = window.pageYOffset;
    parallax.style.transform = `translateY(${scrollPos * 0.4}px)`;
});
