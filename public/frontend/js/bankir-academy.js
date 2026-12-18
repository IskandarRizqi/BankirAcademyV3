(function () {
    const header = document.getElementById('siteHeader');
    const menuToggle = document.getElementById('menuToggle');
    const mobilePanel = document.getElementById('mobilePanel');

    if (header) {
        const updateHeader = () => header.classList.toggle('scrolled', window.scrollY > 20);
        window.addEventListener('scroll', updateHeader, { passive: true });
        updateHeader();
    }

    const closeMobileMenu = () => {
        if (!mobilePanel || !menuToggle) return;

        mobilePanel.classList.remove('open');
        document.body.classList.remove('menu-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.textContent = '☰';
    };

    if (menuToggle && mobilePanel) {
        menuToggle.addEventListener('click', () => {
            const open = mobilePanel.classList.toggle('open');
            document.body.classList.toggle('menu-open', open);
            menuToggle.setAttribute('aria-expanded', String(open));
            menuToggle.textContent = open ? '✕' : '☰';
        });

        mobilePanel.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    document.querySelectorAll('.mobile-main[type="button"]').forEach((button) => {
        button.addEventListener('click', () => {
            const sub = button.nextElementSibling;
            const open = sub.classList.toggle('open');
            button.setAttribute('aria-expanded', String(open));
            button.querySelector('span:last-child').textContent = open ? '−' : '＋';
        });
    });

    document.querySelectorAll('.faq-q').forEach((button) => {
        button.addEventListener('click', () => {
            const item = button.closest('.faq-item');
            const wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item').forEach((faq) => faq.classList.remove('open'));
            if (!wasOpen) item.classList.add('open');
        });
    });

}());
