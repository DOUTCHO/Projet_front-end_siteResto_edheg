// ------------------------------section hero-----------------------

const ruban = document.querySelector('.ruban');
const diapositives = document.querySelectorAll('.diapositive');
const boutonG = document.querySelector('.bouton-gauche');
const boutonD = document.querySelector('.bouton-droite');
const points = document.querySelectorAll('.point');

let index = 0;
let auto;

function afficherDiapositive(i) {
    ruban.style.transform = `translateX(-${i * 100}%)`;

    points.forEach(p => p.classList.remove('actif'));
    points[i].classList.add('actif');
}

boutonD.addEventListener('click', () => {
    index = (index + 1) % diapositives.length;
    afficherDiapositive(index);
});

boutonG.addEventListener('click', () => {
    index = (index - 1 + diapositives.length) % diapositives.length;
    afficherDiapositive(index);
});

points.forEach((point, i) => {
    point.addEventListener('click', () => {
        index = i;
        afficherDiapositive(i);
    });
});

function demarrerAuto() {
    auto = setInterval(() => {
        index = (index + 1) % diapositives.length;
        afficherDiapositive(index);
    }, 4000);
}

demarrerAuto();

ruban.addEventListener('mouseenter', () => {
    clearInterval(auto);
});

ruban.addEventListener('mouseleave', () => {
    demarrerAuto();
});

// ----------------------fin section hero------------------------

// ----------------------section nourritures------------------------

document.querySelectorAll(".fleche").forEach(btn => {

    const cible = btn.getAttribute("data-cible");
    const zone = document.querySelector("." + cible);

    
    const majFleches = () => {
        const maxScroll = zone.scrollWidth - zone.clientWidth;

        if (zone.scrollLeft <= 0) {
            zone.parentElement.querySelector(".fleche.left").style.display = "none";
        } else {
            zone.parentElement.querySelector(".fleche.left").style.display = "block";
        }

        if (zone.scrollLeft >= maxScroll) {
            zone.parentElement.querySelector(".fleche.right").style.display = "none";
        } else {
            zone.parentElement.querySelector(".fleche.right").style.display = "block";
        }
    };

    majFleches();

   
    btn.addEventListener("click", () => {
        const direction = btn.classList.contains("right") ? 220 : -220;

        zone.scrollBy({
            left: direction,
            behavior: "smooth"
        });

        
        setTimeout(majFleches, 300);
    });

    
    zone.addEventListener("scroll", majFleches());
});



// ----------------------fin section nourritures------------------------

