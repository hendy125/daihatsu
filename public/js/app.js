const toggle = document.querySelector('.nav-toggle');
toggle?.addEventListener('click', () => {
    const open = toggle.getAttribute('aria-expanded') !== 'true';
    toggle.setAttribute('aria-expanded', open);
    document.getElementById('menu').classList.toggle('open', open);
});

document.querySelectorAll('[data-photo]').forEach((button) =>
    button.addEventListener('click', () => { document.getElementById('main-photo').src = button.dataset.photo; }));

document.querySelectorAll('[data-copy]').forEach((button) =>
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copy);
            button.textContent = 'Nomor tersalin';
        } catch {
            button.textContent = button.dataset.copy;
        }
    }));

document.querySelectorAll('form[data-confirm]').forEach((form) =>
    form.addEventListener('submit', (e) => { if (!confirm(form.dataset.confirm)) e.preventDefault(); }));

document.querySelectorAll('[data-autosubmit]').forEach((el) =>
    el.addEventListener('change', () => el.form.submit()));

let newRow = 0;
document.getElementById('add-variant')?.addEventListener('click', () => {
    const html = document.getElementById('variant-row').innerHTML.replaceAll('__KEY__', 'n' + newRow++);
    document.getElementById('variants').insertAdjacentHTML('beforeend', html);
});

document.querySelectorAll('.slider').forEach((slider) => {
    const track = slider.querySelector('.slides');
    const slides = [...track.children];
    const dots = [...slider.querySelectorAll('.dots button')];
    if (slides.length < 2) return;
    const interval = Number(slider.dataset.interval) || 5000;
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let index = 0, timer = null, startX = null;

    const show = (i) => {
        index = (i + slides.length) % slides.length;
        track.style.transform = `translateX(-${index * 100}%)`;
        slides.forEach((s, n) => {
            s.setAttribute('aria-hidden', n === index ? 'false' : 'true');
            s.querySelector('a')?.setAttribute('tabindex', n === index ? '0' : '-1');
        });
        dots.forEach((d, n) => (n === index ? d.setAttribute('aria-current', 'true') : d.removeAttribute('aria-current')));
    };
    const stop = () => { clearInterval(timer); timer = null; };
    const play = () => { if (!reduce && !timer && !document.hidden) timer = setInterval(() => show(index + 1), interval); };

    slider.querySelector('.prev')?.addEventListener('click', () => { show(index - 1); stop(); play(); });
    slider.querySelector('.next')?.addEventListener('click', () => { show(index + 1); stop(); play(); });
    dots.forEach((d, n) => d.addEventListener('click', () => { show(n); stop(); play(); }));
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', play);
    slider.addEventListener('focusin', stop);
    slider.addEventListener('focusout', play);
    slider.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; stop(); }, { passive: true });
    slider.addEventListener('touchend', (e) => {
        if (startX !== null) {
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) show(index + (dx < 0 ? 1 : -1));
        }
        startX = null; play();
    });
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : play()));
    play();
});

// Menu samping admin (HP/tablet)
(() => {
    const root = document.getElementById('adm');
    if (!root) return;
    const buttons = document.querySelectorAll('[data-adm-toggle]');
    const set = (open) => {
        root.classList.toggle('adm-open', open);
        document.body.classList.toggle('adm-open', open);
        buttons.forEach((b) => b.hasAttribute('aria-expanded') && b.setAttribute('aria-expanded', open));
    };
    buttons.forEach((b) => b.addEventListener('click', () => set(!root.classList.contains('adm-open'))));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && set(false));
    document.querySelectorAll('.adm-nav a').forEach((a) => a.addEventListener('click', () => set(false)));
})();

/* Lightbox: klik foto [data-lightbox] untuk memperbesar; geser, tombol panah, atau tombol kiri/kanan untuk berpindah foto. */
(() => {
    const links = [...document.querySelectorAll('a[data-lightbox]')];
    if (!links.length) return;
    let box, img, cap, count, group = [], index = 0, lastFocus = null, startX = null;

    const build = () => {
        box = document.createElement('div');
        box.className = 'lb';
        box.setAttribute('role', 'dialog');
        box.setAttribute('aria-modal', 'true');
        box.setAttribute('aria-label', 'Foto diperbesar');
        box.hidden = true;
        box.innerHTML = '<button type="button" class="lb-close" aria-label="Tutup">&times;</button>'
            + '<button type="button" class="lb-nav lb-prev" aria-label="Foto sebelumnya">&#10094;</button>'
            + '<figure><img alt=""><figcaption><span class="lb-cap"></span> <small class="lb-count"></small></figcaption></figure>'
            + '<button type="button" class="lb-nav lb-next" aria-label="Foto berikutnya">&#10095;</button>';
        document.body.appendChild(box);
        img = box.querySelector('img');
        cap = box.querySelector('.lb-cap');
        count = box.querySelector('.lb-count');
        box.querySelector('.lb-close').addEventListener('click', close);
        box.querySelector('.lb-prev').addEventListener('click', () => show(index - 1));
        box.querySelector('.lb-next').addEventListener('click', () => show(index + 1));
        box.addEventListener('click', (e) => { if (e.target === box || e.target.tagName === 'FIGURE') close(); });
        box.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
        box.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            startX = null;
            if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
        });
    };

    const show = (i) => {
        index = (i + group.length) % group.length;
        const a = group[index];
        img.src = a.href;
        img.alt = a.dataset.caption || '';
        cap.textContent = a.dataset.caption || '';
        count.textContent = group.length > 1 ? `${index + 1} / ${group.length}` : '';
        box.classList.toggle('lb-single', group.length < 2);
        // Muat foto berikutnya agar geseran terasa cepat.
        if (group.length > 1) new Image().src = group[(index + 1) % group.length].href;
    };

    const open = (a) => {
        if (!box) build();
        group = links.filter((l) => l.dataset.lightbox === a.dataset.lightbox);
        lastFocus = document.activeElement;
        box.hidden = false;
        document.body.classList.add('lb-open');
        show(group.indexOf(a));
        box.querySelector('.lb-close').focus();
    };

    const close = () => {
        box.hidden = true;
        document.body.classList.remove('lb-open');
        img.removeAttribute('src');
        lastFocus?.focus();
    };

    links.forEach((a) => a.addEventListener('click', (e) => {
        if (e.metaKey || e.ctrlKey || e.shiftKey) return;
        e.preventDefault();
        open(a);
    }));

    document.addEventListener('keydown', (e) => {
        if (!box || box.hidden) return;
        if (e.key === 'Escape') close();
        else if (e.key === 'ArrowLeft') show(index - 1);
        else if (e.key === 'ArrowRight') show(index + 1);
    });
})();
