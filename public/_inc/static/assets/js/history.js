// Keep only IDs in the browser. Reuse currently visible cards.
try {
    const viewed = document.querySelector('[data-viewed]')?.dataset.viewed;
    const ids = JSON.parse(localStorage.getItem('history.warri') || '[]');
    if (viewed) {
        localStorage.setItem('history.warri', JSON.stringify([viewed,...ids.filter(id => id !== viewed)].slice(0,10)));
    } else {
        const recent = document.querySelector('#recent');
        const grid = recent.querySelector('.cards');
        for (const id of ids) {
            const card = document.querySelector('[data-offer="'+CSS.escape(id)+'"]');
            if (card) grid.append(card.cloneNode(true));
        }
        recent.hidden = !grid.childElementCount;
        document.querySelector('#clear').onclick = () => {
            localStorage.removeItem('history.warri');
            recent.hidden = true;
        };
    }
} catch { /* Browsing still works if local storage is disabled. */ }
