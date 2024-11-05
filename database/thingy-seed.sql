DROP TABLE IF EXISTS auction_bid_user;
DROP TABLE IF EXISTS auction_watchlist_user;
DROP TABLE IF EXISTS report;
DROP TABLE IF EXISTS item_category;
DROP TABLE IF EXISTS category;
DROP TABLE IF EXISTS item;
DROP TABLE IF EXISTS watchlist;
DROP TABLE IF EXISTS review;
DROP TABLE IF EXISTS transaction_;
DROP TABLE IF EXISTS bid;
DROP TABLE IF EXISTS notification_;
DROP TABLE IF EXISTS image_;
DROP TABLE IF EXISTS auction;
DROP TABLE IF EXISTS admin_;
DROP TABLE IF EXISTS registered_user;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name_ VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_ VARCHAR(255) NOT NULL
);

CREATE TABLE registered_user (
    id_user INT REFERENCES users(id),
    user_reviewed BOOLEAN,
    PRIMARY KEY (id_user)
);

CREATE TABLE admin_ (
    id_user INT REFERENCES users(id),
    PRIMARY KEY (id_user)
);

CREATE TABLE auction (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    reserveprice DECIMAL(10, 2) NOT NULL CHECK (reserveprice >= 1),
    description_ TEXT NOT NULL,
    status_ VARCHAR(50) NOT NULL,
    suspend_ BOOLEAN DEFAULT FALSE,
    startdate DATE NOT NULL,
    startdate CHECK (startdate >= CURRENT_TIMESTAMP),
    enddate DATE NOT NULL CHECK (enddate > startdate)
);

CREATE TABLE image_ (
    id SERIAL PRIMARY KEY,
    id_auction INT NOT NULL REFERENCES auction(id),
    image_ BYTEA NOT NULL
);

CREATE TABLE notification_ (
    id SERIAL PRIMARY KEY,
    id_user INT NOT NULL REFERENCES users(id),
    id_auction INT NOT NULL REFERENCES auction(id),
    id_review INT NOT NULL REFERENCES review(id),
    id_bid INT NOT NULL REFERENCES bid(id),
    date_ DATE DEFAULT CURRENT_TIMESTAMP NOT NULL,
    date_ CHECK (date_ >= CURRENT_TIMESTAMP),
    content TEXT NOT NULL,
    done BOOLEAN DEFAULT FALSE
);

CREATE TABLE bid (
    id SERIAL PRIMARY KEY,
    amount DECIMAL(10, 2) NOT NULL,
    date_ DATE DEFAULT CURRENT_TIMESTAMP NOT NULL
);

CREATE TABLE transaction_ (
    id SERIAL PRIMARY KEY,
    id_bid INT REFERENCES bid(id),
    paymentmethod VARCHAR(50) NOT NULL
);

CREATE TABLE review (
    id SERIAL PRIMARY KEY,
    id_user INT REFERENCES users(id),
    id_auction INT REFERENCES auction(id),
    content TEXT NOT NULL,
    rating INT NOT NULL CHECK (rating > 0 AND rating <= 5),
    date_ DATE DEFAULT CURRENT_TIMESTAMP NOT NULL,
    date_ CHECK (date_ >= CURRENT_TIMESTAMP)
);

CREATE TABLE watchlist (
    id SERIAL PRIMARY KEY,
    added_date DATE DEFAULT CURRENT_TIMESTAMP NOT NULL,
    added_date CHECK (added_date >= CURRENT_TIMESTAMP)
);

CREATE TABLE item (
    id SERIAL PRIMARY KEY,
    id_category INT REFERENCES category(id)
);

CREATE TABLE category (
    id SERIAL PRIMARY KEY,
    category VARCHAR(255) NOT NULL,
    description_ TEXT NOT NULL
);

CREATE TABLE item_category (
    id_item INT NOT NULL REFERENCES item(id),
    id_category INT NOT NULL REFERENCES category(id),
    PRIMARY KEY (id_item, id_category)
);

CREATE TABLE report (
    id SERIAL PRIMARY KEY,
    id_auction INT NOT NULL REFERENCES auction(id),
    id_user INT NOT NULL REFERENCES users(id),
    type_ VARCHAR(50) NOT NULL,
    description_ TEXT NOT NULL,
    state_ VARCHAR(50) DEFAULT 'Waiting' NOT NULL,
    date_ DATE DEFAULT CURRENT_TIMESTAMP NOT NULL,
    date_ CHECK (date_ >= CURRENT_TIMESTAMP)
);

CREATE TABLE auction_bid_user (
    id_auction INT NOT NULL REFERENCES auction(id),
    id_bid INT NOT NULL REFERENCES bid(id),
    id_user INT NOT NULL REFERENCES users(id),
    PRIMARY KEY (id_auction, id_bid, id_user)
);

CREATE TABLE auction_watchlist_user (
    id_auction INT NOT NULL REFERENCES auction(id),
    id_watchlist INT NOT NULL REFERENCES watchlist(id),
    id_user INT NOT NULL REFERENCES users(id),
    PRIMARY KEY (id_auction, id_watchlist, id_user)
);

--indexes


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

--triggers

CREATE FUNCTION check_bid_timing() RETURNS TRIGGER AS $$
BEGIN
    IF NEW.date_ < (SELECT startdate FROM auction WHERE id = NEW.id_auction) 
       OR NEW.date_ > (SELECT enddate FROM auction WHERE id = NEW.id_auction) THEN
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

CREATE FUNCTION auction_notification() RETURNS TRIGGER AS $$
BEGIN
    -- Auction end notification
    IF NEW.status_ = 'Closed' THEN
        INSERT INTO notification_ (id_user, date_, content, date_)
        VALUES ((SELECT id_user FROM auction WHERE id = NEW.id),
                CURRENT_TIMESTAMP,
                'Your auction has ended.',
                CURRENT_TIMESTAMP);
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
    INSERT INTO notification_ (id_user, date_, content, date_)
    SELECT id_user, CURRENT_TIMESTAMP, 
           'A new bid has been placed on an auction you are watching.', 
           CURRENT_TIMESTAMP
    FROM auction_watchlist_user
    WHERE id_auction = NEW.id_auction;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER watchlist_bid_trigger
    AFTER INSERT ON bid
    FOR EACH ROW
    EXECUTE FUNCTION watchlist_bid_notification();

--transactions

BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL SERIALIZABLE READ ONLY;
-- Get count of active auctions
SELECT COUNT(*) 
FROM auction 
WHERE CURRENT_TIMESTAMP BETWEEN startdate AND enddate AND status_ = 'Active';
-- Get active auctions with highest bids (limit 10)
SELECT auction.id, auction.title, auction.startdate, auction.enddate, MAX(bid.amount) AS highest_bid
FROM auction
LEFT JOIN bid ON auction.id = bid.id_auction
WHERE CURRENT_TIMESTAMP BETWEEN auction.startdate AND auction.enddate
GROUP BY auction.id, auction.title, auction.startdate, auction.enddate
ORDER BY auction.enddate ASC
LIMIT 10;
END TRANSACTION;

BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL REPEATABLE READ;
-- Insert auction
INSERT INTO auction (title, description_, startdate, enddate, reserveprice, status_, id_user)
VALUES ($Title, $Description, $StartDate, $EndDate, $ReservePrice, 'Active', $UserID);
-- Insert item associated with the auction
INSERT INTO item (id_category, id)
VALUES ($id_category, currval('auction_id_seq'));
-- Insert category if it doesn’t exist
INSERT INTO category (id, category, description_)
VALUES ($id_category, $category, $description_)
ON CONFLICT (id) DO NOTHING;
END TRANSACTION

-- Populate users table
INSERT INTO users (name_, email, password_) VALUES
('John Doe', 'john.doe@example.com', 'password123'),
('Jane Smith', 'jane.smith@example.com', 'password456'),
('Alice Johnson', 'alice.johnson@example.com', 'password789'),
('Bob Brown', 'bob.brown@example.com', 'password101'),
('Charlie Davis', 'charlie.davis@example.com', 'password102'),
('Diana Evans', 'diana.evans@example.com', 'password103'),
('Eve Foster', 'eve.foster@example.com', 'password104'),
('Frank Green', 'frank.green@example.com', 'password105'),
('Grace Harris', 'grace.harris@example.com', 'password106'),
('Hank Irving', 'hank.irving@example.com', 'password107');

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
INSERT INTO auction (title, reserveprice, description_, status_, startdate, enddate) VALUES
('Antique Vase', 100.00, 'A beautiful antique vase.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '7 days'),
('Vintage Car', 5000.00, 'A classic vintage car.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '14 days'),
('Painting', 200.00, 'A stunning painting.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '10 days'),
('Laptop', 800.00, 'A high-end laptop.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '5 days'),
('Smartphone', 300.00, 'A latest model smartphone.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '3 days'),
('Watch', 150.00, 'A luxury watch.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '8 days'),
('Bicycle', 250.00, 'A mountain bike.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '6 days'),
('Guitar', 400.00, 'An electric guitar.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '9 days'),
('Camera', 500.00, 'A DSLR camera.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '12 days'),
('Book', 20.00, 'A rare book.', 'Active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP + INTERVAL '4 days');

-- Populate image_ table
INSERT INTO image_ (id_auction, image_) VALUES
(1, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex')),
(2, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex')),
(3, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex')),
(4, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex')),
(5, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex')),
(6, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex')),
(7, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex')),
(8, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex')),
(9, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex')),
(10, decode('89504E470D0A1A0A0000000D49484452000000010000000108020000009077F99A0000000A49444154789C6360000002000100A5F5A6A00000000049454E44AE426082', 'hex'));

-- Populate notification_ table
INSERT INTO notification_ (id_user, id_auction, id_review, id_bid, date_, content, done) VALUES
(1, 1, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE),
(2, 2, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE),
(3, 3, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE),
(4, 4, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE),
(5, 5, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE),
(6, 6, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE),
(7, 7, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE),
(8, 8, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE),
(9, 9, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE),
(10, 10, NULL, NULL, CURRENT_TIMESTAMP, 'Your auction has started.', FALSE);

-- Populate bid table
INSERT INTO bid (amount, date_) VALUES
(150.00, CURRENT_TIMESTAMP),
(6000.00, CURRENT_TIMESTAMP),
(250.00, CURRENT_TIMESTAMP),
(900.00, CURRENT_TIMESTAMP),
(350.00, CURRENT_TIMESTAMP),
(200.00, CURRENT_TIMESTAMP),
(300.00, CURRENT_TIMESTAMP),
(450.00, CURRENT_TIMESTAMP),
(550.00, CURRENT_TIMESTAMP),
(30.00, CURRENT_TIMESTAMP);

-- Populate transaction_ table
INSERT INTO transaction_ (id_bid, paymentmethod) VALUES
(1, 'Credit Card'),
(2, 'PayPal'),
(3, 'Credit Card'),
(4, 'PayPal'),
(5, 'Credit Card'),
(6, 'PayPal'),
(7, 'Credit Card'),
(8, 'PayPal'),
(9, 'Credit Card'),
(10, 'PayPal');

-- Populate review table
INSERT INTO review (id_user, id_auction, content, rating, date_) VALUES
(1, 1, 'Great auction!', 5, CURRENT_TIMESTAMP),
(2, 2, 'Not bad.', 4, CURRENT_TIMESTAMP),
(3, 3, 'Excellent!', 5, CURRENT_TIMESTAMP),
(4, 4, 'Good.', 4, CURRENT_TIMESTAMP),
(5, 5, 'Average.', 3, CURRENT_TIMESTAMP),
(6, 6, 'Poor.', 2, CURRENT_TIMESTAMP),
(7, 7, 'Terrible.', 1, CURRENT_TIMESTAMP),
(8, 8, 'Fantastic!', 5, CURRENT_TIMESTAMP),
(9, 9, 'Very good.', 4, CURRENT_TIMESTAMP),
(10, 10, 'Okay.', 3, CURRENT_TIMESTAMP);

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
INSERT INTO item (id_category) VALUES
(1),
(2),
(1),
(2),
(1),
(2),
(1),
(2),
(1),
(2);

-- Populate category table
INSERT INTO category (category, description_) VALUES
('Antiques', 'Old and valuable items.'),
('Vehicles', 'Cars, bikes, and other vehicles.'),
('Electronics', 'Gadgets and devices.'),
('Books', 'Printed and digital books.'),
('Furniture', 'Home and office furniture.'),
('Clothing', 'Apparel and accessories.'),
(''Toys', 'Children\'s toys and games.'),
('Sports', 'Sports equipment and gear.'),
('Music', 'Musical instruments and accessories.'),
('Art', 'Paintings, sculptures, and other art.');

-- Populate item_category table
INSERT INTO item_category (id_item, id_category) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8),
(9, 9),
(10, 10);

-- Populate report table
INSERT INTO report (id_auction, id_user, type_, description_, state_, date_) VALUES
(1, 1, 'Fraud', 'Suspicious activity.', 'Waiting', CURRENT_TIMESTAMP),
(2, 2, 'Misleading', 'Description does not match the item.', 'Waiting', CURRENT_TIMESTAMP),
(3, 3, 'Spam', 'Unwanted or irrelevant content.', 'Waiting', CURRENT_TIMESTAMP),
(4, 4, 'Harassment', 'Inappropriate behavior.', 'Waiting', CURRENT_TIMESTAMP),
(5, 5, 'Scam', 'Attempt to deceive.', 'Waiting', CURRENT_TIMESTAMP),
(6, 6, 'Fake', 'Counterfeit item.', 'Waiting', CURRENT_TIMESTAMP),
(7, 7, 'Offensive', 'Inappropriate content.', 'Waiting', CURRENT_TIMESTAMP),
(8, 8, 'Illegal', 'Violation of laws.', 'Waiting', CURRENT_TIMESTAMP),
(9, 9, 'Other', 'Other issues.', 'Waiting', CURRENT_TIMESTAMP),
(10, 10, 'Violation', 'Violation of terms.', 'Waiting', CURRENT_TIMESTAMP);

-- Populate auction_bid_user table
INSERT INTO auction_bid_user (id_auction, id_bid, id_user) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 3),
(4, 4, 4),
(5, 5, 5),
(6, 6, 6),
(7, 7, 7),
(8, 8, 8),
(9, 9, 9),
(10, 10, 10);

-- Populate auction_watchlist_user table
INSERT INTO auction_watchlist_user (id_auction, id_watchlist, id_user) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 3),
(4, 4, 4),
(5, 5, 5),
(6, 6, 6),
(7, 7, 7),
(8, 8, 8),
(9, 9, 9),
(10, 10, 10);