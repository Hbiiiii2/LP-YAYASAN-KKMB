/**
 * YKKMB BSD — Interactive Theme Script
 * Orbit Glass Hero Slider, Mega-Menus, Inline Search, Lightbox, AJAX Forms & Utilities
 */
(function () {
  'use strict';

  function qs(selector, root) {
    return (root || document).querySelector(selector);
  }

  function qsa(selector, root) {
    return Array.prototype.slice.call((root || document).querySelectorAll(selector));
  }

  function getCookie(name) {
    var escaped = name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    var match = document.cookie.match(new RegExp('(?:^|; )' + escaped + '=([^;]*)'));
    return match ? decodeURIComponent(match[1]) : '';
  }

  function syncCsrfInputs(scope) {
    var token = getCookie('csrf_cookie_name');
    if (!token) return;
    qsa('input[name="csrf_test_name"]', scope).forEach(function (input) {
      input.value = token;
    });
  }

  var toastTimer = null;
  function showToast(message, isError) {
    var toast = qs('#toast');
    var msgEl = qs('#toastMsg');
    if (!toast || !msgEl) return;
    msgEl.textContent = message;
    toast.classList.toggle('is-error', Boolean(isError));
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toast.classList.remove('show');
    }, 3600);
  }

  /* 1. Sticky Header & Floating Back-to-Top */
  function initScrollChrome() {
    var header = qs('#siteHeader');
    var totop = qs('#totop');
    var yearEl = qs('#year');
    if (yearEl) yearEl.textContent = String(new Date().getFullYear());

    function onScroll() {
      var y = window.scrollY || window.pageYOffset || 0;
      if (header) header.classList.toggle('scrolled', y > 10);
      if (totop) totop.classList.toggle('visible', y > 340);
    }

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    if (totop) {
      totop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  }

  /* 2. Mega-Menus, Inline Search Bar & Mobile Drawer */
  function initHeaderInteractions() {
    var triggers = qsa('[data-mega-trigger]');
    var panels = qsa('.mega-panel');
    var backdrop = qs('#megaBackdrop');
    var activeMega = null;

    function closeAllMega() {
      activeMega = null;
      triggers.forEach(function (btn) {
        btn.setAttribute('aria-expanded', 'false');
      });
      panels.forEach(function (panel) {
        panel.classList.remove('open');
      });
      if (backdrop) {
        backdrop.classList.remove('open');
        backdrop.setAttribute('aria-hidden', 'true');
      }
    }

    function openMega(name) {
      var panel = qs('#mega-' + name);
      var trigger = qs('[data-mega-trigger="' + name + '"]');
      if (!panel || !trigger) return;

      closeAllMega();
      closeSearch();

      activeMega = name;
      trigger.setAttribute('aria-expanded', 'true');
      panel.classList.add('open');
      if (backdrop) {
        backdrop.classList.add('open');
        backdrop.setAttribute('aria-hidden', 'false');
      }
    }

    triggers.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var name = btn.getAttribute('data-mega-trigger');
        if (activeMega === name) {
          closeAllMega();
        } else {
          openMega(name);
        }
      });
    });

    if (backdrop) {
      backdrop.addEventListener('click', closeAllMega);
    }

    document.addEventListener('click', function (e) {
      if (!activeMega) return;
      if (!e.target.closest('.nav-item') && !e.target.closest('.mega-panel')) {
        closeAllMega();
      }
    });

    // Expandable inline search
    var searchToggle = qs('#searchToggleBtn');
    var searchOverlay = qs('#headerSearchOverlay');
    var searchClose = qs('#searchCloseBtn');
    var searchInput = qs('#headerSearchInput');

    function closeSearch() {
      if (!searchOverlay) return;
      searchOverlay.classList.remove('open');
      searchOverlay.setAttribute('aria-hidden', 'true');
      if (searchToggle) searchToggle.setAttribute('aria-expanded', 'false');
    }

    function openSearch() {
      if (!searchOverlay) return;
      closeAllMega();
      searchOverlay.classList.add('open');
      searchOverlay.setAttribute('aria-hidden', 'false');
      if (searchToggle) searchToggle.setAttribute('aria-expanded', 'true');
      if (searchInput) {
        setTimeout(function () { searchInput.focus(); }, 60);
      }
    }

    if (searchToggle) {
      searchToggle.addEventListener('click', function () {
        if (searchOverlay && searchOverlay.classList.contains('open')) {
          closeSearch();
        } else {
          openSearch();
        }
      });
    }

    if (searchClose) {
      searchClose.addEventListener('click', function () {
        closeSearch();
        if (searchToggle) searchToggle.focus();
      });
    }

    // Mobile drawer
    var mobileBtn = qs('#mobileMenuBtn');
    var drawer = qs('#mobileDrawer');
    var drawerClose = qs('#mobileDrawerClose');

    function closeDrawer() {
      if (!drawer) return;
      drawer.classList.remove('open');
      drawer.setAttribute('aria-hidden', 'true');
      if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }

    function openDrawer() {
      if (!drawer) return;
      closeAllMega();
      closeSearch();
      drawer.classList.add('open');
      drawer.setAttribute('aria-hidden', 'false');
      if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
      if (drawerClose) drawerClose.focus();
    }

    if (mobileBtn) mobileBtn.addEventListener('click', openDrawer);
    if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
    if (drawer) {
      drawer.addEventListener('click', function (e) {
        if (e.target === drawer) closeDrawer();
      });
      qsa('a', drawer).forEach(function (link) {
        link.addEventListener('click', closeDrawer);
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        if (activeMega) closeAllMega();
        if (searchOverlay && searchOverlay.classList.contains('open')) closeSearch();
        if (drawer && drawer.classList.contains('open')) closeDrawer();
      }
    });
  }

  /* 3. Orbit Glass Hero Slider (yiim.or.id scroll-snap + pill tabs + pause) */
  function initHeroSlider() {
    var track = qs('#heroTrack');
    if (!track) return;

    var slides = qsa('.hero-slide', track);
    var total = slides.length;
    if (total <= 1) return;

    var prevBtn = qs('#heroPrev');
    var nextBtn = qs('#heroNext');
    var tabs = qsa('[data-hero-go]');
    var counter = qs('#heroCounter');
    var pauseBtn = qs('#heroPauseBtn');
    var pauseLabel = qs('#heroPauseLabel');

    var current = 0;
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var paused = prefersReduced;
    var timer = null;

    function updateUi(index) {
      current = ((index % total) + total) % total;
      tabs.forEach(function (tab) {
        var idx = parseInt(tab.getAttribute('data-hero-go') || '0', 10);
        var active = idx === current;
        tab.classList.toggle('active', active);
        tab.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      if (counter) {
        counter.textContent = (current + 1) + ' / ' + total;
      }
    }

    function goTo(index, instant) {
      var target = ((index % total) + total) % total;
      updateUi(target);
      var left = target * track.clientWidth;
      track.scrollTo({
        left: left,
        behavior: instant || prefersReduced ? 'auto' : 'smooth'
      });
    }

    function startTimer() {
      stopTimer();
      if (paused) return;
      timer = setInterval(function () {
        goTo(current + 1, false);
      }, 6500);
    }

    function stopTimer() {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    }

    function syncPauseUi() {
      if (pauseBtn) pauseBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
      if (pauseLabel) pauseLabel.textContent = paused ? 'Putar' : 'Jeda';
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goTo(current - 1, false);
        startTimer();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goTo(current + 1, false);
        startTimer();
      });
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var idx = parseInt(tab.getAttribute('data-hero-go') || '0', 10);
        goTo(idx, false);
        startTimer();
      });
    });

    if (pauseBtn) {
      syncPauseUi();
      pauseBtn.addEventListener('click', function () {
        paused = !paused;
        syncPauseUi();
        if (paused) stopTimer();
        else startTimer();
      });
    }

    var scrollDebounce = null;
    track.addEventListener('scroll', function () {
      clearTimeout(scrollDebounce);
      scrollDebounce = setTimeout(function () {
        if (!track.clientWidth) return;
        var approx = Math.round(track.scrollLeft / track.clientWidth);
        if (approx !== current && approx >= 0 && approx < total) {
          updateUi(approx);
        }
      }, 90);
    }, { passive: true });

    window.addEventListener('resize', function () {
      goTo(current, true);
    });

    startTimer();
  }

  /* 4. Filter Tabs (Achievements & Gallery) */
  function initFilters() {
    qsa('[data-filter-group]').forEach(function (groupEl) {
      var groupName = groupEl.getAttribute('data-filter-group');
      var listEl = qs('[data-filter-list="' + groupName + '"]');
      var emptyEl = qs('[data-filter-empty="' + groupName + '"]');
      if (!listEl) return;

      var buttons = qsa('.filter-btn', groupEl);
      var items = qsa('[data-filter-value]', listEl);

      buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var selected = (btn.getAttribute('data-filter') || 'semua').toLowerCase();
          buttons.forEach(function (b) {
            var active = b === btn;
            b.classList.toggle('active', active);
            b.setAttribute('aria-pressed', active ? 'true' : 'false');
          });

          var visibleCount = 0;
          items.forEach(function (item) {
            var val = (item.getAttribute('data-filter-value') || '').toLowerCase();
            var match = selected === 'semua' || val === selected;
            item.classList.toggle('hidden', !match);
            if (match) visibleCount += 1;
          });

          if (emptyEl) emptyEl.classList.toggle('hidden', visibleCount > 0);
        });
      });
    });
  }

  /* 5. FAQ Accordion */
  function initFaq() {
    var items = qsa('.faq-item');
    if (!items.length) return;

    items.forEach(function (item) {
      var btn = qs('.faq-q', item);
      if (!btn) return;
      btn.addEventListener('click', function () {
        var willOpen = !item.classList.contains('open');
        items.forEach(function (other) {
          other.classList.remove('open');
          var otherBtn = qs('.faq-q', other);
          if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
        });
        if (willOpen) {
          item.classList.add('open');
          btn.setAttribute('aria-expanded', 'true');
        }
      });
    });
  }

  /* 6. Downloads Live Search */
  function initDownloadSearch() {
    var input = qs('#dlSearch');
    var list = qs('#dlList');
    if (!input || !list) return;

    var cards = qsa('.dl-item', list);
    var blocks = qsa('.dl-category-block', list);
    var countEl = qs('#dlCountLabel');
    var emptyEl = qs('#dlEmpty');
    var totalCount = cards.length;

    input.addEventListener('input', function () {
      var term = input.value.trim().toLowerCase();
      var visible = 0;

      cards.forEach(function (card) {
        var haystack = (card.getAttribute('data-search') || card.textContent || '').toLowerCase();
        var match = !term || haystack.indexOf(term) !== -1;
        card.classList.toggle('hidden', !match);
        if (match) visible += 1;
      });

      blocks.forEach(function (block) {
        var visibleInBlock = qsa('.dl-item:not(.hidden)', block).length;
        block.classList.toggle('hidden', visibleInBlock === 0);
      });

      if (countEl) {
        countEl.textContent = term
          ? 'Menampilkan ' + visible + ' dari ' + totalCount + ' dokumen.'
          : 'Menampilkan ' + totalCount + ' dokumen tersedia.';
      }
      if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
    });
  }

  /* 7. Lightbox */
  function initLightbox() {
    var box = qs('#lightbox');
    var img = qs('#lightboxImg');
    var cap = qs('#lightboxCap');
    var closeBtn = qs('#lightboxClose');
    if (!box || !img || !cap) return;

    var lastTrigger = null;

    function openBox(src, title, trigger) {
      lastTrigger = trigger || null;
      img.src = src;
      img.alt = title || 'Pratinjau galeri';
      cap.textContent = title || '';
      box.classList.add('open');
      box.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (closeBtn) closeBtn.focus();
    }

    function closeBox() {
      box.classList.remove('open');
      box.setAttribute('aria-hidden', 'true');
      img.src = '';
      document.body.style.overflow = '';
      if (lastTrigger && typeof lastTrigger.focus === 'function') {
        lastTrigger.focus();
      }
    }

    document.addEventListener('click', function (e) {
      var trigger = e.target.closest('[data-lightbox-src]');
      if (!trigger) return;
      e.preventDefault();
      var src = trigger.getAttribute('data-lightbox-src');
      var title = trigger.getAttribute('data-lightbox-title') || '';
      if (src) openBox(src, title, trigger);
    });

    if (closeBtn) closeBtn.addEventListener('click', closeBox);
    box.addEventListener('click', function (e) {
      if (e.target === box) closeBox();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && box.classList.contains('open')) closeBox();
    });
  }

  /* 8. Contact Form AJAX */
  function initContactForm() {
    var form = qs('#contactForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      syncCsrfInputs(form);

      var btn = qs('button[type="submit"]', form);
      var feedback = qs('#contactFeedback');
      var origLabel = btn ? btn.innerHTML : '';

      if (btn) {
        btn.disabled = true;
        btn.textContent = 'Mengirim...';
      }

      fetch(form.action, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        },
        body: new FormData(form),
        credentials: 'same-origin'
      })
        .then(function (res) {
          return res.json().then(function (data) {
            return { ok: res.ok, data: data };
          });
        })
        .then(function (result) {
          syncCsrfInputs();
          var data = result.data || {};
          var isSuccess = result.ok && (data.success === true || data.status === 'ok' || data.status === 'success');
          var errText = '';
          if (!isSuccess && data.errors && typeof data.errors === 'object') {
            errText = Object.keys(data.errors).map(function (k) { return data.errors[k]; }).join(' ');
          }
          var msg = data.message || errText || (isSuccess ? 'Pesan Anda berhasil dikirim.' : 'Terjadi kesalahan saat mengirim pesan.');

          if (feedback) {
            feedback.className = 'alert ' + (isSuccess ? 'alert-success' : 'alert-error');
            feedback.textContent = msg;
            feedback.classList.remove('hidden');
          }
          showToast(msg, !isSuccess);
          if (isSuccess) form.reset();
        })
        .catch(function () {
          var fallbackMsg = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
          if (feedback) {
            feedback.className = 'alert alert-error';
            feedback.textContent = fallbackMsg;
            feedback.classList.remove('hidden');
          }
          showToast(fallbackMsg, true);
        })
        .finally(function () {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = origLabel;
          }
        });
    });
  }

  /* 9. Article Comment & Copy URL */
  function initArticleTools() {
    var commentForm = qs('#commentForm');
    var parentInput = qs('#commentParentId');
    var replyBanner = qs('#replyBanner');
    var replyNameEl = qs('#replyToName');
    var cancelReply = qs('#cancelReplyBtn');
    var textarea = qs('#commentMsg');
    var counter = qs('#commentCounter');

    if (textarea && counter) {
      var maxLen = parseInt(textarea.getAttribute('maxlength') || '2000', 10) || 2000;
      function updateCount() {
        counter.textContent = textarea.value.length + ' / ' + maxLen;
      }
      updateCount();
      textarea.addEventListener('input', updateCount);
    }

    if (commentForm && parentInput && replyBanner && replyNameEl) {
      qsa('[data-reply-id]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          parentInput.value = btn.getAttribute('data-reply-id') || '';
          replyNameEl.textContent = btn.getAttribute('data-reply-author') || 'Komentar';
          replyBanner.classList.remove('hidden');
          commentForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
          if (textarea) textarea.focus();
        });
      });

      if (cancelReply) {
        cancelReply.addEventListener('click', function () {
          parentInput.value = '';
          replyBanner.classList.add('hidden');
        });
      }

      commentForm.addEventListener('submit', function () {
        syncCsrfInputs(commentForm);
      });
    }

    qsa('[data-copy-url]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var url = btn.getAttribute('data-copy-url') || window.location.href;
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(url).then(function () {
            showToast('Tautan artikel disalin ke papan klip.', false);
          });
        } else {
          showToast('Tautan siap disalin: ' + url, false);
        }
      });
    });
  }

  /* 10. Program Explorer Tabs */
  function initProgramExplorer() {
    var tabs = qsa('[data-prog-tab]');
    var panels = qsa('.prog-focus-panel');
    if (!tabs.length || !panels.length) return;

    function activateTab(tab, updateUrl) {
      var targetId = tab.getAttribute('data-prog-tab');
      var slug = tab.getAttribute('data-prog-slug');
      tabs.forEach(function (t) {
        var active = t === tab;
        t.classList.toggle('active', active);
        t.setAttribute('aria-selected', active ? 'true' : 'false');
      });

      panels.forEach(function (panel) {
        var match = panel.id === targetId;
        panel.classList.toggle('active', match);
        if (match) panel.removeAttribute('hidden');
        else panel.setAttribute('hidden', 'hidden');
      });

      if (updateUrl && slug && window.history && window.history.replaceState) {
        try {
          var nextUrl = new URL(window.location.href);
          nextUrl.searchParams.set('fokus', slug);
          window.history.replaceState({}, '', nextUrl.toString());
        } catch (err) {
          // Ignore URL errors
        }
      }
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        activateTab(tab, true);
        if (window.innerWidth < 960) {
          var stage = qs('#progExplorerStage');
          if (stage) stage.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    syncCsrfInputs();
    initScrollChrome();
    initHeaderInteractions();
    initHeroSlider();
    initFilters();
    initFaq();
    initDownloadSearch();
    initLightbox();
    initContactForm();
    initArticleTools();
    initProgramExplorer();
  });
})();
