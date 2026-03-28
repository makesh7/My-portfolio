/* ================================================================
   PORTFOLIO.JS — Interactions, Animations, Typewriter, Canvas
   ================================================================ */

(function () {
  'use strict';

  /* ---- Navbar scroll behaviour ---- */
  const nav = document.getElementById('pfNav');
  const scrollTopBtn = document.getElementById('scrollTopBtn');

  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    if (nav) nav.classList.toggle('scrolled', y > 60);
    if (scrollTopBtn) scrollTopBtn.classList.toggle('visible', y > 400);
    updateActiveLink();
    animateSkillBars();
  }, { passive: true });

  if (scrollTopBtn) {
    scrollTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ---- Hamburger ---- */
  const hamburger = document.getElementById('pfHamburger');
  const mobileMenu = document.getElementById('pfMobileMenu');

  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => {
      const open = hamburger.classList.toggle('open');
      mobileMenu.classList.toggle('open', open);
    });
    // close on link click
    mobileMenu.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => {
        hamburger.classList.remove('open');
        mobileMenu.classList.remove('open');
      });
    });
  }

  /* ---- Active nav link on scroll ---- */
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.pf-nav-links a, .pf-mobile-menu a');

  function updateActiveLink() {
    let current = '';
    sections.forEach(section => {
      if (window.scrollY >= section.offsetTop - 100) current = section.getAttribute('id');
    });
    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === '#' + current) link.classList.add('active');
    });
  }

  /* ---- Scroll reveal ---- */
  const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

  revealEls.forEach(el => revealObs.observe(el));

  /* ---- Skill bar animation ---- */
  let barsAnimated = false;
  const skillSection = document.getElementById('skills');
  const skillBars = document.querySelectorAll('.skill-bar-fill');

  function animateSkillBars() {
    if (barsAnimated || !skillSection) return;
    const rect = skillSection.getBoundingClientRect();
    if (rect.top < window.innerHeight - 80) {
      barsAnimated = true;
      skillBars.forEach(bar => {
        const target = bar.getAttribute('data-width');
        setTimeout(() => { bar.style.width = target + '%'; }, 120);
      });
    }
  }
  // Trigger immediately if already in view
  animateSkillBars();

  /* ---- Typewriter effect ---- */
  const typeEl = document.getElementById('typewriter');
  if (typeEl) {
    const roles = [
      'Web Developer',
      'Data Analytics Enthusiast',
      'BCA Student',
      'UI/UX Explorer',
      'Full-Stack Learner'
    ];
    let roleIdx = 0, charIdx = 0, deleting = false;

    function type() {
      const current = roles[roleIdx];
      if (!deleting) {
        typeEl.textContent = current.substring(0, charIdx + 1);
        charIdx++;
        if (charIdx === current.length) {
          deleting = true;
          setTimeout(type, 1800);
          return;
        }
      } else {
        typeEl.textContent = current.substring(0, charIdx - 1);
        charIdx--;
        if (charIdx === 0) {
          deleting = false;
          roleIdx = (roleIdx + 1) % roles.length;
        }
      }
      setTimeout(type, deleting ? 55 : 90);
    }
    setTimeout(type, 800);
  }

  /* ---- Particle canvas background ---- */
  const canvas = document.getElementById('hero-canvas');
  if (canvas) {
    const ctx = canvas.getContext('2d');
    let W, H, particles;

    function resize() {
      W = canvas.width  = canvas.offsetWidth;
      H = canvas.height = canvas.offsetHeight;
    }
    window.addEventListener('resize', resize, { passive: true });
    resize();

    function randomBetween(a, b) { return a + Math.random() * (b - a); }

    function initParticles() {
      const count = Math.min(55, Math.floor((W * H) / 16000));
      particles = Array.from({ length: count }, () => ({
        x: randomBetween(0, W),
        y: randomBetween(0, H),
        r: randomBetween(1, 2.5),
        vx: randomBetween(-0.25, 0.25),
        vy: randomBetween(-0.3, -0.08),
        alpha: randomBetween(0.2, 0.6)
      }));
    }
    initParticles();
    window.addEventListener('resize', initParticles, { passive: true });

    function drawParticles() {
      ctx.clearRect(0, 0, W, H);
      particles.forEach(p => {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(108,99,255,${p.alpha})`;
        ctx.fill();

        p.x += p.vx;
        p.y += p.vy;

        if (p.y < -5) { p.y = H + 5; p.x = randomBetween(0, W); }
        if (p.x < -5) p.x = W + 5;
        if (p.x > W + 5) p.x = -5;
      });
      requestAnimationFrame(drawParticles);
    }
    drawParticles();
  }

  /* ---- Counter animation for hero stats ---- */
  const counters = document.querySelectorAll('.counter');
  let countersStarted = false;
  const counterObs = new IntersectionObserver(entries => {
    if (countersStarted) return;
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        countersStarted = true;
        counters.forEach(counter => {
          const target = parseInt(counter.getAttribute('data-target'), 10);
          const suffix = counter.getAttribute('data-suffix') || '';
          let count = 0;
          const step = Math.ceil(target / 50);
          const interval = setInterval(() => {
            count = Math.min(count + step, target);
            counter.textContent = count + suffix;
            if (count >= target) clearInterval(interval);
          }, 30);
        });
      }
    });
  }, { threshold: 0.5 });
  counters.forEach(c => counterObs.observe(c));

  /* ---- Form validation feedback ---- */
  const pfForm = document.getElementById('pfFeedbackForm');
  if (pfForm) {
    pfForm.addEventListener('submit', function (e) {
      let valid = true;
      pfForm.querySelectorAll('[required]').forEach(field => {
        if (!field.value.trim()) {
          field.style.borderColor = '#ef4444';
          valid = false;
        } else {
          field.style.borderColor = '';
        }
      });
      if (!valid) {
        e.preventDefault();
      }
    });
    pfForm.querySelectorAll('.pf-form-control').forEach(field => {
      field.addEventListener('input', () => { field.style.borderColor = ''; });
    });
  }

})();
