// Arrive fade after login: the layout hides the page with html.arrive-hidden until it has loaded.
if (document.documentElement.classList.contains('arrive-hidden')) {
    window.addEventListener('load', () => {
        document.documentElement.classList.remove('arrive-hidden');
        document.body.classList.add('arrive');
    });
}

// Mobile menu: the hamburger opens the slide-in nav, the X closes it (from script.js).
const bar = document.getElementById('bar');
const close = document.getElementById('close');
const nav = document.getElementById('navbar');

bar?.addEventListener('click', () => nav.classList.add('active'));
close?.addEventListener('click', (event) => {
    event.preventDefault();
    nav.classList.remove('active');
});

// Product names wider than their box run in one direction while the card is hovered (CSS adds a second copy of the name).
function setupMarquee() {
    document.querySelectorAll('.marquee').forEach((box) => {
        box.classList.remove('is-overflowing');
        const text = box.querySelector('.marquee-text');
        if (text.scrollWidth <= box.clientWidth) return;

        const loop = text.scrollWidth + 32; // one name plus the 32px gap before the copy
        box.style.setProperty('--shift', `-${loop}px`);
        box.style.setProperty('--dur', `${loop / 40}s`);
        box.classList.add('is-overflowing');
    });
}
setupMarquee();
window.addEventListener('resize', setupMarquee);

// Wishlist heart on product cards: toggles the saved state. On the wishlist page the card leaves the list.
document.addEventListener('click', (event) => {
    const button = event.target.closest('.wish-btn');
    if (!button) return;

    fetch(button.dataset.wishUrl, {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: new URLSearchParams({ product_id: button.dataset.productId }),
    })
        .then((res) => {
            if (res.status === 401) {
                window.location.href = button.dataset.loginUrl;
                return null;
            }
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then((data) => {
            if (!data) return;

            button.setAttribute('aria-pressed', String(data.saved));
            button.classList.toggle('text-[#ef3636]', data.saved);
            button.classList.toggle('text-ink', !data.saved);
            button.querySelector('i').className = (data.saved ? 'fa-solid' : 'fa-regular') + ' fa-heart';

            const card = button.closest('[data-wish-item]');
            if (!data.saved && card) card.remove();
        })
        .catch(() => {});
});

// Cart button on product cards: open a size picker, then add one pair of that size.
function bumpCartBadge() {
    document.querySelectorAll('a[aria-label="Cart"]').forEach((link) => {
        let badge = link.querySelector('.cart-badge');
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'cart-badge';
            badge.textContent = '0';
            link.append(badge);
        }
        badge.textContent = Number(badge.textContent) + 1;
    });
}

document.addEventListener('click', (event) => {
    const cartBtn = event.target.closest('.card-cart');
    const pick = event.target.closest('.size-pick');

    document.querySelectorAll('.size-pop:not([hidden])').forEach((pop) => {
        if (!pop.contains(event.target) && !(cartBtn && cartBtn.parentElement === pop.parentElement)) pop.hidden = true;
    });

    if (cartBtn) {
        const pop = cartBtn.parentElement.querySelector('.size-pop');
        pop.querySelector('.size-msg').textContent = 'Pilih ukuran';
        pop.hidden = !pop.hidden;
        return;
    }
    if (!pick) return;

    const pop = pick.closest('.size-pop');
    const button = pop.parentElement.querySelector('.card-cart');
    const msg = pop.querySelector('.size-msg');

    fetch(button.dataset.addUrl, {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: new URLSearchParams({ product_id: button.dataset.productId, quantity: 1, size: pick.dataset.size }),
    })
        .then((res) => {
            if (res.status === 401) {
                window.location.href = button.dataset.loginUrl;
                return;
            }
            if (res.ok) {
                msg.textContent = 'Ditambahkan ke keranjang';
                bumpCartBadge();
                setTimeout(() => { pop.hidden = true; }, 1200);
                return;
            }
            return res.json().then((data) => { msg.textContent = data.message || 'Gagal menambahkan'; });
        })
        .catch(() => { msg.textContent = 'Gagal menambahkan'; });
});

// Header search suggestions: product matches under the search box while typing.
const searchForm = document.getElementById('search-form');

if (searchForm) {
    const input = document.getElementById('search-input');
    const list = document.getElementById('search-suggest');
    const wrap = searchForm.closest('li');
    let timer = null;
    let latest = 0; // ignores responses for a term the user has already changed
    let active = -1;

    const hide = () => {
        list.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        active = -1;
    };

    const links = () => list.querySelectorAll('a');

    const setActive = (index) => {
        links().forEach((link, i) => link.classList.toggle('is-active', i === index));
        active = index;
    };

    const render = (products, term) => {
        list.replaceChildren();

        if (products.length === 0) {
            const empty = document.createElement('li');
            empty.className = 'search-suggest-empty';
            empty.textContent = 'Tidak ada produk yang cocok.';
            list.append(empty);
        }

        products.forEach((product) => {
            const item = document.createElement('li');
            const link = document.createElement('a');
            const image = document.createElement('img');
            const text = document.createElement('span');
            const name = document.createElement('span');
            const price = document.createElement('span');

            link.href = product.url;
            link.className = 'search-suggest-item';
            link.setAttribute('role', 'option');
            image.src = product.image;
            image.alt = '';
            name.className = 'search-suggest-name';
            name.textContent = product.name;
            price.className = 'search-suggest-price';
            price.textContent = product.price;

            text.append(name, price);
            link.append(image, text);
            item.append(link);
            list.append(item);
        });

        const all = document.createElement('li');
        const allLink = document.createElement('a');
        allLink.href = searchForm.action + '?q=' + encodeURIComponent(term);
        allLink.className = 'search-suggest-all';
        allLink.textContent = 'Lihat semua hasil untuk “' + term + '”';
        all.append(allLink);
        list.append(all);

        list.hidden = false;
        input.setAttribute('aria-expanded', 'true');
        active = -1;
    };

    const fetchSuggestions = (term) => {
        const id = ++latest;

        fetch(searchForm.dataset.suggestUrl + '?q=' + encodeURIComponent(term), {
            headers: { Accept: 'application/json' },
        })
            .then((res) => res.json())
            .then((products) => {
                if (id === latest) render(products, term);
            })
            .catch(() => {
                if (id === latest) hide();
            });
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        const term = input.value.trim();

        if (term === '') {
            latest++;
            hide();
            return;
        }

        timer = setTimeout(() => fetchSuggestions(term), 200);
    });

    input.addEventListener('keydown', (event) => {
        if (list.hidden || links().length === 0) return;

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            setActive((active + 1) % links().length);
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            setActive((active - 1 + links().length) % links().length);
        } else if (event.key === 'Enter' && active >= 0) {
            event.preventDefault();
            window.location.href = links()[active].href;
        } else if (event.key === 'Escape') {
            hide();
        }
    });

    // Close when focus leaves the search box and its suggestions (clicking a suggestion keeps it open).
    wrap.addEventListener('focusout', (event) => {
        if (!wrap.contains(event.relatedTarget)) hide();
    });
}
