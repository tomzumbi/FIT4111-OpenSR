document.getElementById('hamb').addEventListener('click', function(){
    const menu = document.getElementById('menu');
    if(menu.style.display === 'flex') menu.style.display = 'none'; else menu.style.display = 'flex';
});

// Simple filter (client-side)
function applyFilter(){
    const b = document.getElementById('brand').value;
    const p = document.getElementById('price').value;
    const y = document.getElementById('year').value;
    const cards = document.querySelectorAll('#carGrid .card');
    cards.forEach(card=>{
        let show = true;
        const brand = card.dataset.brand || '';
        const price = Number(card.dataset.price || 0);
        const year = card.dataset.year || '';
        if(b && brand !== b) show=false;
        if(y && year !== y) show=false;
        if(p){
            if(p === '0-200' && price>200) show=false;
            if(p === '200-500' && (price<200 || price>500)) show=false;
            if(p === '500+' && price<=500) show=false;
        }
        card.style.display = show ? 'block' : 'none';
    });
}

// Simple testimonial slider
let idx = 0;
const slides = document.getElementById('slides');
function updateSlide(){
    slides.style.transform = 'translateX(' + (-idx*100) + '%)';
}
function nextSlide(){ idx = (idx+1) % slides.children.length; updateSlide(); }
function prevSlide(){ idx = (idx-1 + slides.children.length) % slides.children.length; updateSlide(); }
setInterval(nextSlide,5000);
function findCar() {
    const brand = document.getElementById('brand').value;
    const price = document.getElementById('price').value;
    const year = document.getElementById('year').value;
    const url = `.index.php?brand=${brand}&price=${price}&year=${year}`;
    window.location.href = url;
}