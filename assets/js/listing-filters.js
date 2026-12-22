const filterDialog = document.querySelector('#listing-filter-dialog');
const filterTrigger = document.querySelector('.listings-filter-trigger');
const filterCloseButton = document.querySelector('.filter-dialog-close');

if (
    filterDialog instanceof HTMLDialogElement
    && typeof filterDialog.showModal === 'function'
    && filterTrigger instanceof HTMLButtonElement
    && filterCloseButton instanceof HTMLButtonElement
) {
    document.body.classList.add('filter-dialog-ready');

    filterTrigger.addEventListener('click', () => {
        if (!filterDialog.open) {
            filterDialog.showModal();
        }
    });

    filterCloseButton.addEventListener('click', () => {
        filterDialog.close();
    });

    filterDialog.addEventListener('click', (event) => {
        if (event.target === filterDialog) {
            filterDialog.close();
        }
    });
}
