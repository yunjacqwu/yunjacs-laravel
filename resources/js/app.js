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
