-- The local preview reads JSON. These tables are the starting point for shared records.
CREATE TABLE IF NOT EXISTS properties (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    demo_property_id VARCHAR(12) UNIQUE,
    neighbourhood VARCHAR(90) NOT NULL,
    private_address VARCHAR(255),
    type VARCHAR(40) NOT NULL,
    bedrooms SMALLINT UNSIGNED,
    bathrooms SMALLINT UNSIGNED,
    area_sqm DECIMAL(12,2)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS listings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    demo_listing_id VARCHAR(12) UNIQUE,
    property_id INT UNSIGNED NOT NULL,
    advertiser_id INT UNSIGNED NOT NULL,
    advertiser_role VARCHAR(20) NOT NULL,
    slug VARCHAR(180) UNIQUE,
    title VARCHAR(180) NOT NULL,
    description TEXT,
    purpose VARCHAR(12),
    price_naira BIGINT UNSIGNED,
    period VARCHAR(20),
    periods_upfront SMALLINT UNSIGNED,
    status VARCHAR(24) NOT NULL DEFAULT 'draft',
    revision INT UNSIGNED NOT NULL DEFAULT 1,
    published_at DATETIME,
    expires_at DATETIME,
    INDEX (status, purpose, price_naira),
    INDEX (advertiser_id, status),
    FOREIGN KEY (advertiser_id) REFERENCES users(id),
    FOREIGN KEY (property_id) REFERENCES properties(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS listing_fees (
    listing_id INT UNSIGNED NOT NULL,
    kind VARCHAR(50) NOT NULL,
    amount_naira BIGINT UNSIGNED,
    credited_at_move_in BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (listing_id,kind),
    FOREIGN KEY (listing_id) REFERENCES listings(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS listing_photos (
    listing_id INT UNSIGNED NOT NULL,
    photo_order TINYINT UNSIGNED NOT NULL,
    storage_key VARCHAR(190) NOT NULL,
    PRIMARY KEY(listing_id, photo_order),
    FOREIGN KEY (listing_id) REFERENCES listings(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS favourites (
    user_id INT UNSIGNED NOT NULL,
    listing_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (user_id, listing_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (listing_id) REFERENCES listings(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS verifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    requested_role VARCHAR(20) NOT NULL,
    status VARCHAR(24) DEFAULT 'pending',
    reviewer_id INT UNSIGNED,
    feedback TEXT,
    decided_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (reviewer_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS listing_reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    listing_id INT UNSIGNED NOT NULL,
    revision INT UNSIGNED NOT NULL,
    reviewer_id INT UNSIGNED NOT NULL,
    decision VARCHAR(24) NOT NULL,
    feedback TEXT,
    decided_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(listing_id,revision),
    FOREIGN KEY (listing_id) REFERENCES listings(id),
    FOREIGN KEY (reviewer_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS conversations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    listing_id INT UNSIGNED NOT NULL,
    seeker_id INT UNSIGNED NOT NULL,
    UNIQUE(listing_id,seeker_id),
    FOREIGN KEY (listing_id) REFERENCES listings(id),
    FOREIGN KEY (seeker_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    conversation_id INT UNSIGNED NOT NULL,
    sender_id INT UNSIGNED NOT NULL,
    body TEXT NOT NULL,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    read_at DATETIME,
    INDEX(conversation_id,id),
    FOREIGN KEY (conversation_id) REFERENCES conversations(id),
    FOREIGN KEY (sender_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS blocks (
    blocker_id INT UNSIGNED NOT NULL,
    blocked_id INT UNSIGNED NOT NULL,
    PRIMARY KEY(blocker_id,blocked_id),
    FOREIGN KEY (blocker_id) REFERENCES users(id),
    FOREIGN KEY (blocked_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reports (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT UNSIGNED NOT NULL,
    assigned_to INT UNSIGNED,
    listing_id INT UNSIGNED,
    conversation_id INT UNSIGNED,
    reason TEXT NOT NULL,
    status VARCHAR(24) DEFAULT 'open',
    FOREIGN KEY (reporter_id) REFERENCES users(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    FOREIGN KEY (listing_id) REFERENCES listings(id),
    FOREIGN KEY (conversation_id) REFERENCES conversations(id),
    CHECK ((listing_id IS NULL) <> (conversation_id IS NULL))
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS report_access (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    report_key VARCHAR(30) NOT NULL,
    reviewer_id INT UNSIGNED NOT NULL,
    viewed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reviewer_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    kind VARCHAR(40) NOT NULL,
    body TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    read_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
