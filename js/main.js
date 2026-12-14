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

document.addEventListener('DOMContentLoaded', () => {
  if (typeof gsap === 'undefined') return;

  const boxes = document.querySelectorAll('.box');
  if (!boxes.length) return;

  gsap.to(".box", {
    duration: 1,
    rotation: 360,
    opacity: 1,
    stagger: 0.1,
    ease: "sine.out",
    repeat: -1,
    repeatDelay: 1
  });

  
});


document.addEventListener('DOMContentLoaded', () => {
  const filterButtons = document.querySelectorAll('.filter-btn');
  const projectItems = document.querySelectorAll('.projet-item');

  filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const filter = button.dataset.filter;

      filterButtons.forEach((btn) => btn.classList.remove('active'));
      button.classList.add('active');

      projectItems.forEach((item) => {
        if (filter === 'all' || item.classList.contains(filter)) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });
});

document.addEventListener("DOMContentLoaded", () => {
  if (
    !document.body.classList.contains("single-projets") ||
    !window.gsap ||
    !window.ScrollTrigger
  ) {
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  const timeline = gsap.timeline();

  const introAnimations = [
    { selector: ".project-title", from: { x: -100 }, to: { x: 0, opacity: 1, duration: 1 } },
    { selector: ".project-cat1", from: { x: 100 }, to: { x: 0, opacity: 1, duration: 1 } },
    { selector: ".project-cat2", from: { x: 100 }, to: { x: 0, opacity: 1, duration: 1 } },
    { selector: ".project-img", from: { scale: 0.8, opacity: 0 }, to: { scale: 1, opacity: 1, duration: 0.5 } }
  ];

  introAnimations.forEach(({ selector, from, to }) => {
    const targets = document.querySelectorAll(selector);

    if (targets.length) {
      timeline.set(targets, from).to(targets, to);
    }
  });

  function animateSection(titleSelector, paragraphSelector) {
    const title = document.querySelector(titleSelector);
    if (!title) return;

    const paragraphs = document.querySelectorAll(paragraphSelector);

    gsap.set(title, { x: -100, opacity: 0 });

    if (paragraphs.length) {
      gsap.set(paragraphs, { y: 20, opacity: 0 });
    }

    gsap.to(title, {
      x: 0,
      opacity: 1,
      duration: 1,
      scrollTrigger: {
        trigger: title,
        start: "top 80%",
        once: true,
        onEnter: () => {
          if (!paragraphs.length) return;

          gsap.to(paragraphs, {
            y: 0,
            opacity: 1,
            duration: 0.7,
            stagger: 0.15,
            delay: 0.6,
            ease: "power2.out"
          });
        }
      }
    });
  }

  animateSection(".objectif-title", ".project-text:not(.role-text) > p");
  animateSection(".role-title", ".role-text > p");
});


// Animation blcok services accueil
(() => {
  function initServicesMarquee() {
    document.querySelectorAll("[data-services-marquee]").forEach((viewport) => {
      if (viewport.dataset.marqueeReady) return;

      const track = viewport.querySelector(".home-services-track");
      const original = track?.querySelector(".home-services-list");

      if (!original || !original.children.length) return;

      viewport.dataset.marqueeReady = "true";

      const motionPreference = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
      );

      const speed = 40; // Vitesse en pixels par seconde.

      let cycleHeight = 0;
      let offset = 0;
      let previousTime = null;
      let animationId = null;
      let hovered = false;

      function stop() {
        if (animationId !== null) {
          cancelAnimationFrame(animationId);
        }

        animationId = null;
        previousTime = null;
      }

      function animate(time) {
        animationId = null;

        if (motionPreference.matches || document.hidden || !cycleHeight) {
          previousTime = null;
          return;
        }

        if (previousTime !== null && !hovered) {
          // Limite le déplacement après une interruption du navigateur.
          const elapsed = Math.min((time - previousTime) / 1000, 0.05);

          offset = (offset + speed * elapsed) % cycleHeight;

          track.style.transform = `translateY(${-offset}px)`;
        }

        previousTime = time;
        animationId = requestAnimationFrame(animate);
      }

      function start() {
        if (
          animationId === null &&
          !motionPreference.matches &&
          !document.hidden &&
          cycleHeight > 0
        ) {
          animationId = requestAnimationFrame(animate);
        }
      }

      function rebuild() {
        stop();

        // Supprime uniquement les copies créées par ce script.
        track.querySelectorAll("[data-marquee-copy]").forEach((copy) => {
          copy.remove();
        });

        offset = 0;
        track.style.transform = "";
        viewport.classList.remove("is-animated");

        if (motionPreference.matches) {
          viewport.tabIndex = 0;
          return;
        }

        viewport.removeAttribute("tabindex");

        cycleHeight = original.getBoundingClientRect().height;

        if (cycleHeight <= 0 || viewport.clientHeight <= 0) return;

        // Ajoute assez de copies pour couvrir toute la fenêtre,
        // même pendant la sortie du premier cycle.
        const copies = Math.ceil(viewport.clientHeight / cycleHeight);

        for (let index = 0; index < copies; index++) {
          const copy = original.cloneNode(true);

          copy.dataset.marqueeCopy = "true";
          copy.setAttribute("aria-hidden", "true");
          copy.setAttribute("inert", "");

          track.appendChild(copy);
        }

        viewport.classList.add("is-animated");
        start();
      }

      // Pause à la souris pour faciliter la lecture.
      viewport.addEventListener("mouseenter", () => {
        hovered = true;
      });

      viewport.addEventListener("mouseleave", () => {
        hovered = false;
      });

      document.addEventListener("visibilitychange", () => {
        if (document.hidden) {
          stop();
        } else {
          start();
        }
      });

      motionPreference.addEventListener("change", rebuild);

      // Recalcule après un changement de dimensions ou de police.
      const observer = new ResizeObserver(rebuild);
      observer.observe(viewport);
      observer.observe(original);

      document.fonts?.ready.then(rebuild);

      rebuild();
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initServicesMarquee);
  } else {
    initServicesMarquee();
  }
})();


// Le footer remonte devant la dernière section.
(() => {
  function initFooterCurtain() {
    const footer = document.querySelector("#colophon.site-footer");
    const main = document.querySelector("main:not([data-no-footer-curtain])");
    const { gsap, ScrollTrigger } = window;

    if (!footer || !main || !gsap || !ScrollTrigger) return;

    gsap.registerPlugin(ScrollTrigger);

    const media = gsap.matchMedia();

    media.add(
      "(min-width: 768px) and (prefers-reduced-motion: no-preference)",
      () => {
        gsap.fromTo(
          main,
          { "--footer-curtain-offset": "0px" },
          {
            "--footer-curtain-offset": () => `${window.innerHeight}px`,
            ease: "none",
            scrollTrigger: {
              trigger: footer,
              start: "top bottom",
              end: "top top",
              scrub: true,
              invalidateOnRefresh: true,
            },
          }
        );
      }
    );
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initFooterCurtain, {
      once: true,
    });
  } else {
    initFooterCurtain();
  }
})();


//eclipse animation 
;(() => {
  const sessionKey = 'louna-eclipse-seen';

  function playEclipseIntro() {
    // Lance l’animation uniquement sur l’accueil WordPress.
    if (!document.body.classList.contains('home')) return;

    const reducedMotion = window.matchMedia(
      '(prefers-reduced-motion: reduce)'
    );

    if (reducedMotion.matches) return;

    const previewEclipse =
      new URLSearchParams(window.location.search).get('eclipse') === '1';

    // En mode aperçu, l’éclipse se joue à chaque rechargement.
    if (!previewEclipse) {
      try {
        if (sessionStorage.getItem(sessionKey)) return;
        sessionStorage.setItem(sessionKey, '1');
      } catch {
        // L’intro peut se jouer si le stockage est indisponible.
      }
    }

    const intro = document.createElement('div');
    intro.className = 'eclipse-intro';
    intro.setAttribute('aria-hidden', 'true');

    const orb = document.createElement('div');
    orb.className = 'eclipse-intro__orb';

    intro.append(orb);

    intro.addEventListener('animationend', (event) => {
      if (
        event.target === intro &&
        event.animationName === 'eclipse-reveal'
      ) {
        intro.remove();
      }
    });

    document.body.append(intro);

    // Retire aussi l’écran si l’événement de fin ne se déclenche pas.
    window.setTimeout(() => intro.remove(), 2400);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', playEclipseIntro, {
      once: true,
    });
  } else {
    playEclipseIntro();
  }
})();