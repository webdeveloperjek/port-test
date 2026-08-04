(() => {
  'use strict';

  const $ = (selector, context = document) => context.querySelector(selector);
  const $$ = (selector, context = document) => Array.from(context.querySelectorAll(selector));
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initPreloader() {
    const loader = $('#preloader');
    if (!loader) return;

    if (reducedMotion || sessionStorage.getItem('jek_loaded')) {
      loader.remove();
      return;
    }

    const duration = 2600;
    const circumference = 2 * Math.PI * 58;
    const ring = $('#preloader-ring-progress');
    const percent = $('#preloader-percent');
    const line = $('#preloader-line');
    const phraseNode = $('#preloader-phrase');
    const phrases = ['defining JEK..', 'web developer', 'wordpress specialist', 'seo strategist', 'crafting the web'];
    let phraseIndex = 0;
    let phraseText = '';
    let deleting = false;
    let typeTimer = 0;

    const type = () => {
      const phrase = phrases[phraseIndex % phrases.length];
      if (!deleting) {
        phraseText = phrase.slice(0, phraseText.length + 1);
        if (phraseText.length >= phrase.length) {
          deleting = true;
          typeTimer = window.setTimeout(type, 650);
        } else {
          typeTimer = window.setTimeout(type, 65);
        }
      } else {
        phraseText = phrase.slice(0, Math.max(0, phraseText.length - 1));
        if (phraseText.length === 0) {
          deleting = false;
          phraseIndex += 1;
        }
        typeTimer = window.setTimeout(type, 30);
      }
      phraseNode.textContent = phraseText;
    };
    type();

    const start = performance.now();
    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const value = Math.round(progress * 100);
      ring.style.strokeDasharray = String(circumference);
      ring.style.strokeDashoffset = String(circumference * (1 - progress));
      percent.textContent = `${value}%`;
      line.style.width = `${value}%`;

      if (progress < 1) {
        requestAnimationFrame(tick);
      } else {
        clearTimeout(typeTimer);
        sessionStorage.setItem('jek_loaded', '1');
        loader.classList.add('is-hiding');
        window.setTimeout(() => loader.remove(), 480);
      }
    };
    requestAnimationFrame(tick);
  }

  function initHeader() {
    const header = $('#site-header');
    const button = $('.mobile-menu-button');
    const menu = $('#mobile-menu');

    if (header) {
      const update = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
      update();
      window.addEventListener('scroll', update, { passive: true });
    }

    if (!button || !menu) return;
    const use = $('use', button);
    const close = () => {
      menu.classList.remove('is-open');
      button.setAttribute('aria-expanded', 'false');
      if (use) use.setAttribute('href', '#icon-menu');
    };
    button.addEventListener('click', () => {
      const open = !menu.classList.contains('is-open');
      menu.classList.toggle('is-open', open);
      button.setAttribute('aria-expanded', String(open));
      if (use) use.setAttribute('href', open ? '#icon-x' : '#icon-menu');
    });
    $$('a', menu).forEach((link) => link.addEventListener('click', close));
  }

  function initScrollProgress() {
    const bar = $('#scroll-progress');
    if (!bar) return;
    const update = () => {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      const progress = max > 0 ? Math.min(window.scrollY / max, 1) : 0;
      bar.style.width = `${progress * 100}%`;
    };
    update();
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
  }

  function initCursorGlow() {
    const glow = $('#cursor-glow');
    if (!glow || reducedMotion || window.matchMedia('(pointer: coarse)').matches) return;
    window.addEventListener('mousemove', (event) => {
      glow.style.transform = `translate3d(${event.clientX - 210}px, ${event.clientY - 210}px, 0)`;
    }, { passive: true });
  }

  function initHeroGlow() {
    const hero = $('.hero-section');
    const glow = $('#hero-glow');
    if (!hero || !glow || reducedMotion) return;
    hero.addEventListener('mousemove', (event) => {
      const rect = hero.getBoundingClientRect();
      const x = ((event.clientX - rect.left) / rect.width) * 100;
      const y = ((event.clientY - rect.top) / rect.height) * 100;
      glow.style.background = `radial-gradient(600px circle at ${x}% ${y}%, rgba(0,245,255,.08), transparent 70%)`;
    });
  }

  function initLocalTime() {
    const target = $('#local-time');
    if (!target) return;
    const update = () => {
      const time = new Intl.DateTimeFormat('en-US', {
        hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false,
        timeZone: 'Asia/Manila'
      }).format(new Date());
      target.textContent = `${time} · Asia/Manila`;
    };
    update();
    window.setInterval(update, 1000);
  }

  function initReveals() {
    const items = $$('.reveal');
    if (!items.length) return;
    if (reducedMotion || !('IntersectionObserver' in window)) {
      items.forEach((item) => item.classList.add('is-visible'));
      return;
    }
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -70px' });
    items.forEach((item) => observer.observe(item));
  }

  function initCounters() {
    const counters = $$('.count-up');
    if (!counters.length) return;
    const run = (node) => {
      const end = Number(node.dataset.count || 0);
      if (reducedMotion) {
        node.textContent = String(end);
        return;
      }
      const duration = 1600;
      const start = performance.now();
      const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        node.textContent = String(Math.floor(end * eased));
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };

    if (!('IntersectionObserver' in window)) {
      counters.forEach(run);
      return;
    }
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        run(entry.target);
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.4 });
    counters.forEach((counter) => observer.observe(counter));
  }

  function initSkillBars() {
    const bars = $$('.skill-track span[data-level]');
    if (!bars.length) return;
    const fill = (bar) => { bar.style.width = `${Math.max(0, Math.min(100, Number(bar.dataset.level)))}%`; };
    if (reducedMotion || !('IntersectionObserver' in window)) {
      bars.forEach(fill);
      return;
    }
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        fill(entry.target);
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.5 });
    bars.forEach((bar) => observer.observe(bar));
  }

  function initMagneticButtons() {
    if (reducedMotion || window.matchMedia('(pointer: coarse)').matches) return;
    $$('.magnetic').forEach((button) => {
      button.addEventListener('mousemove', (event) => {
        const rect = button.getBoundingClientRect();
        const x = (event.clientX - rect.left - rect.width / 2) * 0.2;
        const y = (event.clientY - rect.top - rect.height / 2) * 0.2;
        button.style.transform = `translate(${x}px, ${y}px)`;
      });
      button.addEventListener('mouseleave', () => { button.style.transform = ''; });
    });
  }

  function initParticleField() {
    const canvas = $('#particle-field');
    if (!canvas || reducedMotion) return;
    const context = canvas.getContext('2d');
    if (!context) return;

    let width = 0;
    let height = 0;
    let particles = [];
    let animationFrame = 0;
    const mouse = { x: -9999, y: -9999 };
    const count = 48;
    const connectionDistance = 132;

    const resize = () => {
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      const rect = canvas.getBoundingClientRect();
      width = rect.width;
      height = rect.height;
      canvas.width = Math.max(1, Math.floor(width * dpr));
      canvas.height = Math.max(1, Math.floor(height * dpr));
      context.setTransform(dpr, 0, 0, dpr, 0, 0);
      particles = Array.from({ length: count }, () => ({
        x: Math.random() * width,
        y: Math.random() * height,
        vx: (Math.random() - 0.5) * 0.28,
        vy: (Math.random() - 0.5) * 0.28,
        radius: Math.random() * 1.6 + 0.6,
      }));
    };

    const draw = () => {
      animationFrame = requestAnimationFrame(draw);
      if (document.hidden) return;
      context.clearRect(0, 0, width, height);

      particles.forEach((particle) => {
        particle.x += particle.vx;
        particle.y += particle.vy;
        if (particle.x < 0 || particle.x > width) particle.vx *= -1;
        if (particle.y < 0 || particle.y > height) particle.vy *= -1;
        const dx = particle.x - mouse.x;
        const dy = particle.y - mouse.y;
        const distance = Math.hypot(dx, dy);
        if (distance < 120 && distance > 0) {
          particle.x += (dx / distance) * 0.7;
          particle.y += (dy / distance) * 0.7;
        }
      });

      for (let i = 0; i < particles.length; i += 1) {
        const a = particles[i];
        for (let j = i + 1; j < particles.length; j += 1) {
          const b = particles[j];
          const distance = Math.hypot(a.x - b.x, a.y - b.y);
          if (distance < connectionDistance) {
            context.strokeStyle = `rgba(0,245,255,${0.13 * (1 - distance / connectionDistance)})`;
            context.lineWidth = 1;
            context.beginPath();
            context.moveTo(a.x, a.y);
            context.lineTo(b.x, b.y);
            context.stroke();
          }
        }
        const mouseDistance = Math.hypot(a.x - mouse.x, a.y - mouse.y);
        if (mouseDistance < 170) {
          context.strokeStyle = `rgba(0,245,255,${0.28 * (1 - mouseDistance / 170)})`;
          context.beginPath();
          context.moveTo(a.x, a.y);
          context.lineTo(mouse.x, mouse.y);
          context.stroke();
        }
      }

      particles.forEach((particle) => {
        context.fillStyle = 'rgba(0,245,255,.55)';
        context.beginPath();
        context.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
        context.fill();
      });
    };

    const parent = canvas.parentElement;
    const move = (event) => {
      const rect = canvas.getBoundingClientRect();
      mouse.x = event.clientX - rect.left;
      mouse.y = event.clientY - rect.top;
    };
    const leave = () => { mouse.x = -9999; mouse.y = -9999; };
    resize();
    draw();
    window.addEventListener('resize', resize);
    parent?.addEventListener('mousemove', move);
    parent?.addEventListener('mouseleave', leave);
    window.addEventListener('beforeunload', () => cancelAnimationFrame(animationFrame), { once: true });
  }

  function initProjects() {
    const projects = Array.isArray(window.PORTFOLIO_PROJECTS) ? window.PORTFOLIO_PROJECTS : [];
    const cards = $$('.project-card[data-project-index]');
    const filters = $$('.project-filters [data-filter]');
    const modal = $('#project-modal');
    if (!cards.length || !modal || !projects.length) return;

    const dialog = $('.project-modal-dialog', modal);
    const image = $('#modal-image');
    const category = $('#modal-category');
    const title = $('#modal-title');
    const description = $('#modal-description');
    const tags = $('#modal-tags');
    const link = $('#modal-link');
    const thumbs = $('#modal-thumbs');
    const count = $('#modal-count');
    const prev = $('.modal-prev', modal);
    const next = $('.modal-next', modal);
    const closeButton = $('.modal-close', modal);
    let activeProject = null;
    let activeIndex = 0;
    let lastFocused = null;

    filters.forEach((filter) => {
      filter.addEventListener('click', () => {
        const selected = filter.dataset.filter;
        filters.forEach((button) => button.classList.toggle('active', button === filter));
        cards.forEach((card) => {
          const visible = selected === 'All' || card.dataset.category === selected;
          card.classList.toggle('is-hidden', !visible);
        });
      });
    });

    const renderImage = () => {
      if (!activeProject) return;
      const gallery = activeProject.gallery?.length ? activeProject.gallery : [activeProject.img];
      const multi = gallery.length > 1;
      image.src = gallery[activeIndex];
      image.alt = activeProject.title;
      count.textContent = multi ? `${activeIndex + 1} / ${gallery.length}` : '';
      count.hidden = !multi;
      prev.hidden = !multi;
      next.hidden = !multi;
      $$('.modal-thumb', thumbs).forEach((thumb, index) => thumb.classList.toggle('active', index === activeIndex));
    };

    const open = (index, trigger) => {
      const project = projects[index];
      if (!project) return;
      activeProject = project;
      activeIndex = 0;
      lastFocused = trigger;
      category.textContent = project.category;
      title.textContent = project.title;
      description.textContent = project.desc;
      tags.innerHTML = '';
      project.tags.forEach((tag) => {
        const span = document.createElement('span');
        span.textContent = tag;
        tags.append(span);
      });
      thumbs.innerHTML = '';
      const gallery = project.gallery?.length ? project.gallery : [project.img];
      if (gallery.length > 1) {
        gallery.forEach((source, imageIndex) => {
          const button = document.createElement('button');
          button.type = 'button';
          button.className = 'modal-thumb';
          button.setAttribute('aria-label', `Show image ${imageIndex + 1}`);
          const img = document.createElement('img');
          img.src = source;
          img.alt = '';
          button.append(img);
          button.addEventListener('click', () => {
            activeIndex = imageIndex;
            renderImage();
          });
          thumbs.append(button);
        });
      }
      const hasLink = project.link && project.link !== '#';
      link.hidden = !hasLink;
      if (hasLink) link.href = project.link;
      renderImage();
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      window.setTimeout(() => closeButton.focus(), 50);
    };

    const close = () => {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('modal-open');
      lastFocused?.focus();
      activeProject = null;
    };

    const move = (direction) => {
      if (!activeProject) return;
      const gallery = activeProject.gallery?.length ? activeProject.gallery : [activeProject.img];
      activeIndex = (activeIndex + direction + gallery.length) % gallery.length;
      renderImage();
    };

    cards.forEach((card) => {
      const openCard = () => open(Number(card.dataset.projectIndex), card);
      card.addEventListener('click', openCard);
      card.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          openCard();
        }
      });
    });
    closeButton.addEventListener('click', close);
    prev.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    modal.addEventListener('click', (event) => { if (event.target === modal) close(); });
    dialog.addEventListener('click', (event) => event.stopPropagation());
    document.addEventListener('keydown', (event) => {
      if (!modal.classList.contains('is-open')) return;
      if (event.key === 'Escape') close();
      if (event.key === 'ArrowLeft') move(-1);
      if (event.key === 'ArrowRight') move(1);
      if (event.key === 'Tab') {
        const focusable = $$('button:not([hidden]), a:not([hidden])', modal).filter((node) => !node.hasAttribute('disabled'));
        if (!focusable.length) return;
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
        if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
      }
    });
  }

  function initContactForm() {
    const form = $('#contact-form');
    if (!form) return;
    const button = $('.contact-submit', form);
    const buttonLabel = $('span', button);
    const status = $('#contact-status');
    const defaultLabel = buttonLabel?.textContent || 'Deploy Message';

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      button.disabled = true;
      if (buttonLabel) buttonLabel.textContent = 'deploying...';
      status.textContent = '';
      status.className = 'contact-status';

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { Accept: 'application/json' },
        });
        const data = await response.json().catch(() => ({ ok: false, message: 'The server returned an invalid response.' }));
        if (!response.ok || !data.ok) {
          throw Object.assign(new Error(data.message || 'Unable to send the message.'), { fallback: data.fallback });
        }
        status.textContent = data.message;
        status.classList.add('success');
        if (buttonLabel) buttonLabel.textContent = 'connection.established';
        form.reset();
        window.setTimeout(() => {
          if (buttonLabel) buttonLabel.textContent = defaultLabel;
          button.disabled = false;
        }, 2600);
      } catch (error) {
        status.textContent = error.message || 'Unable to send the message.';
        status.classList.add('error');
        if (buttonLabel) buttonLabel.textContent = defaultLabel;
        button.disabled = false;
        if (error.fallback) {
          window.setTimeout(() => { window.location.href = error.fallback; }, 900);
        }
      }
    });
  }

  function initCodeBackground() {
    const canvas = $('[data-code-background]');
    if (!canvas || reducedMotion) return;
    const context = canvas.getContext('2d');
    if (!context) return;
    const glyphs = '01{}[]()<>=;*/+-&|!?$#abcdef0x:.'.split('');
    const fontSize = 14;
    let width = 0;
    let height = 0;
    let columns = 0;
    let drops = [];
    let lastFrame = 0;

    const resize = () => {
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      width = window.innerWidth;
      height = window.innerHeight;
      canvas.width = width * dpr;
      canvas.height = height * dpr;
      canvas.style.width = `${width}px`;
      canvas.style.height = `${height}px`;
      context.setTransform(dpr, 0, 0, dpr, 0, 0);
      columns = Math.floor(width / fontSize);
      drops = Array.from({ length: columns }, () => Math.random() * (-height / fontSize));
    };

    const draw = (time) => {
      requestAnimationFrame(draw);
      if (document.hidden || time - lastFrame < 120) return;
      lastFrame = time;
      context.fillStyle = 'rgba(5,7,10,.05)';
      context.fillRect(0, 0, width, height);
      context.font = `${fontSize}px "JetBrains Mono", monospace`;
      for (let i = 0; i < columns; i += 2) {
        if (Math.random() > 0.45) continue;
        const glyph = glyphs[Math.floor(Math.random() * glyphs.length)];
        const x = i * fontSize;
        const y = drops[i] * fontSize;
        context.fillStyle = Math.random() > 0.985 ? 'rgba(0,245,255,.28)' : 'rgba(0,245,255,.07)';
        context.fillText(glyph, x, y);
        if (y > height && Math.random() > 0.985) drops[i] = Math.random() * -20;
        drops[i] += 1;
      }
    };
    resize();
    requestAnimationFrame(draw);
    window.addEventListener('resize', resize);
  }

  initPreloader();
  initHeader();
  initScrollProgress();
  initCursorGlow();
  initHeroGlow();
  initLocalTime();
  initReveals();
  initCounters();
  initSkillBars();
  initMagneticButtons();
  initParticleField();
  initProjects();
  initContactForm();
  initCodeBackground();
})();
