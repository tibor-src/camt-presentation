const deck = document.body;
const STORAGE_KEY = deck.dataset.syncStorage ?? 'camt-presentation:slide';
const CHANNEL_NAME = deck.dataset.syncChannel ?? 'camt-presentation:sync';
const SYNC_URL = deck.dataset.syncUrl ?? '/sync';
const POLL_MS = Number(deck.dataset.syncPoll ?? 400);
const MODE = deck.classList.contains('is-presenter') ? 'presenter' : 'audience';
const CURRENT = Number(deck.dataset.slide);

const channel = typeof BroadcastChannel === 'undefined'
    ? null
    : new BroadcastChannel(CHANNEL_NAME);

let hopping = false;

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
} else {
    publish(CURRENT);
}

window.addEventListener('storage', (event) => {
    if (event.key === STORAGE_KEY) {
        follow(Number(event.newValue));
    }
});

channel?.addEventListener('message', (event) => {
    follow(Number(event.data?.n));
});

window.setInterval(pull, Number.isInteger(POLL_MS) && POLL_MS > 0 ? POLL_MS : 400);

document.addEventListener('click', (event) => {
    const link = event.target instanceof Element ? event.target.closest('a[href]') : null;

    if (!(link instanceof HTMLAnchorElement)) {
        return;
    }

    const n = slideFromUrl(link.href);

    if (n) {
        publish(n);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.metaKey || event.ctrlKey || event.altKey) {
        return;
    }

    const target = event.target;

    if (target instanceof HTMLElement) {
        const tag = target.tagName;

        if (tag === 'INPUT' || tag === 'TEXTAREA' || target.isContentEditable) {
            return;
        }
    }

    const prev = deck.dataset.prev ?? '';
    const next = deck.dataset.next ?? '';
    const first = deck.dataset.first ?? '';
    const last = deck.dataset.last ?? '';
    const toggle = deck.dataset.toggle ?? '';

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
        case 'Home':
            event.preventDefault();
            go(first);
            break;
        case 'End':
            event.preventDefault();
            go(last);
            break;
        case 'p':
        case 'P':
            event.preventDefault();
            go(toggle);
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
});
