const root = document.documentElement;
const menu = document.querySelector('#menu');
const nav = document.querySelector('#navigation');

if (menu && nav) {
    function closeMenu() {
        menu.setAttribute('aria-expanded','false');
        nav.classList.remove('open');
        nav.querySelectorAll('details').forEach(item => item.open = false);
    }
    menu.onclick = () => {
        if (nav.classList.contains('open')) return closeMenu();
        menu.setAttribute('aria-expanded','true');
        nav.classList.add('open');
    };
    document.addEventListener('click', event => {
        if (!event.target.closest('header')) closeMenu();
        nav.querySelectorAll('details').forEach(item => {
            if (!item.contains(event.target)) item.open = false;
        });
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeMenu();
    });
}

document.querySelector('#theme').onclick = event => {
    const {x,y,width,height} = event.currentTarget.getBoundingClientRect();
    const cx = x + width/2, cy = y + height/2;
    function change() {
        const dark = root.classList.toggle('dark');
        try { localStorage.theme = dark ? 'dark' : 'light'; } catch {}
    }
    if (!document.startViewTransition || matchMedia('(prefers-reduced-motion: reduce)').matches) return change();
    const radius = Math.hypot(Math.max(cx,innerWidth-cx), Math.max(cy,innerHeight-cy));
    document.startViewTransition(change).ready.then(() => {
        root.animate({clipPath:[0,radius].map(r => 'circle('+r+'px at '+cx+'px '+cy+'px)')},
            {pseudoElement:'::view-transition-new(root)', duration:480, easing:'ease-out'});
    });
};

const dialog = document.querySelector('#confirm');
document.addEventListener('submit', event => {
    const button = event.submitter;
    if (!button || event.target.method === 'dialog') return;
    if (button.dataset.confirm && !button.dataset.accepted) {
        event.preventDefault();
        dialog.querySelector('h2').textContent = button.dataset.confirm;
        dialog.querySelector('[value="ok"]').textContent = button.textContent.trim();
        dialog.returnValue = '';
        dialog.onclose = () => {
            if (dialog.returnValue === 'ok') {
                button.dataset.accepted = 'yes';
                event.target.requestSubmit(button);
                delete button.dataset.accepted;
            }
        };
        return dialog.showModal();
    }
    const form = event.target;
    if (form.querySelector('[aria-busy="true"]')) return event.preventDefault();
    if (event.defaultPrevented) return;
    button.setAttribute('aria-busy','true');
    if (button.dataset.busy) {
        const label = button.querySelector('span');
        button.dataset.original = label.textContent;
        label.textContent = button.dataset.busy;
    }
    // A cancelled navigation can leave the original page open.
    setTimeout(() => restoreButton(button), 15000);
});

function restoreButton(button) {
    button.removeAttribute('aria-busy');
    if (button.dataset.original) {
        button.querySelector('span').textContent = button.dataset.original;
        delete button.dataset.original;
    }
}

window.addEventListener('pageshow', () => {
    document.querySelectorAll('button[aria-busy]').forEach(restoreButton);
});

document.querySelectorAll('.reveal').forEach(button => {
    const input = button.parentElement.querySelector('input');
    button.hidden = false;
    button.onclick = () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        button.classList.toggle('revealed', show);
    };
});
