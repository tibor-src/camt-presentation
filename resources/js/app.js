const deck = document.body;
const STORAGE_KEY = deck.dataset.syncStorage ?? 'camt-presentation:slide';
const THEME_KEY = 'camt-presentation:theme';
const CHANNEL_NAME = deck.dataset.syncChannel ?? 'camt-presentation:sync';
const SYNC_URL = deck.dataset.syncUrl ?? '/sync';
const POLL_MS = Number(deck.dataset.syncPoll ?? 400);
const MODE = deck.classList.contains('is-presenter') ? 'presenter' : 'audience';
const CURRENT = Number(deck.dataset.slide);

const channel = typeof BroadcastChannel === 'undefined'
    ? null
    : new BroadcastChannel(CHANNEL_NAME);

let hopping = false;
const overview = document.getElementById('overview');

function pathFor(n) {
    return MODE === 'presenter' ? `/presenter/${n}` : `/slides/${n}`;
}

function slideFromUrl(url) {
    const match = String(url).match(/\/(?:slides|presenter)\/(\d+)/);

    return match ? Number(match[1]) : null;
}

function follow(n) {
    if (hopping || !Number.isInteger(n) || n < 1 || n === CURRENT) {
        return;
    }

    hopping = true;
    window.location.href = pathFor(n);
}

function broadcast(n) {
    if (!Number.isInteger(n) || n < 1) {
        return;
    }

    localStorage.setItem(STORAGE_KEY, String(n));
    channel?.postMessage({ n });
}

function publish(n) {
    if (!Number.isInteger(n) || n < 1) {
        return;
    }

    broadcast(n);
    fetch(SYNC_URL, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ n }),
        keepalive: true,
    }).catch(() => {});
}

async function pull() {
    try {
        const response = await fetch(SYNC_URL, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        const data = await response.json();
        const n = Number(data?.n);

        if (Number.isInteger(n) && n >= 1) {
            follow(n);
        }
    } catch {
        // Stay on this slide if the cursor endpoint is unreachable.
    }
}

function overviewIsOpen() {
    return document.body.classList.contains('is-overview');
}

function setOverview(open) {
    document.body.classList.toggle('is-overview', open);

    if (!(overview instanceof HTMLElement)) {
        return;
    }

    overview.hidden = !open;

    if (open) {
        const current = overview.querySelector('[aria-current="page"]');

        if (current instanceof HTMLElement) {
            current.focus();
        }
    }
}

function toggleOverview() {
    setOverview(!overviewIsOpen());
}

function go(url) {
    if (!url) {
        return;
    }

    const n = slideFromUrl(url);

    if (n) {
        publish(n);
    }

    window.location.href = url;
}

if (MODE === 'audience') {
    pull();
    window.setInterval(pull, Number.isInteger(POLL_MS) && POLL_MS > 0 ? POLL_MS : 400);
} else {
    publish(CURRENT);
}

window.addEventListener('storage', (event) => {
    if (MODE !== 'audience') {
        return;
    }

    if (event.key === STORAGE_KEY) {
        follow(Number(event.newValue));
    }
});

channel?.addEventListener('message', (event) => {
    if (MODE !== 'audience') {
        return;
    }

    follow(Number(event.data?.n));
});

function systemTheme() {
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function readTheme() {
    try {
        const stored = localStorage.getItem(THEME_KEY);

        if (stored === 'light' || stored === 'dark') {
            return stored;
        }
    } catch {
        // Private mode can block localStorage. Fall through to the system theme.
    }

    return systemTheme();
}

function applyTheme(theme) {
    const next = theme === 'light' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;

    const button = document.querySelector('[data-theme-toggle]');

    if (button instanceof HTMLButtonElement) {
        button.setAttribute('aria-pressed', next === 'dark' ? 'true' : 'false');
        button.setAttribute('aria-label', next === 'dark' ? 'Color mode, dark' : 'Color mode, light');
    }
}

function storeTheme(theme) {
    try {
        localStorage.setItem(THEME_KEY, theme);
    } catch {
        // The choice still applies for this page when storage is unavailable.
    }
}

applyTheme(readTheme());

window.addEventListener('storage', (event) => {
    if (event.key !== THEME_KEY) {
        return;
    }

    applyTheme(event.newValue === 'light' || event.newValue === 'dark' ? event.newValue : systemTheme());
});

document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;

    if (target?.closest('[data-theme-toggle]')) {
        event.preventDefault();
        const next = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
        storeTheme(next);
        applyTheme(next);

        return;
    }

    if (target?.closest('[data-overview-toggle]')) {
        event.preventDefault();
        toggleOverview();

        return;
    }

    if (target?.closest('[data-overview-close]') || target === overview) {
        event.preventDefault();
        setOverview(false);

        return;
    }

    const link = target?.closest('a[href]');

    if (!(link instanceof HTMLAnchorElement)) {
        return;
    }

    const n = slideFromUrl(link.href);

    if (!n) {
        return;
    }

    if (link.hasAttribute('data-overview-slide') && n === CURRENT) {
        event.preventDefault();
        setOverview(false);

        return;
    }

    if (link.textContent.trim() === 'End') console.log('[end-click]', new Date().toISOString(), {current: CURRENT, target: n, view: MODE});
    publish(n);
});

document.addEventListener('keydown', (event) => {
    const target = event.target;

    if (target instanceof HTMLElement) {
        const tag = target.tagName;

        if (tag === 'INPUT' || tag === 'TEXTAREA' || target.isContentEditable) {
            return;
        }
    }

    const first = deck.getAttribute('data-first') ?? '';
    const last = deck.getAttribute('data-last') ?? '';
    const isHome = event.key === 'Home' || event.code === 'Home' || event.keyCode === 36 || event.which === 36 || (event.key === '1' && event.code === 'Digit1' && !event.metaKey);
    const isEnd = event.key === 'End' || event.code === 'End' || event.keyCode === 35 || event.which === 35;

    if ((isHome || isEnd) && !event.altKey) {
        event.preventDefault();
        event.stopImmediatePropagation();
        go(isHome ? first : last);

        return;
    }

    if (event.metaKey || event.ctrlKey || event.altKey) {
        return;
    }

    if (event.key === 'Escape' || event.key === 'o' || event.key === 'O') {
        event.preventDefault();
        toggleOverview();

        return;
    }

    if (overviewIsOpen()) {
        return;
    }

    const prev = deck.dataset.prev ?? '';
    const next = deck.dataset.next ?? '';

    switch (event.key) {
        case 'ArrowRight':
        case 'ArrowDown':
        case ' ':
        case 'PageDown':
            event.preventDefault();
            go(next);
            break;
        case 'ArrowLeft':
        case 'ArrowUp':
        case 'PageUp':
        case 'Backspace':
            event.preventDefault();
            go(prev);
            break;
        case 'f':
        case 'F': {
            event.preventDefault();
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                document.documentElement.requestFullscreen?.();
            }
            break;
        }
        default:
            break;
    }
}, true);
