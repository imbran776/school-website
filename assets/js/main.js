// ============================================
// main.js — Web Sekolah Profesional
// Versi: 2.0 — Full Featured
// ============================================

document.addEventListener('DOMContentLoaded', function () {

  // =========================================
  // 1. PAGE PRELOADER
  // =========================================
  const preloader = document.getElementById('preloader');
  if (preloader) {
    window.addEventListener('load', function () {
      setTimeout(function () {
        preloader.classList.add('hidden');
      }, 800);
    });
    // Fallback kalau load event lambat
    setTimeout(function () {
      preloader.classList.add('hidden');
    }, 3000);
  }

  // =========================================
  // 2. SCROLL PROGRESS BAR
  // =========================================
  const progressBar = document.getElementById('scrollProgress');
  if (progressBar) {
    window.addEventListener('scroll', function () {
      const scrollTop    = window.scrollY;
      const docHeight    = document.documentElement.scrollHeight - window.innerHeight;
      const scrollPct    = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
      progressBar.style.width = scrollPct + '%';
    }, { passive: true });
  }

  // =========================================
  // 3. NAVBAR: sticky + mobile toggle
  // =========================================
  const navbar    = document.getElementById('navbar');
  const navToggle = document.getElementById('navToggle');
  const navMenu   = document.getElementById('navMenu');
  const searchBtn = document.getElementById('searchBtn');

  if (navbar) {
    window.addEventListener('scroll', function () {
      navbar.classList.toggle('scrolled', window.scrollY > 60);
    }, { passive: true });
  }

  if (navToggle && navMenu) {
    navToggle.addEventListener('click', function () {
      navToggle.classList.toggle('active');
      navMenu.classList.toggle('open');
    });
    document.addEventListener('click', function (e) {
      if (navbar && !navbar.contains(e.target)) {
        navToggle.classList.remove('active');
        navMenu.classList.remove('open');
      }
    });
  }

  // =========================================
  // 4. SEARCH OVERLAY
  // =========================================
  const searchOverlay = document.getElementById('searchOverlay');
  const searchInput   = document.getElementById('searchInput');
  const searchClose   = document.getElementById('searchClose');

  if (searchBtn && searchOverlay) {
    searchBtn.addEventListener('click', function () {
      searchOverlay.classList.add('open');
      setTimeout(function () { searchInput && searchInput.focus(); }, 100);
    });
  }
  if (searchClose) {
    searchClose.addEventListener('click', function () {
      searchOverlay.classList.remove('open');
    });
  }
  if (searchOverlay) {
    searchOverlay.addEventListener('click', function (e) {
      if (e.target === searchOverlay) searchOverlay.classList.remove('open');
    });
  }

  // Live search (AJAX sederhana)
  if (searchInput) {
    var searchTimer;
    searchInput.addEventListener('input', function () {
      clearTimeout(searchTimer);
      var q = this.value.trim();
      var resultsEl = document.getElementById('searchResults');
      if (!resultsEl) return;

      if (q.length < 2) {
        resultsEl.innerHTML = '';
        return;
      }
      resultsEl.innerHTML = '<div style="color:rgba(255,255,255,0.5);text-align:center;padding:20px">Mencari...</div>';

      searchTimer = setTimeout(function () {
        var baseUrl = document.querySelector('meta[name="base-url"]');
        var url     = (baseUrl ? baseUrl.content : '/') + 'search.php?q=' + encodeURIComponent(q);
        fetch(url)
          .then(function (r) { return r.json(); })
          .then(function (data) {
            if (!data.length) {
              resultsEl.innerHTML = '<div style="color:rgba(255,255,255,0.5);text-align:center;padding:20px">Tidak ada hasil untuk "' + q + '"</div>';
              return;
            }
            resultsEl.innerHTML = data.slice(0, 6).map(function (item) {
              return '<a href="' + item.url + '" class="search-result-item">'
                + '<div class="search-result-title">' + item.judul + '</div>'
                + '<div class="search-result-meta">' + item.kategori + ' &middot; ' + item.tanggal + '</div>'
                + '</a>';
            }).join('');
          })
          .catch(function () {
            resultsEl.innerHTML = '';
          });
      }, 400);
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && searchOverlay) searchOverlay.classList.remove('open');
    // Ctrl+K untuk buka search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
      e.preventDefault();
      if (searchOverlay) {
        searchOverlay.classList.toggle('open');
        setTimeout(function () { searchInput && searchInput.focus(); }, 100);
      }
    }
  });

  // =========================================
  // 5. SCROLL REVEAL ANIMATION
  // =========================================
  var reveals = document.querySelectorAll('.reveal');
  if (reveals.length && 'IntersectionObserver' in window) {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry, i) {
        if (entry.isIntersecting) {
          setTimeout(function () {
            entry.target.classList.add('visible');
          }, (i % 5) * 100);
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    reveals.forEach(function (el) { revealObserver.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('visible'); });
  }

  // =========================================
  // 6. COUNTER ANIMATION
  // =========================================
  function animateCounter(el, targetStr, duration) {
    var suffix  = targetStr.replace(/[0-9.,]/g, '');
    var target  = parseInt(targetStr.replace(/\D/g, ''), 10);
    if (isNaN(target)) return;
    var start     = 0;
    var startTime = null;
    function step(timestamp) {
      if (!startTime) startTime = timestamp;
      var progress = Math.min((timestamp - startTime) / duration, 1);
      var ease     = 1 - Math.pow(1 - progress, 4);
      var current  = Math.floor(ease * target);
      el.textContent = current.toLocaleString('id-ID') + suffix;
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  if ('IntersectionObserver' in window) {
    var counterObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var el = entry.target;
          var raw = el.dataset.count;
          if (raw) animateCounter(el, raw, 2000);
          counterObserver.unobserve(el);
        }
      });
    }, { threshold: 0.5 });
    document.querySelectorAll('[data-count]').forEach(function (el) {
      counterObserver.observe(el);
    });
  }

  // =========================================
  // 7. BACK TO TOP BUTTON
  // =========================================
  var backTop = document.createElement('button');
  backTop.id        = 'backTop';
  backTop.innerHTML = '↑';
  backTop.setAttribute('aria-label', 'Kembali ke atas');
  backTop.style.cssText = [
    'position:fixed','bottom:28px','right:28px','width:44px','height:44px',
    'background:var(--navy)','color:#fff','border:none','border-radius:50%',
    'font-size:1.1rem','cursor:pointer','opacity:0','pointer-events:none',
    'transition:opacity 0.3s,transform 0.3s,background 0.3s',
    'box-shadow:0 4px 16px rgba(0,0,0,0.2)','z-index:800',
    'display:flex','align-items:center','justify-content:center'
  ].join(';');
  document.body.appendChild(backTop);

  window.addEventListener('scroll', function () {
    var show = window.scrollY > 400;
    backTop.style.opacity         = show ? '1' : '0';
    backTop.style.pointerEvents   = show ? 'auto' : 'none';
  }, { passive: true });
  backTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  backTop.addEventListener('mouseenter', function () { this.style.background='var(--gold)'; this.style.color='var(--navy)'; this.style.transform='translateY(-3px)'; });
  backTop.addEventListener('mouseleave', function () { this.style.background='var(--navy)'; this.style.color='#fff'; this.style.transform=''; });

  // =========================================
  // 8. DARK MODE TOGGLE
  // =========================================
  var darkToggle = document.querySelector('.dark-toggle');
  var isDark     = localStorage.getItem('darkMode') === '1';

  function applyDark(on) {
    document.body.classList.toggle('dark-mode', on);
    if (darkToggle) darkToggle.textContent = on ? '☀️' : '🌙';
    localStorage.setItem('darkMode', on ? '1' : '0');
  }
  applyDark(isDark);
  if (darkToggle) {
    darkToggle.addEventListener('click', function () {
      applyDark(!document.body.classList.contains('dark-mode'));
    });
  }

  // =========================================
  // 9. COOKIE NOTICE
  // =========================================
  var cookieBar = document.getElementById('cookieBar');
  if (cookieBar && !localStorage.getItem('cookieAccepted')) {
    setTimeout(function () { cookieBar.classList.add('show'); }, 2000);
  }
  var cookieBtn = document.getElementById('cookieAccept');
  if (cookieBtn) {
    cookieBtn.addEventListener('click', function () {
      localStorage.setItem('cookieAccepted', '1');
      if (cookieBar) { cookieBar.style.transform = 'translateY(100%)'; }
    });
  }

  // =========================================
  // 10. SHARE BUTTONS
  // =========================================
  document.querySelectorAll('[data-share]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var type  = this.dataset.share;
      var url   = encodeURIComponent(window.location.href);
      var title = encodeURIComponent(document.title);
      var links = {
        facebook: 'https://www.facebook.com/sharer/sharer.php?u=' + url,
        twitter:  'https://twitter.com/intent/tweet?url=' + url + '&text=' + title,
        whatsapp: 'https://wa.me/?text=' + title + '%20' + url,
      };
      if (type === 'copy') {
        navigator.clipboard.writeText(window.location.href).then(function () {
          var orig = btn.innerHTML;
          btn.innerHTML = '✅ Disalin!';
          setTimeout(function () { btn.innerHTML = orig; }, 2000);
        });
      } else if (links[type]) {
        window.open(links[type], '_blank', 'width=600,height=400');
      }
    });
  });

  // =========================================
  // 11. IMAGE PREVIEW ON FILE INPUT
  // =========================================
  document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var preview = document.getElementById(this.dataset.preview);
      if (!preview || !this.files[0]) return;
      var reader = new FileReader();
      reader.onload = function (e) {
        preview.src = e.target.result;
        preview.parentElement.style.display = 'block';
      };
      reader.readAsDataURL(this.files[0]);
    });
  });

  // =========================================
  // 12. SMOOTH SCROLL FOR ANCHORS
  // =========================================
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      var target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        var offset = 80; // tinggi navbar
        var top    = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: top, behavior: 'smooth' });
      }
    });
  });

  // =========================================
  // 13. AUTO-HIDE FLASH ALERTS
  // =========================================
  document.querySelectorAll('.alert').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity 0.5s ease, max-height 0.5s ease';
      el.style.opacity    = '0';
      el.style.maxHeight  = '0';
      el.style.overflow   = 'hidden';
      el.style.padding    = '0';
      el.style.margin     = '0';
      setTimeout(function () { el.remove(); }, 500);
    }, 5000);
  });

  // =========================================
  // 14. TYPING ANIMATION (hero)
  // =========================================
  var typedEl = document.getElementById('typedText');
  if (typedEl) {
    var words   = typedEl.dataset.words ? JSON.parse(typedEl.dataset.words) : [];
    var cursor  = document.createElement('span');
    cursor.className = 'typed-cursor';
    typedEl.parentNode.insertBefore(cursor, typedEl.nextSibling);

    var wIndex = 0, cIndex = 0, deleting = false;
    function typeLoop() {
      var word    = words[wIndex % words.length];
      var speed   = deleting ? 60 : 110;
      if (!deleting && cIndex <= word.length) {
        typedEl.textContent = word.slice(0, cIndex++);
      } else if (deleting && cIndex >= 0) {
        typedEl.textContent = word.slice(0, cIndex--);
      }
      if (!deleting && cIndex > word.length) {
        deleting = true; speed = 2000;
      } else if (deleting && cIndex < 0) {
        deleting = false; wIndex++; speed = 400;
      }
      setTimeout(typeLoop, speed);
    }
    if (words.length) typeLoop();
  }

  // =========================================
  // 15. ACTIVE NAV HIGHLIGHT (scroll spy)
  // =========================================
  var sections  = document.querySelectorAll('section[id]');
  var navLinks  = document.querySelectorAll('.nav-menu a');
  if (sections.length && navLinks.length) {
    window.addEventListener('scroll', function () {
      var scrollY = window.scrollY + 100;
      sections.forEach(function (sec) {
        if (scrollY >= sec.offsetTop && scrollY < sec.offsetTop + sec.offsetHeight) {
          navLinks.forEach(function (a) {
            a.classList.toggle('active', a.getAttribute('href') === '#' + sec.id);
          });
        }
      });
    }, { passive: true });
  }

  // =========================================
  // 16. TABLE ROW CLICK (admin)
  // =========================================
  document.querySelectorAll('tr[data-href]').forEach(function (row) {
    row.style.cursor = 'pointer';
    row.addEventListener('click', function () {
      window.location.href = this.dataset.href;
    });
  });

  // =========================================
  // 17. CONFIRM DELETE (semua tombol hapus)
  // =========================================
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(this.dataset.confirm || 'Yakin ingin menghapus?')) {
        e.preventDefault();
      }
    });
  });

  // =========================================
  // 18. PRINT BUTTON
  // =========================================
  document.querySelectorAll('[data-print]').forEach(function (btn) {
    btn.addEventListener('click', function () { window.print(); });
  });

  // =========================================
  // 19. LAZY LOAD IMAGES
  // =========================================
  if ('IntersectionObserver' in window) {
    var lazyObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var img = entry.target;
          if (img.dataset.src) {
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
          }
          lazyObserver.unobserve(img);
        }
      });
    });
    document.querySelectorAll('img[data-src]').forEach(function (img) {
      lazyObserver.observe(img);
    });
  }

  console.log('%c🏫 Web Sekolah v2.0', 'color:#C9A94B;font-size:16px;font-weight:bold;');
  console.log('%cDibuat oleh: Imbran Darwis — S1 Teknik Informatika, Universitas Nusa Nipa Maumere', 'color:#1E3A5F;');
});
