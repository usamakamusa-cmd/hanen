// =============================================
// HAVEN OF HOPE FOUNDATION UGANDA - Main JS
// =============================================

document.addEventListener('DOMContentLoaded', function () {

  // ===== HAMBURGER MENU =====
  const hamburger = document.querySelector('.hamburger');
  const navLinks = document.querySelector('.nav-links');

  if (hamburger && navLinks) {
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      hamburger.classList.toggle('active');
    });
    // Close on nav link click
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        hamburger.classList.remove('active');
      });
    });
  }

  // ===== ACTIVE NAV LINK =====
  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-links a').forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage || (currentPage === '' && href === 'index.html')) {
      link.classList.add('active');
    }
  });

  // ===== COUNTER ANIMATION (Home page stats) =====
  function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-target'));
    if (isNaN(target)) return;
    let current = 0;
    const step = Math.ceil(target / 60);
    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      el.textContent = current.toLocaleString() + (el.getAttribute('data-suffix') || '');
    }, 30);
  }

  const counters = document.querySelectorAll('[data-target]');
  if (counters.length > 0) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(c => observer.observe(c));
  }

  // ===== SMOOTH SCROLL =====
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ===== SCROLL REVEAL =====
  const revealElements = document.querySelectorAll('.reveal');
  if (revealElements.length > 0) {
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    revealElements.forEach(el => revealObserver.observe(el));
  }

  // ===== TESTIMONIALS SLIDER (if applicable) =====
  let currentSlide = 0;
  const slides = document.querySelectorAll('.testimonial-slide');
  if (slides.length > 0) {
    function showSlide(n) {
      slides.forEach((s, i) => {
        s.style.display = i === n ? 'block' : 'none';
      });
    }
    showSlide(0);
    setInterval(() => {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    }, 5000);
  }

  // ===== DONATE PAGE AMOUNT CARDS =====
  const donateCards = document.querySelectorAll('.donate-card');
  const customAmountInput = document.querySelector('#customAmount');
  if (donateCards.length > 0) {
    donateCards.forEach(card => {
      card.addEventListener('click', () => {
        donateCards.forEach(c => c.classList.remove('active'));
        card.classList.add('active');
        const amount = card.getAttribute('data-amount');
        if (amount && customAmountInput) {
          customAmountInput.value = amount;
        }
      });
    });
  }

  // ===== PAYMENT METHOD SELECTION =====
  const payMethods = document.querySelectorAll('.payment-method');
  if (payMethods.length > 0) {
    payMethods.forEach(method => {
      method.addEventListener('click', () => {
        payMethods.forEach(m => m.classList.remove('active'));
        method.classList.add('active');
        // Show/hide payment detail fields
        const type = method.getAttribute('data-method');
        document.querySelectorAll('.payment-detail').forEach(d => {
          d.style.display = d.getAttribute('data-for') === type ? 'block' : 'none';
        });
      });
    });
  }

  // ===== FORM VALIDATION HELPER =====
  window.validateForm = function (formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    let valid = true;
    form.querySelectorAll('[required]').forEach(field => {
      if (!field.value.trim()) {
        field.style.borderColor = '#CC0000';
        valid = false;
      } else {
        field.style.borderColor = '';
      }
    });
    return valid;
  };

  // ===== SHOW ALERT =====
  window.showAlert = function (message, type = 'success', containerId = 'formAlert') {
    const alert = document.getElementById(containerId);
    if (!alert) return;
    alert.textContent = message;
    alert.className = `alert alert-${type} show`;
    alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => alert.classList.remove('show'), 8000);
  };

  // ===== MODAL HELPERS =====
  window.openModal = function (modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  };

  window.closeModal = function (modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('open');
    document.body.style.overflow = '';
  };

  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function (e) {
      if (e.target === this) {
        this.classList.remove('open');
        document.body.style.overflow = '';
      }
    });
  });

  document.querySelectorAll('.modal-close').forEach(btn => {
    btn.addEventListener('click', function () {
      this.closest('.modal-overlay').classList.remove('open');
      document.body.style.overflow = '';
    });
  });


});
