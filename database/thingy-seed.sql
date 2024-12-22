CREATE SCHEMA IF NOT EXISTS lbaw24123;

SET search_path TO lbaw24123;

DROP TABLE IF EXISTS auction_bid_user CASCADE;
DROP TABLE IF EXISTS auction_watchlist_user CASCADE;
DROP TABLE IF EXISTS report CASCADE;
DROP TABLE IF EXISTS item_category CASCADE;
DROP TABLE IF EXISTS category CASCADE;
DROP TABLE IF EXISTS item CASCADE;
DROP TABLE IF EXISTS watchlist CASCADE;
DROP TABLE IF EXISTS review CASCADE;
DROP TABLE IF EXISTS transaction_ CASCADE;
DROP TABLE IF EXISTS bid CASCADE;
DROP TABLE IF EXISTS notification_ CASCADE;
DROP TABLE IF EXISTS auction CASCADE;
DROP TABLE IF EXISTS admin_ CASCADE;
DROP TABLE IF EXISTS registered_user CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS favourites CASCADE;
DROP TABLE IF EXISTS user_appeal CASCADE;
DROP TABLE IF EXISTS password_reset_tokens CASCADE;

DROP FUNCTION IF EXISTS check_bid_timing CASCADE;
DROP FUNCTION IF EXISTS close_auction CASCADE;
DROP FUNCTION IF EXISTS validate_transaction CASCADE;
DROP FUNCTION IF EXISTS auction_notification CASCADE;
DROP FUNCTION IF EXISTS watchlist_bid_notification CASCADE;
DROP FUNCTION IF EXISTS auction_search_update CASCADE;

DROP TRIGGER IF EXISTS bid_timing_trigger ON bid;
DROP TRIGGER IF EXISTS auction_close_trigger ON auction;
DROP TRIGGER IF EXISTS transaction_validation_trigger ON transaction_;
DROP TRIGGER IF EXISTS auction_notification_trigger ON auction;
DROP TRIGGER IF EXISTS watchlist_bid_trigger ON bid;
DROP TRIGGER IF EXISTS auction_search_update ON auction;

DROP INDEX IF EXISTS user_userid CASCADE;
DROP INDEX IF EXISTS auction_userid CASCADE;
DROP INDEX IF EXISTS bid_auctionid CASCADE;
DROP INDEX IF EXISTS auction_search_idx CASCADE;

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255),
    google_id VARCHAR,
    remember_token VARCHAR,
    profile_image VARCHAR(255),
    balance DECIMAL(10, 2) DEFAULT 0,
    is_blocked BOOLEAN DEFAULT FALSE
);

CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE registered_user (
    id_user INT REFERENCES users(id) ON DELETE CASCADE,
    user_reviewed BOOLEAN,
    PRIMARY KEY (id_user)
);

CREATE TABLE admin_ (
    id_user INT REFERENCES users(id),
    PRIMARY KEY (id_user)
);

CREATE TABLE user_appeal (
    id SERIAL PRIMARY KEY,
    id_user INT REFERENCES users(id) ON DELETE SET NULL,
    content TEXT
);

CREATE TABLE auction (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    reserveprice DECIMAL(10, 2) NOT NULL CHECK (reserveprice >= 1),
    description_ TEXT NOT NULL,
    status_ VARCHAR(50) NOT NULL,
    suspend_ BOOLEAN DEFAULT FALSE,
    startdate TIMESTAMP NOT NULL,
    enddate TIMESTAMP NOT NULL CHECK (enddate > startdate),
    id_user INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    auction_image VARCHAR(255),
    pause_start TIMESTAMP NULL DEFAULT NULL,
    address_ VARCHAR(255),
    city VARCHAR(255),
    country VARCHAR(255),
    postal_code VARCHAR(255),
    notified_ending BOOLEAN DEFAULT FALSE,
    notified_ended BOOLEAN DEFAULT FALSE
);

CREATE TABLE bid (
    id SERIAL PRIMARY KEY,
    amount DECIMAL(10, 2) NOT NULL,
    id_user INT REFERENCES users(id) ON DELETE CASCADE,
    id_auction INT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
    date_ TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL
);
CREATE TABLE favourites (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    auction_id INTEGER REFERENCES auction(id) ON DELETE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE review (
    id SERIAL PRIMARY KEY,
    id_user INT REFERENCES users(id) ON DELETE SET NULL,
    id_reviewer INT REFERENCES users(id) ON DELETE SET NULL,
    content TEXT,
    rating INT NOT NULL CHECK (rating > 0 AND rating <= 5),
    date_ DATE DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT no_self_review CHECK (id_user <> id_reviewer)
);


CREATE TABLE notification_ (
    id SERIAL PRIMARY KEY,
    id_user INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    id_auction INT REFERENCES auction(id) ON DELETE CASCADE,
    id_review INT REFERENCES review(id) ON DELETE CASCADE,
    id_bid INT REFERENCES bid(id) ON DELETE CASCADE,
    date_ DATE DEFAULT CURRENT_TIMESTAMP NOT NULL,
    content TEXT NOT NULL,
    done BOOLEAN DEFAULT FALSE,
    id_user_appeal INT REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE transaction_ (
    id SERIAL PRIMARY KEY,
    id_bid INT NOT NULL REFERENCES bid(id) ON DELETE CASCADE,
    id_user INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    paymentmethod VARCHAR(50) NOT NULL
);

CREATE TABLE watchlist (
    id SERIAL PRIMARY KEY,
    added_date DATE DEFAULT CURRENT_TIMESTAMP NOT NULL
);

CREATE TABLE category (
    id SERIAL PRIMARY KEY,
    category VARCHAR(255) NOT NULL,
    description_ TEXT NOT NULL
);

CREATE TABLE item (
    id SERIAL PRIMARY KEY,
    id_category INT NOT NULL REFERENCES category(id) ON DELETE CASCADE,
    id_auction INT NOT NULL REFERENCES auction(id) ON DELETE CASCADE
);

CREATE TABLE item_category (
    id_item INT NOT NULL REFERENCES item(id) ON DELETE CASCADE,
    id_category INT NOT NULL REFERENCES category(id) ON DELETE CASCADE,
    PRIMARY KEY (id_item, id_category)
);

CREATE TABLE report (
    id SERIAL PRIMARY KEY,
    id_auction INT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
    id_user INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    type_ VARCHAR(50) NOT NULL,
    description_ TEXT NOT NULL,
    state_ VARCHAR(50) DEFAULT 'Waiting' NOT NULL,
    date_ DATE DEFAULT CURRENT_TIMESTAMP NOT NULL
);

CREATE TABLE auction_bid_user (
    id_auction INT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
    id_bid INT NOT NULL REFERENCES bid(id) ON DELETE CASCADE,
    id_user INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    PRIMARY KEY (id_auction, id_bid, id_user)
);

CREATE TABLE auction_watchlist_user (
    id_auction INT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
    id_watchlist INT NOT NULL REFERENCES watchlist(id) ON DELETE CASCADE,
    id_user INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    PRIMARY KEY (id_auction, id_watchlist, id_user)
);


-- Indexes
CREATE INDEX user_userid ON users USING btree (id);
CLUSTER users USING user_userid;

CREATE INDEX auction_userid ON auction USING hash (id);
CREATE INDEX bid_auctionid ON bid USING btree (id);

ALTER TABLE auction
ADD COLUMN tsvectors TSVECTOR;

CREATE FUNCTION auction_search_update() RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
        NEW.tsvectors = (
            setweight(to_tsvector('english', NEW.title), 'A') ||
            setweight(to_tsvector('english', NEW.description_), 'B')
        );
    ELSIF TG_OP = 'UPDATE' THEN
        IF (NEW.title <> OLD.title OR NEW.description_ <> OLD.description_) THEN
            NEW.tsvectors = (
                setweight(to_tsvector('english', NEW.title), 'A') ||
                setweight(to_tsvector('english', NEW.description_), 'B')
            );
        END IF;
    END IF;
    RETURN NEW;
END $$ LANGUAGE plpgsql;

CREATE TRIGGER auction_search_update
BEFORE INSERT OR UPDATE ON auction
FOR EACH ROW
EXECUTE PROCEDURE auction_search_update();

CREATE INDEX auction_search_idx ON auction USING GIN (tsvectors);

-- Triggers
CREATE FUNCTION check_bid_timing() RETURNS TRIGGER AS $$
BEGIN
    IF NEW.date_::timestamp < (SELECT startdate FROM auction WHERE id = NEW.id_auction) OR
       NEW.date_::timestamp > (SELECT enddate FROM auction WHERE id = NEW.id_auction) THEN
        RAISE EXCEPTION 'Bids can only be placed within the auction’s active period.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER bid_timing_trigger
BEFORE INSERT ON bid
FOR EACH ROW
EXECUTE FUNCTION check_bid_timing();

CREATE FUNCTION close_auction() RETURNS TRIGGER AS $$
BEGIN
    IF NEW.enddate <= CURRENT_TIMESTAMP THEN
        NEW.status_ := 'Closed';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER auction_close_trigger
BEFORE UPDATE OF enddate ON auction
FOR EACH ROW
EXECUTE FUNCTION close_auction();

CREATE FUNCTION validate_transaction() RETURNS TRIGGER AS $$
BEGIN
    IF NEW.id_user = (SELECT id_user FROM bid WHERE id = NEW.id_bid) THEN
        RAISE EXCEPTION 'Buyer and seller cannot be the same user.';
    END IF;
    IF (SELECT status_ FROM auction WHERE id = (SELECT id_auction FROM bid WHERE id = NEW.id_bid)) <> 'Closed' THEN
        RAISE EXCEPTION 'Transaction can only be created after the auction has closed.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER transaction_validation_trigger
BEFORE INSERT ON transaction_
FOR EACH ROW
EXECUTE FUNCTION validate_transaction();

/*
CREATE FUNCTION auction_notification() RETURNS TRIGGER AS $$
BEGIN
    -- Auction end notification
    IF NEW.status_ = 'Closed' THEN
        INSERT INTO notification_ (id_user, id_auction, content, date_, done)
        VALUES ((SELECT id_user FROM auction WHERE id = NEW.id),
                NEW.id,
                'Your auction has ended.',
                CURRENT_TIMESTAMP,
                FALSE);
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;


CREATE TRIGGER auction_notification_trigger
AFTER UPDATE OF status_ ON auction
FOR EACH ROW
WHEN (NEW.status_ = 'Closed')
EXECUTE FUNCTION auction_notification();

CREATE FUNCTION watchlist_bid_notification() RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO notification_ (id_user, id_auction, content, date_, done)
    SELECT id_user, NEW.id_auction,
           'A new bid has been placed on an auction you are watching.',
           CURRENT_TIMESTAMP,
           FALSE
    FROM auction_watchlist_user
    WHERE id_auction = NEW.id_auction;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;


CREATE TRIGGER watchlist_bid_trigger
AFTER INSERT ON bid
FOR EACH ROW
EXECUTE FUNCTION watchlist_bid_notification();
*/
-- Transactions
BEGIN TRANSACTION;

-- Consultas de leitura
SELECT COUNT(*) AS active_auctions
FROM auction
WHERE CURRENT_TIMESTAMP BETWEEN startdate AND enddate AND status_ = 'active';

SELECT auction.id, auction.title, auction.startdate, auction.enddate,
       MAX(bid.amount) AS highest_bid
FROM auction
LEFT JOIN bid ON auction.id = bid.id_auction
WHERE CURRENT_TIMESTAMP BETWEEN auction.startdate AND auction.enddate
GROUP BY auction.id, auction.title, auction.startdate, auction.enddate
ORDER BY auction.enddate ASC
LIMIT 10;

END TRANSACTION;

-- Populate users table
INSERT INTO users (name, email, password) VALUES
('John Doe','admin@example.com','$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W'),
('Jane Smith', 'jane.smith@example.com', '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W'),
('Alice Johnson', 'alice.johnson@example.com', '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W'),
('Bob Brown', 'bob.brown@example.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFupQeVh1u1r7/3GmY5x9e6k9W9l7G2K'),
('Charlie Davis', 'charlie.davis@example.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFupQeVh1u1r7/3GmY5x9e6k9W9l7G2K'),
('Diana Evans', 'diana.evans@example.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFupQeVh1u1r7/3GmY5x9e6k9W9l7G2K'),
('Eve Foster', 'eve.foster@example.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFupQeVh1u1r7/3GmY5x9e6k9W9l7G2K'),
('Frank Green', 'frank.green@example.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFupQeVh1u1r7/3GmY5x9e6k9W9l7G2K'),
('Grace Harris', 'grace.harris@example.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFupQeVh1u1r7/3GmY5x9e6k9W9l7G2K'),
('Hank Irving', 'hank.irving@example.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFupQeVh1u1r7/3GmY5x9e6k9W9l7G2K');

INSERT INTO admin_ (id_user) VALUES (1);

-- Populate registered_user table
INSERT INTO registered_user (id_user, user_reviewed) VALUES
(1, TRUE),
(2, FALSE),
(3, TRUE),
(4, FALSE),
(5, TRUE),
(6, FALSE),
(7, TRUE),
(8, FALSE),
(9, TRUE),
(10, FALSE);

-- Populate auction table
INSERT INTO auction (title, reserveprice, description_, status_, startdate, enddate, id_user) VALUES
('Antique Vase', 50.00, 'A beautiful antique vase.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '7 days',5),
('Vintage Car', 5000.00, 'A classic vintage car.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '14 days',2),
('Painting', 200.00, 'A stunning painting.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '10 days',3),
('Laptop', 800.00, 'A high-end laptop.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '5 days',4),
('Smartphone', 300.00, 'A latest model smartphone.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '3 days',5),
('Watch', 150.00, 'A luxury watch.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '8 days',6),
('Bicycle', 250.00, 'A mountain bike.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '6 days',7),
('Guitar', 400.00, 'An electric guitar.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '9 days',8),
('Camera', 500.00, 'A DSLR camera.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '12 days',9),
('Book', 20.00, 'A rare book.', 'active', CURRENT_DATE, CURRENT_DATE + INTERVAL '4 days',10),
('Flash Auction', 100.00, 'A quick auction for a test.', 'active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '1 minute',9);



-- Populate bid table
INSERT INTO bid (amount, id_user, id_auction, date_) VALUES
(5050.00, 4, 2, CURRENT_TIMESTAMP),
(300.00, 2, 3, CURRENT_TIMESTAMP),
(900.00, 3, 4, CURRENT_TIMESTAMP),
(900.00, 4, 5, CURRENT_TIMESTAMP),
(350.00, 5, 6, CURRENT_TIMESTAMP),
(300.00, 6, 7, CURRENT_TIMESTAMP),
(450.00, 7, 8, CURRENT_TIMESTAMP),
(550.00, 8, 9, CURRENT_TIMESTAMP),
(30.00, 9, 10, CURRENT_TIMESTAMP),
(50.00, 10, 1, CURRENT_TIMESTAMP),
(150.00, 2, 11, CURRENT_TIMESTAMP);

-- Populate review table
INSERT INTO review (id_user,id_reviewer, content, rating, date_) VALUES
(1,2, 'Great item!', 5, CURRENT_TIMESTAMP),
(2,1, 'Fast shipping.', 4, CURRENT_TIMESTAMP),
(3,2, 'Good quality.', 3, CURRENT_TIMESTAMP),
(4,7, 'Item as described.', 5, CURRENT_TIMESTAMP),
(5,1, 'Fast delivery.', 4, CURRENT_TIMESTAMP),
(6,5, 'Nice item.', 3, CURRENT_TIMESTAMP),
(7,9, 'Good seller.', 5, CURRENT_TIMESTAMP),
(8,7, 'Great communication.', 4, CURRENT_TIMESTAMP),
(9,1, 'Fast payment.', 3, CURRENT_TIMESTAMP),
(10,8, 'Good buyer.', 5, CURRENT_TIMESTAMP);

INSERT INTO review (id_user, content, rating, date_) VALUES
(10, 'Deleted Test', 5, CURRENT_TIMESTAMP);


-- Populate watchlist table
INSERT INTO watchlist (added_date) VALUES
(CURRENT_TIMESTAMP),
(CURRENT_TIMESTAMP),
(CURRENT_TIMESTAMP),
(CURRENT_TIMESTAMP),
(CURRENT_TIMESTAMP),
(CURRENT_TIMESTAMP),
(CURRENT_TIMESTAMP),
(CURRENT_TIMESTAMP),
(CURRENT_TIMESTAMP),
(CURRENT_TIMESTAMP);

-- Populate item table
INSERT INTO category (category, description_) VALUES
('Books', 'Printed and digital books, rare editions, and manuscripts.'),
('Collectibles', 'Items that are rare and valuable.');



BEGIN;
-- Insert auction
INSERT INTO auction (title, description_, startdate, enddate, reserveprice, status_, suspend_, id_user)
VALUES ('Sample Title', 'Sample Description', CURRENT_DATE, CURRENT_DATE + INTERVAL '7 days', 100.00, 'active', FALSE, 2);

-- Insert item associated with the auction
INSERT INTO item (id_category, id_auction)
VALUES (1,11);

-- Insert category if it doesn’t exist
INSERT INTO category (id, category, description_) VALUES 
(3, 'Clothing', 'Apparel and fashion items, including vintage and luxury wear.'),
(4, 'Electronics', 'Devices and gadgets, from vintage tech to modern innovations.'),
(5, 'Furniture', 'Home and office furniture, including antique and custom pieces.'),
(6, 'Others', 'Other categories')
ON CONFLICT (id) DO NOTHING;

INSERT INTO item (id_category, id_auction) VALUES
(5,1),
(6,2),
(6,3),
(4,4),
(4,5),
(3,6),
(6,7),
(4,8),
(4,9),
(1,10);
INSERT INTO item_category (id_item, id_category) VALUES
(1, 1),
(2, 2),
(3, 1),
(4, 2),
(5, 1),
(6, 2),
(7, 1),
(8, 2),
(9, 1),
(10, 2);

COMMIT;