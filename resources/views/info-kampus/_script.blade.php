<script>

(function () {
  'use strict';
  var root = document.querySelector('.soskam-page');
  if (!root) return;

  var toastEl = document.getElementById('skToast');
  var toastText = document.getElementById('skToastText');
  var toastTimer = null;

  function showToast(msg) {
    if (!toastEl || !toastText) return;
    toastText.textContent = msg;
    toastEl.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toastEl.classList.remove('show');
    }, 2400);
  }

  function copyText(text, successMsg) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () {
        showToast(successMsg);
      }).catch(function () {
        fallbackCopy(text, successMsg);
      });
    } else {
      fallbackCopy(text, successMsg);
    }
  }

  function fallbackCopy(text, successMsg) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); showToast(successMsg); } catch (e) {}
    document.body.removeChild(ta);
  }

  // Share button
  ['skShareBtn', 'skShareBtnBottom'].forEach(function (id) {
    var btn = document.getElementById(id);
    if (!btn) return;
    btn.addEventListener('click', function () {
      copyText(window.location.href, 'Link halaman berhasil disalin');
    });
  });

  // Copy helper buttons (FAQ & Kalimat Penyelamat)
  root.querySelectorAll('.sk-copy-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.getAttribute('data-copy') || '';
      copyText(text, 'Teks berhasil disalin ke clipboard');
    });
  });

  // Campus filter (12 Fakultas & 5 Kampus)
  var filterWrap = document.getElementById('skCampusFilter');
  if (filterWrap) {
    var filterBtns = filterWrap.querySelectorAll('.sk-tab-btn');
    var facCards = root.querySelectorAll('#skFacGrid .sk-fac-card');
    var campusCards = root.querySelectorAll('#skCampusGrid .sk-campus-card');

    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var f = btn.getAttribute('data-filter');
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');

        var shown = 0;
        facCards.forEach(function (card) {
          var match = (f === 'all') || card.getAttribute('data-campus').split(' ').indexOf(f) !== -1;
          card.classList.toggle('is-hidden', !match);
          if (match) shown++;
        });
        var facGrid = document.getElementById('skFacGrid');
        if (facGrid) facGrid.setAttribute('data-aktif', f);
        var emptyMsg = document.getElementById('skFacEmpty');
        if (emptyMsg) emptyMsg.hidden = shown > 0;
        campusCards.forEach(function (card) {
          var match = (f === 'all') || card.getAttribute('data-campus').split(' ').indexOf(f) !== -1;
          card.classList.toggle('is-hidden', !match);
        });
      });
    });
  }

  // Toggle daftar prodi fakultas pada tampilan HP
  root.querySelectorAll('#skFacGrid .sk-fac-prodi').forEach(function (box) {
    var countEl = box.querySelector(':scope > b');
    var listEl = box.querySelector(':scope > ul');
    if (!countEl || !listEl || listEl.children.length < 2) return;

    box.classList.add('has-toggle');
    var head = document.createElement('div');
    head.className = 'sk-fac-prodi-head';
    box.insertBefore(head, countEl);
    head.appendChild(countEl);

    var toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'sk-fac-toggle';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.innerHTML = '<span>Lihat prodi</span><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.32 7.66 L8.52 10.86 C9.34 11.68 10.65 11.68 11.47 10.86 L14.68 7.66"/></svg>';
    head.appendChild(toggle);

    toggle.addEventListener('click', function () {
      var opened = box.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(opened));
      toggle.querySelector('span').textContent = opened ? 'Tutup prodi' : 'Lihat prodi';
    });
  });

  // SPMB Tabs
  var spmbWrap = document.getElementById('skSpmbTabs');
  if (spmbWrap) {
    var tabBtns = spmbWrap.querySelectorAll('.sk-tab-btn');
    var panels = root.querySelectorAll('.sk-tab-panel');
    tabBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var targetId = btn.getAttribute('data-tab');
        tabBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        panels.forEach(function (p) {
          p.classList.toggle('active', p.id === targetId);
        });
      });
    });
  }

  // SNBT S1 vs D4 toggle
  var btnS1 = document.getElementById('skBtnS1');
  var btnD4 = document.getElementById('skBtnD4');
  var chartS1 = document.getElementById('skChartS1');
  var chartD4 = document.getElementById('skChartD4');
  var chartTitle = document.getElementById('skChartTitle');
  if (btnS1 && btnD4 && chartS1 && chartD4) {
    btnS1.addEventListener('click', function () {
      btnS1.classList.add('active');
      btnD4.classList.remove('active');
      chartS1.style.display = 'block';
      chartD4.style.display = 'none';
      if (chartTitle) chartTitle.textContent = 'Top 8 Prodi S1 Terfavorit (Acuan SNBT 2025)';
    });
    btnD4.addEventListener('click', function () {
      btnD4.classList.add('active');
      btnS1.classList.remove('active');
      chartD4.style.display = 'block';
      chartS1.style.display = 'none';
      if (chartTitle) chartTitle.textContent = 'Top 6 Vokasi D4 Terfavorit (Acuan SNBT 2025)';
    });
  }

  // FAQ Accordion
  root.querySelectorAll('.sk-faq-q').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.sk-faq-item');
      var isOpen = item.classList.contains('open');
      item.classList.toggle('open', !isOpen);
      btn.setAttribute('aria-expanded', String(!isOpen));
    });
  });

  // Subnav active state on scroll
  var subLinks = Array.from(root.querySelectorAll('.sk-subnav a'));
  var sections = subLinks.map(function (a) {
    return document.querySelector(a.getAttribute('href'));
  }).filter(Boolean);

  function updateActiveNav() {
    var scrollPos = window.scrollY + 170;
    var currentId = sections.length ? sections[0].id : '';
    sections.forEach(function (sec) {
      if (sec.offsetTop <= scrollPos) currentId = sec.id;
    });
    subLinks.forEach(function (a) {
      a.classList.toggle('active', a.getAttribute('href') === '#' + currentId);
    });
  }
  window.addEventListener('scroll', updateActiveNav, { passive: true });
  updateActiveNav();
})();

</script>
