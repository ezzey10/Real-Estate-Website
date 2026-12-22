<section class="wrap page-section">
    <header class="page-heading">
        <p class="eyebrow">Advertiser tools</p>
        <h1>Prepare a property listing</h1>
        <p>Organize the details buyers and renters need before submitting through the connected advertiser service.</p>
    </header>

    <div class="advertiser-layout">
        <form class="form-stack" id="listing-form" method="post" novalidate>
            <section class="form-section" aria-labelledby="listing-basics">
                <h2 id="listing-basics">Listing basics</h2>
                <div class="form-field">
                    <label for="listing-title">Listing title</label>
                    <input id="listing-title" name="title" required maxlength="120" placeholder="For example, 3 bedroom home in Effurun">
                </div>
                <div class="form-field">
                    <label for="listing-purpose">Advertise as</label>
                    <select id="listing-purpose" name="purpose" required>
                        <option value="">Choose one</option>
                        <option value="rent">For rent</option>
                        <option value="sale">For sale</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="listing-type">Property type</label>
                    <input id="listing-type" name="type" required maxlength="60" placeholder="House, apartment, land…">
                </div>
                <div class="form-field">
                    <label for="listing-description">Description</label>
                    <textarea id="listing-description" name="description" required maxlength="4000" placeholder="Describe the property accurately, including details people should know before arranging a visit."></textarea>
                </div>
            </section>

            <section class="form-section" aria-labelledby="listing-location">
                <h2 id="listing-location">Location</h2>
                <div class="form-field">
                    <label for="listing-neighbourhood">Neighbourhood</label>
                    <input id="listing-neighbourhood" name="neighbourhood" maxlength="100">
                </div>
                <div class="form-field">
                    <label for="listing-city">City or town</label>
                    <input id="listing-city" name="city" required maxlength="100">
                </div>
                <div class="form-field">
                    <label for="listing-state">State</label>
                    <input id="listing-state" name="state" required maxlength="100">
                </div>
            </section>

            <section class="form-section" aria-labelledby="listing-price">
                <h2 id="listing-price">Price and property details</h2>
                <div class="form-field">
                    <label for="listing-amount">Asking price (₦)</label>
                    <input id="listing-amount" name="amount_naira" type="number" min="0" step="1" inputmode="numeric" required>
                </div>
                <div class="form-field" id="rent-period-field">
                    <label for="listing-period">Rent period</label>
                    <select id="listing-period" name="period">
                        <option value="year">Per year</option>
                        <option value="month">Per month</option>
                        <option value="week">Per week</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="listing-bedrooms">Bedrooms</label>
                    <input id="listing-bedrooms" name="bedrooms" type="number" min="0" step="1" inputmode="numeric">
                </div>
                <div class="form-field">
                    <label for="listing-bathrooms">Bathrooms</label>
                    <input id="listing-bathrooms" name="bathrooms" type="number" min="0" step="1" inputmode="numeric">
                </div>
                <div class="form-field">
                    <label for="listing-area">Floor area (m²)</label>
                    <input id="listing-area" name="floor_area_sqm" type="number" min="0" step="0.1" inputmode="decimal">
                </div>
            </section>

            <section class="form-section" aria-labelledby="listing-media">
                <h2 id="listing-media">Photos and documents</h2>
                <div class="form-field">
                    <label for="listing-files">Choose property photos or supporting documents</label>
                    <input id="listing-files" name="files" type="file" accept="image/*,.pdf" multiple>
                </div>
                <p class="upload-note" id="file-note">Files stay in this browser preview. They are not uploaded or stored.</p>
            </section>

            <div class="integration-note">Preview only: this workspace has no connected advertiser service. Nothing will be submitted or saved.</div>
            <button class="pill-button pill-button-primary" type="button" id="preview-listing">Preview listing</button>
            <p class="form-message" id="form-message" role="status" aria-live="polite"></p>
        </form>

        <noscript>
            <p class="integration-note">JavaScript is needed to create the local preview. This form does not submit a listing.</p>
        </noscript>

        <aside class="detail-panel panel preview-panel" aria-labelledby="preview-heading" aria-live="polite">
            <p class="eyebrow">Local preview</p>
            <h2 id="preview-heading">Your listing preview</h2>
            <p id="preview-empty">Add the listing details, then choose “Preview listing” to review them here.</p>
            <div id="listing-preview" hidden>
                <p class="status-label" id="preview-purpose"></p>
                <h3 id="preview-title"></h3>
                <p id="preview-location"></p>
                <p class="property-price" id="preview-price"></p>
                <p id="preview-details"></p>
                <p id="preview-description"></p>
                <p class="status-updated" id="preview-files"></p>
            </div>
            <a class="pill-link" href="index.php?p=owner-properties">View listing statuses</a>
        </aside>
    </div>
</section>

<script type="module" src="assets/js/advertiser-preview.js"></script>
