(() => {
    const storageKey = "juba-re-saved-homes-v1";
    const favoritesRoot = document.querySelector("[data-saved-homes-root]");

    function showStorageError(message) {
        const feedback = document.querySelector("[data-saved-homes-feedback]");
        if (feedback) {
            feedback.textContent = message;
        }

        document.querySelectorAll("[data-save-feedback]").forEach((element) => {
            element.textContent = message;
        });
    }

    function readSavedHomes() {
        let stored;
        try {
            stored = localStorage.getItem(storageKey);
        } catch (error) {
            showStorageError("Your browser blocked access to saved homes. Check your browser storage settings and try again.");
            return null;
        }

        if (stored === null) {
            return Object.create(null);
        }

        try {
            const parsed = JSON.parse(stored);
            if (!parsed || typeof parsed !== "object" || Array.isArray(parsed)) {
                throw new Error("Saved homes data must be an object.");
            }

            return Object.assign(Object.create(null), parsed);
        } catch (error) {
            showStorageError("Saved homes couldn’t be read because the browser data is invalid. The stored data has not been changed.");
            return null;
        }
    }

    function writeSavedHomes(savedHomes) {
        try {
            localStorage.setItem(storageKey, JSON.stringify(savedHomes));
            return true;
        } catch (error) {
            showStorageError("Your browser couldn’t save this property. Check available storage and try again.");
            return false;
        }
    }

    function setButtonState(button, saved) {
        button.setAttribute("aria-pressed", saved ? "true" : "false");
        button.classList.toggle("is-saved", saved);
        const label = button.querySelector("span");
        const propertyTitle = button.dataset.propertyTitle || "";
        if (label) {
            label.textContent = saved
                ? (button.dataset.saveLabelSaved || "Saved")
                : (button.dataset.saveLabel || "Save");
        }
        button.setAttribute(
            "aria-label",
            `${saved ? "Remove saved" : "Save"} ${propertyTitle}`
        );
    }

    function isValidReference(reference) {
        return typeof reference === "string"
            && reference.length <= 80
            && /^[a-z0-9]+(?:-[a-z0-9]+)*$/i.test(reference);
    }

    function isSafeImageUrl(value) {
        if (typeof value !== "string" || value.trim() === "" || value.startsWith("//")) {
            return false;
        }

        const scheme = value.match(/^([a-z][a-z0-9+.-]*):/i);
        return !scheme || ["http", "https"].includes(scheme[1].toLowerCase());
    }

    function safeDetailsUrl(property) {
        if (typeof property.href === "string" && /^property\/[a-z0-9]+(?:-[a-z0-9]+)*$/i.test(property.href)) {
            return property.href;
        }
        return "index.php?p=listings";
    }

    function appendText(parent, tagName, className, value) {
        const element = document.createElement(tagName);
        if (className) {
            element.className = className;
        }
        element.textContent = typeof value === "string" ? value : "";
        parent.append(element);
        return element;
    }

    function createSaveButton(property) {
        const button = document.createElement("button");
        button.type = "button";
        button.className = "pill-button save-button is-saved";
        button.dataset.saveButton = "";
        button.dataset.propertyTitle = property.title || "property";
        button.dataset.savedProperty = JSON.stringify(property);
        button.setAttribute("aria-pressed", "true");

        const icon = document.createElementNS("http://www.w3.org/2000/svg", "svg");
        icon.setAttribute("viewBox", "0 0 24 24");
        icon.setAttribute("aria-hidden", "true");
        icon.setAttribute("focusable", "false");
        const path = document.createElementNS("http://www.w3.org/2000/svg", "path");
        path.setAttribute("d", "M20.8 8.7c0 5.2-8.8 11-8.8 11S3.2 13.9 3.2 8.7a4.7 4.7 0 0 1 8.8-2.3 4.7 4.7 0 0 1 8.8 2.3Z");
        icon.append(path);
        button.append(icon);
        appendText(button, "span", "", "Saved");
        setButtonState(button, true);
        return button;
    }

    function createSavedCard(property) {
        const article = document.createElement("article");
        article.className = "property-card";

        const imageWrap = document.createElement("div");
        imageWrap.className = "property-image";
        if (isSafeImageUrl(property.image)) {
            const image = document.createElement("img");
            image.src = property.image;
            image.alt = property.imageAlt || "";
            image.loading = "lazy";
            imageWrap.append(image);
        } else {
            appendText(imageWrap, "span", "", "Property photo not supplied");
        }
        if (property.badge) {
            appendText(imageWrap, "span", "property-tag", property.badge);
        }
        article.append(imageWrap);

        const head = document.createElement("div");
        head.className = "property-card-head";
        appendText(head, "h3", "", property.title);
        appendText(head, "p", "listing-price", property.price);
        article.append(head);

        const location = [property.location, property.subtitle].filter(Boolean).join(" · ");
        if (location) {
            appendText(article, "p", "listing-location", location);
        }

        if (Array.isArray(property.facts) && property.facts.length) {
            const facts = document.createElement("p");
            facts.className = "listing-details";
            property.facts.filter((fact) => typeof fact === "string").forEach((fact) => {
                appendText(facts, "span", "", fact);
            });
            article.append(facts);
        }

        if (Array.isArray(property.features) && property.features.length) {
            appendText(article, "p", "listing-feature-line", property.features.join(" · "));
        }

        const referenceText = [property.referenceLabel, property.postedLabel].filter(Boolean).join(" · ");
        if (referenceText) {
            appendText(article, "p", "listing-reference", referenceText);
        }

        const actions = document.createElement("div");
        actions.className = "card-actions property-card-actions";
        const details = document.createElement("a");
        details.className = "pill-link property-card-cta";
        details.href = safeDetailsUrl(property);
        details.textContent = "View details";
        actions.append(details, createSaveButton(property));
        appendText(actions, "span", "save-help", "");
        article.append(actions);
        return article;
    }

    function renderFavorites(savedHomes) {
        if (!favoritesRoot) {
            return;
        }

        const grid = favoritesRoot.querySelector("[data-saved-homes-grid]");
        const emptyState = favoritesRoot.querySelector("[data-saved-homes-empty]");
        if (!grid || !emptyState) {
            return;
        }

        grid.replaceChildren();
        Object.keys(savedHomes).forEach((reference) => {
            const property = savedHomes[reference];
            if (isValidReference(reference) && property && property.reference === reference) {
                grid.append(createSavedCard(property));
            }
        });

        const hasSavedHomes = grid.childElementCount > 0;
        grid.hidden = !hasSavedHomes;
        emptyState.hidden = hasSavedHomes;
    }

    const savedHomes = readSavedHomes();
    if (savedHomes !== null) {
        document.querySelectorAll("[data-save-button]").forEach((button) => {
            let property = null;
            try {
                property = JSON.parse(button.dataset.savedProperty || "");
            } catch (error) {
                button.disabled = true;
                showStorageError("A property’s save details couldn’t be read. Reload the page and try again.");
            }

            if (property && isValidReference(property.reference)) {
                button.dataset.propertyTitle = property.title || "property";
                setButtonState(button, Boolean(savedHomes[property.reference]));
            } else {
                button.disabled = true;
                showStorageError("A property has an invalid listing reference and can’t be saved.");
            }
        });
        renderFavorites(savedHomes);
    }

    document.addEventListener("click", (event) => {
        const button = event.target.closest("[data-save-button]");
        if (!button || button.disabled) {
            return;
        }

        const currentSavedHomes = readSavedHomes();
        if (currentSavedHomes === null) {
            return;
        }

        let property;
        try {
            property = JSON.parse(button.dataset.savedProperty || "");
        } catch (error) {
            showStorageError("This property’s save details couldn’t be read. Reload the page and try again.");
            return;
        }

        if (!property || !isValidReference(property.reference)) {
            showStorageError("This property can’t be saved because its listing reference is missing or invalid.");
            return;
        }

        const wasSaved = Boolean(currentSavedHomes[property.reference]);
        if (wasSaved) {
            delete currentSavedHomes[property.reference];
        } else {
            currentSavedHomes[property.reference] = property;
        }

        if (!writeSavedHomes(currentSavedHomes)) {
            return;
        }

        document.querySelectorAll("[data-save-button]").forEach((saveButton) => {
            let saveProperty;
            try {
                saveProperty = JSON.parse(saveButton.dataset.savedProperty || "");
            } catch (error) {
                return;
            }
            if (saveProperty.reference === property.reference) {
                saveButton.dataset.propertyTitle = saveProperty.title || "property";
                setButtonState(saveButton, !wasSaved);
                const feedback = saveButton.parentElement.querySelector("[data-save-feedback]");
                if (feedback) {
                    feedback.textContent = wasSaved
                        ? "Removed from saved homes."
                        : "Saved on this browser.";
                }
            }
        });
        renderFavorites(currentSavedHomes);
    });

    window.addEventListener("storage", (event) => {
        if (event.key !== storageKey) {
            return;
        }
        const updatedSavedHomes = readSavedHomes();
        if (updatedSavedHomes === null) {
            return;
        }

        document.querySelectorAll("[data-save-button]").forEach((button) => {
            try {
                const property = JSON.parse(button.dataset.savedProperty || "");
                if (isValidReference(property.reference)) {
                    button.dataset.propertyTitle = property.title || "property";
                    setButtonState(button, Boolean(updatedSavedHomes[property.reference]));
                }
            } catch (error) {
                button.disabled = true;
            }
        });
        renderFavorites(updatedSavedHomes);
    });
})();
