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
