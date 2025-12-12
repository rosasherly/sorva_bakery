const imgSlider = document.querySelector('.img-slider');

const imgCrumbs = document.querySelectorAll('.img-item.crumbs');

const infoSlider = document.querySelector('.info-slider');

const bgs = document.querySelectorAll('.bg'); // Seleksi untuk background



const nextBtn = document.querySelector('.next-btn');

const prevBtn = document.querySelector('.prev-btn');



const ROTATION_DEGREE = 72;

let indexSlider = 0;

let index = 0;

const INFO_HEIGHT = 200; // NILAI TETAP: Disesuaikan dengan tinggi item (200px) di CSS



function updateSlider() {

   

    // 1. Menggeser/Memutar Gambar Utama dan Crumb

    imgSlider.style.transform = `rotate(${indexSlider * -ROTATION_DEGREE}deg)`;



    document.querySelector('.crumbs.active').classList.remove('active');

    imgCrumbs[index].classList.add('active');



    // 2. Mengubah Warna Background

    document.querySelector('.bg.active').classList.remove('active');

    bgs[index].classList.add('active');



    // 3. Menggeser Informasi Deskripsi

    infoSlider.style.transition = 'transform .5s cubic-bezier(0.645, 0.045, 0.355, 1)';

    // Menggeser slider info berdasarkan indeks dan tinggi item (200px)

    infoSlider.style.transform = `translateY(-${index * INFO_HEIGHT}px)`;

}



// Event Listener untuk Tombol NEXT

nextBtn.addEventListener('click', () => {

    indexSlider++;

    index++;      

   

    if (index > imgCrumbs.length - 1) {

        index = 0;

    }

   

    updateSlider();

});



// Event Listener untuk Tombol PREV

prevBtn.addEventListener('click', () => {

    indexSlider--;

    index--;

   

    if (index < 0) {

        index = imgCrumbs.length - 1;

    }

   

    updateSlider();

});



updateSlider();