function go(url) {
    if (!url) {
        return;
    }

    window.location.href = url;
}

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

    const deck = document.body;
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
