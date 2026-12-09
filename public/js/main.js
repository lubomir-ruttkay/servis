//light/dark modes
(function () {
    const storageKey = 'unifin_bs_theme';
    const root = document.documentElement;

    function applyTheme(theme) {
        if (theme === 'dark') {
            root.setAttribute('data-bs-theme', 'dark');
        } else {
            root.removeAttribute('data-bs-theme');
            theme = 'light';
        }
        try {
            localStorage.setItem(storageKey, theme);
        } catch (e) {}
        updateThemeLabels(theme);
    }

    function updateThemeLabels(theme) {
        const labelEl = document.getElementById('themeModeLabel');
        if (!labelEl) return;
        labelEl.textContent = theme === 'dark'
            ? labelEl.dataset.lightLabel
            : labelEl.dataset.darkLabel;
    }

    let savedTheme = 'light';
    try {
        savedTheme = localStorage.getItem(storageKey) || 'light';
    } catch (e) {}

    if (savedTheme === 'dark') {
        root.setAttribute('data-bs-theme', 'dark');
    } else {
        root.removeAttribute('data-bs-theme');
    }

    window.toggleColorTheme = function (e) {
        if (e) e.preventDefault();
        const isDark = root.getAttribute('data-bs-theme') === 'dark';
        applyTheme(isDark ? 'light' : 'dark');
    };

    document.addEventListener('DOMContentLoaded', function () {
        updateThemeLabels(root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light');
    });
})();

//modal
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('myModal');
    const modalContentEl = document.getElementById('myModalContent');
    if (!modalEl || !modalContentEl) return;

    const bsModal = new window.bootstrap.Modal(modalEl);

    document.body.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-bs-toggle="modal"][data-bs-target="#myModal"]');
        if (!trigger) return;

        const url = trigger.getAttribute('href');
        if (!url || url === '#') return;

        e.preventDefault();
        modalContentEl.innerHTML = '<div class="modal-body text-center p-4"><div class="spinner-border text-primary" role="status"></div></div>';
        bsModal.show();

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => { modalContentEl.innerHTML = html; })
            .catch(() => { modalContentEl.innerHTML = '<div class="modal-body text-danger">Nepodarilo sa načítať obsah.</div>'; });
    });
});

//toast pre notifikaciu zmeny cez ajax
function showToast(message, type) {
    type = type || 'success'; // 'success' | 'danger' | 'warning' | 'info'
    const container = document.getElementById('toastContainer');
    if (!container) {
        alert(message);
        return;
    }

    const bgMap = {
        success: 'text-bg-success',
        danger: 'text-bg-danger',
        warning: 'text-bg-warning',
        info: 'text-bg-info'
    };

    const toastEl = document.createElement('div');
    toastEl.className = 'toast align-items-center border-0 ' + (bgMap[type] || 'text-bg-secondary');
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');

    toastEl.innerHTML =
        '<div class="d-flex">' +
            '<div class="toast-body">' + message + '</div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>' +
        '</div>';

    container.appendChild(toastEl);

    if (window.bootstrap && window.bootstrap.Toast) {
        const toast = new window.bootstrap.Toast(toastEl, { delay: 3000 });
        toastEl.addEventListener('hidden.bs.toast', function () {
            toastEl.remove();
        });
        toast.show();
    } else {
        setTimeout(function () { toastEl.remove(); }, 3000);
    }
}

//ajax pre zmenu skupiny
document.addEventListener('DOMContentLoaded', function () {
    document.body.addEventListener('click', function (e) {
        const optionEl = e.target.closest('.js-group-option');
        if (!optionEl) return;

        e.preventDefault();

        const container = optionEl.closest('.js-service-group');
        const btn = container ? container.querySelector('.js-group-btn') : null;
        const url = optionEl.getAttribute('href');
        if (!container || !btn || !url) return;

        const originalText = btn.textContent.trim();
        btn.disabled = true;

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (response) {
            return response.json().then(function (data) {
                return { ok: response.ok && data.ok, data: data };
            });
        })
        .then(function (res) {
            if (!res.ok) {
                throw new Error(res.data && res.data.message ? res.data.message : 'Chyba pri zmene skupiny.');
            }

            btn.textContent = res.data.group_name;
            btn.classList.remove('btn-warning', 'btn-outline-secondary');
            btn.classList.add(res.data.has_group ? 'btn-warning' : 'btn-outline-secondary');

            container.querySelectorAll('.js-group-option').forEach(function (item) {
                item.classList.toggle('active', item.dataset.groupName === res.data.group_name);
            });

            if (window.bootstrap && window.bootstrap.Dropdown) {
                const dd = window.bootstrap.Dropdown.getInstance(btn);
                if (dd) dd.hide();
            }
            
            const menuEl = container.querySelector('.dropdown-menu');
            if (menuEl) {
                menuEl.classList.remove('show');
                menuEl.removeAttribute('data-popper-placement');
            }
            btn.classList.remove('show');
            btn.setAttribute('aria-expanded', 'false');            

            showToast(res.data.message || 'Skupina bola zmenena.', 'success');
        })
        .catch(function (err) {
            btn.textContent = originalText;
            showToast(err.message || 'Nepodarilo sa zmenit skupinu.', 'danger');
        })
        .finally(function () {
            btn.disabled = false;
        });
    });
});