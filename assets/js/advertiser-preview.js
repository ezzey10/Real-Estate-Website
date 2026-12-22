const form = document.querySelector("#listing-form");
const previewButton = document.querySelector("#preview-listing");

if (form instanceof HTMLFormElement && previewButton instanceof HTMLButtonElement) {
    const filesField = form.elements.namedItem("files");
    const fileNote = document.querySelector("#file-note");
    const formMessage = document.querySelector("#form-message");

    function getFieldValue(name) {
        const field = form.elements.namedItem(name);
        const isTextField = field instanceof HTMLInputElement
            || field instanceof HTMLSelectElement
            || field instanceof HTMLTextAreaElement;

        if (!isTextField) {
            return "";
        }

        return field.value.trim();
    }

    function setText(selector, value) {
        const element = document.querySelector(selector);
        if (element) {
            element.textContent = value;
        }
    }

    function getSelectedFileCount() {
        const hasFileInput = filesField instanceof HTMLInputElement;
        if (!hasFileInput || filesField.files === null) {
            return 0;
        }

        return filesField.files.length;
    }

    function formatNaira(amount) {
        const number = Number(amount);

        if (!Number.isFinite(number) || number < 0) {
            return "Price to be confirmed";
        }

        const formattedNumber = new Intl.NumberFormat("en-NG", {
            maximumFractionDigits: 0,
        }).format(number);

        return `₦${formattedNumber}`;
    }

    function updateFileNote() {
        const fileCount = getSelectedFileCount();
        if (!fileNote) {
            return;
        }

        if (fileCount === 0) {
            fileNote.textContent =
                "Files stay in this browser preview. They are not uploaded or stored.";
            return;
        }

        const fileLabel = fileCount === 1 ? "file" : "files";
        fileNote.textContent =
            `${fileCount} ${fileLabel} selected for this browser preview. They have not been uploaded or stored.`;
    }

    function getPropertyDetails() {
        const details = [];
        const bedrooms = getFieldValue("bedrooms");
        const bathrooms = getFieldValue("bathrooms");
        const floorArea = getFieldValue("floor_area_sqm");
        const propertyType = getFieldValue("type");

        if (bedrooms) {
            details.push(`${bedrooms} bedrooms`);
        }

        if (bathrooms) {
            details.push(`${bathrooms} bathrooms`);
        }

        if (floorArea) {
            details.push(`${floorArea} m²`);
        }

        if (propertyType) {
            details.push(propertyType);
        }

        return details;
    }

    function showListingPreview() {
        const isFormValid = form.reportValidity();
        if (!isFormValid) {
            if (formMessage) {
                formMessage.textContent =
                    "Complete the required fields to preview this listing.";
            }
            return;
        }

        const purpose = getFieldValue("purpose");
        const period = getFieldValue("period");
        const neighbourhood = getFieldValue("neighbourhood");
        const city = getFieldValue("city");
        const state = getFieldValue("state");
        const locationParts = [neighbourhood, city, state].filter(Boolean);
        const location = locationParts.join(", ");

        const amount = formatNaira(getFieldValue("amount_naira"));
        let price = amount;
        if (purpose === "rent") {
            price = `${amount} / ${period}`;
        }

        const fileCount = getSelectedFileCount();
        let filesMessage = "No files selected.";
        if (fileCount > 0) {
            const fileLabel = fileCount === 1 ? "file" : "files";
            filesMessage =
                `${fileCount} local ${fileLabel} selected. Not uploaded.`;
        }

        setText("#preview-purpose", purpose === "sale" ? "For sale" : "For rent");
        setText("#preview-title", getFieldValue("title"));
        setText("#preview-location", location);
        setText("#preview-price", price);
        setText("#preview-details", getPropertyDetails().join(" · "));
        setText("#preview-description", getFieldValue("description"));
        setText("#preview-files", filesMessage);

        const preview = document.querySelector("#listing-preview");
        const emptyMessage = document.querySelector("#preview-empty");

        if (preview) {
            preview.hidden = false;
        }
        if (emptyMessage) {
            emptyMessage.hidden = true;
        }
        if (formMessage) {
            formMessage.textContent =
                "Preview updated in this browser. The listing has not been submitted or saved.";
        }

        if (!preview) {
            return;
        }

        const prefersReducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;
        const scrollBehavior = prefersReducedMotion ? "auto" : "smooth";

        preview.scrollIntoView({
            behavior: scrollBehavior,
            block: "nearest",
        });
    }

    form.addEventListener("submit", (event) => {
        event.preventDefault();
        previewButton.click();
    });

    if (filesField instanceof HTMLInputElement && fileNote) {
        filesField.addEventListener("change", updateFileNote);
    }

    previewButton.addEventListener("click", showListingPreview);
}
