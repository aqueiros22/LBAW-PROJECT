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
    startdate CHECK (startdate >= CURRENT_DATE),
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
    date_ DATE DEFAULT CURRENT_DATE NOT NULL,
    date_ CHECK (date_ >= CURRENT_DATE),
    content TEXT NOT NULL,
    done BOOLEAN DEFAULT FALSE
);

CREATE TABLE bid (
    id SERIAL PRIMARY KEY,
    amount DECIMAL(10, 2) NOT NULL,
    date_ DATE DEFAULT CURRENT_DATE NOT NULL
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
    date_ DATE DEFAULT CURRENT_DATE NOT NULL
    date_ CHECK (date_ >= CURRENT_DATE)
);

CREATE TABLE watchlist (
    id SERIAL PRIMARY KEY,
    added_date DATE DEFAULT CURRENT_DATE NOT NULL
    added_date CHECK (added_date >= CURRENT_DATE)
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
    date_ DATE DEFAULT CURRENT_DATE NOT NULL
    date_ CHECK (date_ >= CURRENT_DATE)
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