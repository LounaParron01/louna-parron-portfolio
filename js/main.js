document.addEventListener('DOMContentLoaded', () => {
  console.log('✅ JS fonctionne !');
});

document.addEventListener('DOMContentLoaded', () => {
    const marquees = document.querySelectorAll('.js-marquee');

    marquees.forEach((marquee) => {
        const track = marquee.querySelector('.js-marquee-track');

        if (!track || typeof gsap === 'undefined') return;

        const halfWidth = track.scrollWidth / 2;

        gsap.set(track, { x: -halfWidth });

        const tween = gsap.to(track, {
            x: 0,
            duration: 20,
            ease: 'none',
            repeat: -1,
            modifiers: {
                x: (x) => {
                    const value = parseFloat(x);
                    return ((value + halfWidth) % halfWidth - halfWidth) + 'px';
                }
            }
        });

        marquee.addEventListener('mouseenter', () => tween.pause());
        marquee.addEventListener('mouseleave', () => tween.resume());
    });
});

gsap.to(".box", {
  duration: 1,
  rotation: 360,
  opacity: 1,
  stagger: 0.1,
  ease: "sine.out",
  repeat: -1, // boucle infinie
  repeatDelay: 1
});

