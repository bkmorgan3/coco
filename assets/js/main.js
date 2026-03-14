/**
 * Coconella Theme — Main JS
 */

(function () {
  'use strict';

  // =============================================
  // SCROLL: Sticky header
  // =============================================
  const header = document.getElementById('site-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('scrolled', window.scrollY > 40);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }


  // =============================================
  // MOBILE NAV
  // =============================================
  const menuToggle    = document.getElementById('menu-toggle');
  const mobileNav     = document.getElementById('mobile-nav');
  const mobileClose   = document.getElementById('mobile-nav-close');

  function openMobileNav() {
    if (!mobileNav) return;
    mobileNav.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeMobileNav() {
    if (!mobileNav) return;
    mobileNav.classList.remove('open');
    document.body.style.overflow = '';
  }

  if (menuToggle) menuToggle.addEventListener('click', openMobileNav);
  if (mobileClose) mobileClose.addEventListener('click', closeMobileNav);

  // Close on link click
  document.querySelectorAll('.mobile-nav__link').forEach(link => {
    link.addEventListener('click', closeMobileNav);
  });

  // Close on ESC
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeMobileNav();
  });


  // =============================================
  // SCROLL REVEAL
  // =============================================
  const revealEls = document.querySelectorAll('.reveal');

  if (revealEls.length) {
    const revealObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    revealEls.forEach(el => revealObserver.observe(el));
  }


  // =============================================
  // PORTFOLIO FILTER (Archive page)
  // =============================================
  const filterBtns = document.querySelectorAll('.filter-btn');
  const archiveGrid = document.getElementById('archive-grid');

  if (filterBtns.length && archiveGrid) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;

        // Update active state
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // Show/hide cards
        const cards = archiveGrid.querySelectorAll('.project-card');
        cards.forEach(card => {
          const cats = card.dataset.category || '';
          const show = filter === '*' || cats.split(' ').includes(filter);
          card.style.display = show ? '' : 'none';
        });
      });
    });
  }


  // =============================================
  // CONTACT FORM AJAX
  // =============================================
  const contactForm = document.getElementById('contact-form');
  const formStatus  = document.getElementById('form-status');
  const submitBtn   = document.getElementById('form-submit');

  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const formData = new FormData(contactForm);
      formData.append('action', 'coconella_contact');
      formData.append('nonce', coconella.nonce);

      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending…';

      try {
        const res  = await fetch(coconella.ajaxUrl, { method: 'POST', body: formData });
        const data = await res.json();

        formStatus.style.display = 'block';

        if (data.success) {
          formStatus.textContent = data.data.message;
          formStatus.style.background = '#f0f0f0';
          formStatus.style.border = '1.5px solid #111';
          contactForm.reset();
        } else {
          formStatus.textContent = data.data.message || 'Something went wrong.';
          formStatus.style.background = '#fff0f0';
          formStatus.style.border = '1.5px solid #c00';
        }
      } catch (err) {
        formStatus.style.display = 'block';
        formStatus.textContent = 'Connection error. Please try again.';
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Send Message';
      }
    });
  }


  // =============================================
  // ACTIVE NAV LINK
  // =============================================
  const currentPath = window.location.pathname;
  document.querySelectorAll('.site-nav__link').forEach(link => {
    if (link.getAttribute('href') === currentPath ||
        currentPath.startsWith(new URL(link.href).pathname) && link.getAttribute('href') !== '/') {
      link.classList.add('active');
    }
  });

})();
