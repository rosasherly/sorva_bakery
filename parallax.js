let text   = document.getElementById('text');
let layer1 = document.getElementById('layer1'); // tanah
let layer2 = document.getElementById('layer2'); // langit
let layer3 = document.getElementById('layer3'); // bakery
let layer4 = document.getElementById('layer4'); // cookies terbang
let layer5 = document.getElementById('layer5'); // meja

window.addEventListener('scroll', () => {
    let y = window.scrollY;

    /* ---------------- TEXT ---------------- */
    text.style.transform = `
        translateY(${y * 0.15}px)
        translateX(-20px)
    `;
    text.style.opacity = 1 - (y * 0.0015);
    text.style.transition = "transform 0.15s ease-out, opacity 0.2s ease-out";


    /* ---------------- LAYER 1 : TANAH ---------------- */
    layer1.style.transform = `translateY(${y * 0.05}px)`;
    layer1.style.transition = "transform 0.25s ease-out";


    /* ---------------- LAYER 2 : LANGIT ---------------- */
    layer2.style.transform = `translateY(${y * 0.02}px)`;
    layer2.style.transition = "transform 0.3s ease-out";


    /* ---------------- LAYER 3 : BAKERY ---------------- */
    layer3.style.transform = `
        translateX(${y * 0.15}px)
        translateY(${y * 0.06}px)
    `;
    layer3.style.transition = "transform 0.20s ease-out";


    /* ---------------- LAYER 4 : COOKIES FLOAT ---------------- */
    let floatY = Math.sin(y * 0.01) * 10;
    let driftX = Math.cos(y * 0.008) * 8;

    layer4.style.transform = `
        translateX(${driftX}px)
        translateY(${y * 0.1 + floatY}px)
        rotate(${y * 0.05}deg)
    `;
    layer4.style.transition = "transform 0.15s ease-out";


    /* ---------------- LAYER 5 : MEJA POP-UP ---------------- */
    let scale = 1 + (y * 0.00025);
    let bounce = Math.sin(y * 0.007) * 0.02;

    layer5.style.transform = `
        scale(${scale + bounce})
        translateY(${y * 0.12}px)
    `;
    layer5.style.transition = "transform 0.18s ease-out";
});
