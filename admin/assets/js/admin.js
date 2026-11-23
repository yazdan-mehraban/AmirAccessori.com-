(function () {
  const sidebar = document.getElementById('adminSidebar');
  const toggle = document.getElementById('sidebarToggle');
  const backdrop = document.getElementById('sidebarBackdrop');

  function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove('is-open');
    if (backdrop) backdrop.classList.remove('is-visible');
  }

  function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.add('is-open');
    if (backdrop) backdrop.classList.add('is-visible');
  }

  if (toggle) {
    toggle.addEventListener('click', function () {
      if (sidebar && sidebar.classList.contains('is-open')) closeSidebar();
      else openSidebar();
    });
  }
  if (backdrop) backdrop.addEventListener('click', closeSidebar);

  // Confirm destructive links/buttons
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      const msg = el.getAttribute('data-confirm') || 'آیا مطمئن هستید؟';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // Unsaved form guard
  document.querySelectorAll('form[data-unsaved-guard]').forEach(function (form) {
    let dirty = false;
    form.addEventListener('input', function () { dirty = true; });
    form.addEventListener('change', function () { dirty = true; });
    form.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (e) {
      if (!dirty) return;
      e.preventDefault();
      e.returnValue = '';
    });
  });

  // Generic drag-drop upload zones
  document.querySelectorAll('[data-upload-zone]').forEach(function (zone) {
    const input = zone.querySelector('input[type="file"]');
    const progress = zone.querySelector('.upload-progress');
    const bar = progress ? progress.querySelector('i') : null;
    const targetField = zone.getAttribute('data-target-field');
    const preview = zone.getAttribute('data-preview')
      ? document.querySelector(zone.getAttribute('data-preview'))
      : null;
    const filenameEl = zone.getAttribute('data-filename')
      ? document.querySelector(zone.getAttribute('data-filename'))
      : null;
    const csrf = document.querySelector('meta[name="csrf-token"]')
      || document.querySelector('input[name="csrf_token"]');

    function setProgress(pct) {
      if (!progress || !bar) return;
      progress.style.display = 'block';
      bar.style.width = pct + '%';
      if (pct >= 100) {
        setTimeout(function () { progress.style.display = 'none'; bar.style.width = '0%'; }, 600);
      }
    }

    function uploadFile(file) {
      if (!file) return;
      const allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
      if (allowed.indexOf(file.type) === -1) {
        alert('لطفاً تصویر JPG، PNG، WEBP یا GIF آپلود کنید.');
        return;
      }
      if (file.size > 5 * 1024 * 1024) {
        alert('حجم تصویر نباید بیشتر از ۵ مگابایت باشد.');
        return;
      }

      const fd = new FormData();
      fd.append('file', file);
      if (csrf) fd.append('csrf_token', csrf.value || csrf.getAttribute('content'));

      const xhr = new XMLHttpRequest();
      xhr.open('POST', 'ajax-upload.php');
      xhr.upload.addEventListener('progress', function (e) {
        if (e.lengthComputable) setProgress(Math.round((e.loaded / e.total) * 100));
      });
      xhr.onload = function () {
        setProgress(100);
        try {
          const data = JSON.parse(xhr.responseText);
          if (!data.ok) {
            alert(data.error || 'آپلود ناموفق بود.');
            return;
          }
          if (targetField) {
            const field = document.querySelector('[name="' + targetField + '"]');
            if (field) field.value = data.filename;
          }
          if (preview) {
            preview.style.backgroundImage = 'url(' + data.url + ')';
            preview.classList.remove('empty');
            preview.textContent = '';
          }
          if (filenameEl) filenameEl.textContent = data.filename;
        } catch (err) {
          alert('پاسخ آپلود نامعتبر بود.');
        }
      };
      xhr.onerror = function () { alert('آپلود ناموفق بود. دوباره تلاش کنید.'); };
      xhr.send(fd);
    }

    zone.addEventListener('click', function () { if (input) input.click(); });
    zone.addEventListener('dragover', function (e) {
      e.preventDefault();
      zone.classList.add('is-dragover');
    });
    zone.addEventListener('dragleave', function () { zone.classList.remove('is-dragover'); });
    zone.addEventListener('drop', function (e) {
      e.preventDefault();
      zone.classList.remove('is-dragover');
      if (e.dataTransfer.files && e.dataTransfer.files[0]) uploadFile(e.dataTransfer.files[0]);
    });
    if (input) {
      input.addEventListener('change', function () {
        if (input.files && input.files[0]) uploadFile(input.files[0]);
      });
    }
  });

  document.querySelectorAll('[data-clear-image]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const fieldName = btn.getAttribute('data-clear-image');
      const field = document.querySelector('[name="' + fieldName + '"]');
      const previewSel = btn.getAttribute('data-preview');
      const filenameSel = btn.getAttribute('data-filename');
      if (field) field.value = '';
      if (previewSel) {
        const preview = document.querySelector(previewSel);
        if (preview) {
          preview.style.backgroundImage = '';
          preview.classList.add('empty');
          preview.textContent = 'بدون تصویر';
        }
      }
      if (filenameSel) {
        const el = document.querySelector(filenameSel);
        if (el) el.textContent = '';
      }
    });
  });
})();
