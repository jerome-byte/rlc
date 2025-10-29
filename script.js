// === SLIDER ===
let slides = document.querySelectorAll(".slides img");
let index = 0;

function showSlide() {
  slides.forEach((img, i) => {
    img.style.opacity = (i === index) ? 1 : 0;
  });
  index = (index + 1) % slides.length;
}

setInterval(showSlide, 4000);
showSlide();


/* MENU RESPONSIVE (Toggle)  */
  const menuToggle = document.getElementById('menuToggle');
  const navMenu = document.getElementById('navMenu');

  menuToggle.addEventListener('click', () => {
    navMenu.classList.toggle('active');
    menuToggle.classList.toggle('active');
  });


  



  
document.addEventListener('DOMContentLoaded', () => {
    // 1. Défilement fluide pour le bouton CTA
    const ctaButton = document.getElementById('cta-button');
    if (ctaButton) {
        ctaButton.addEventListener('click', () => {
            document.getElementById('services').scrollIntoView({ behavior: 'smooth' });
        });
    }

    // 2. Animation d'incrémentation des statistiques
    const stats = document.querySelectorAll('.stat');
    const expertiseSection = document.getElementById('expertise');
    let animationStarted = false;

    // Fonction d'animation de comptage
    const animateValue = (obj, start, end, duration) => {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            let currentValue;

            if (obj.hasAttribute('data-target-float')) {
                // Pour les nombres décimaux (e.g., 99.99)
                currentValue = parseFloat(start + progress * (end - start)).toFixed(2);
            } else {
                // Pour les nombres entiers (e.g., 15, 450)
                currentValue = Math.floor(start + progress * (end - start));
            }
            obj.textContent = currentValue;

            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    };

    // Observateur pour démarrer l'animation lorsque la section est visible
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !animationStarted) {
                stats.forEach(stat => {
                    const target = parseFloat(stat.getAttribute('data-target'));
                    const duration = 2000; // 2 secondes pour l'animation

                    if (target.toString().includes('.')) {
                        // S'il y a un point décimal, le traiter différemment
                        stat.setAttribute('data-target-float', 'true');
                        animateValue(stat, 0, target, duration);
                    } else {
                        animateValue(stat, 0, target, duration);
                    }
                });
                animationStarted = true;
                observer.unobserve(expertiseSection);
            }
        });
    }, { threshold: 0.5 }); // Déclenche lorsque 50% de la section est visible

    if (expertiseSection) {
        observer.observe(expertiseSection);
    }
});





  
   


  


  