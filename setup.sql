-- CS20 Final Project: Barnum & Noble
-- setup.sql: creates every table for the site and fills in sample data (run once in phpMyAdmin)
-- used by the Browse Books, Book Details, and Cart pages

-- the store's inventory of books
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(13) NOT NULL, -- used to get cover and details fom open library api
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    genre VARCHAR(50) NOT NULL,
    type VARCHAR(20) NOT NULL, -- either textbook or casual
    price DECIMAL(6, 2) NOT NULL,
    description TEXT,
    stock INT NOT NULL DEFAULT 0, -- copis in the store
    featured TINYINT(1) NOT NULL DEFAULT 0 -- 1 means it should be shown in the featured books section of the home page
);

-- members: accounts (register/log in)
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL, -- store passeowrd (never the plain password)
    date_joined DATETIME NOT NULL
);

-- member_genres: favorite genres that they pick at sign up (used for recommendations)
CREATE TABLE member_genres (
    member_id INT,
    genre VARCHAR(50),
    PRIMARY KEY (member_id, genre),
    FOREIGN KEY (member_id) REFERENCES members(member_id)
);

-- events that are hosted by the store
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    event_date DATETIME NOT NULL,
    description TEXT,
    book_id INT NULL, -- the book the event features (optional)
    capacity INT NOT NULL,
    spots_left INT NOT NULL, -- goes down by one with each RSVP
    FOREIGN KEY (book_id) REFERENCES books(book_id)
);

-- assignment table: which members RSVPd to which events
CREATE TABLE event_rsvps (
    member_id INT,
    event_id INT,
    PRIMARY KEY (member_id, event_id),
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    FOREIGN KEY (event_id) REFERENCES events(event_id)
);

-- book clubs
CREATE TABLE book_clubs (
    club_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    meeting_time VARCHAR(100) NOT NULL,
    current_book_id INT NULL,
    FOREIGN KEY (current_book_id) REFERENCES books(book_id)
);

-- assignment table that tells which members are in which clubs
CREATE TABLE club_members (
    member_id INT,
    club_id INT,
    PRIMARY KEY (member_id, club_id),
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    FOREIGN KEY (club_id) REFERENCES book_clubs(club_id)
);

-- sample data
INSERT INTO books (book_id, isbn, title, author, genre, type, price, description, stock) VALUES
(1, '9780743273565', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Classics', 'casual', 12.99, 'Jay Gatsby''s lavish parties and quiet longing for Daisy Buchanan in the Jazz Age.', 6),
(2, '9780061120084', 'To Kill a Mockingbird', 'Harper Lee', 'Classics', 'casual', 14.99, 'Scout Finch grows up as her father defends a Black man accused of a crime in 1930s Alabama.', 5),
(3, '9780451524935', '1984', 'George Orwell', 'Classics', 'casual', 10.99, 'Winston Smith lives under the constant watch of Big Brother in a totalitarian state.', 8),
(4, '9780451526342', 'Animal Farm', 'George Orwell', 'Classics', 'casual', 8.99, 'The animals take over the farm, and some become more equal than others.', 4),
(5, '9780141439518', 'Pride and Prejudice', 'Jane Austen', 'Romance', 'casual', 9.99, 'Elizabeth Bennet and Mr. Darcy misjudge each other before falling in love.', 7),
(6, '9780547928227', 'The Hobbit', 'J.R.R. Tolkien', 'Fantasy', 'casual', 14.99, 'Bilbo Baggins leaves his comfortable hole for an adventure with thirteen dwarves and a wizard.', 5),
(7, '9780547928210', 'The Fellowship of the Ring', 'J.R.R. Tolkien', 'Fantasy', 'casual', 16.99, 'Frodo sets out to destroy the One Ring in the first part of The Lord of the Rings.', 3),
(8, '9780590353427', 'Harry Potter and the Sorcerer''s Stone', 'J.K. Rowling', 'Fantasy', 'casual', 10.99, 'An eleven-year-old learns he is a wizard and starts his first year at Hogwarts.', 9),
(9, '9780439023481', 'The Hunger Games', 'Suzanne Collins', 'Science Fiction', 'casual', 11.99, 'Katniss Everdeen volunteers to take her sister''s place in a televised fight to the death.', 6),
(10, '9780439023498', 'Catching Fire', 'Suzanne Collins', 'Science Fiction', 'casual', 11.99, 'Katniss returns to the arena as rebellion spreads across Panem.', 4),
(11, '9780553418026', 'The Martian', 'Andy Weir', 'Science Fiction', 'casual', 13.99, 'An astronaut stranded on Mars has to science his way to survival.', 5),
(12, '9780441172719', 'Dune', 'Frank Herbert', 'Science Fiction', 'casual', 12.99, 'Paul Atreides is drawn into a war over the desert planet Arrakis and its precious spice.', 3),
(13, '9780062073488', 'And Then There Were None', 'Agatha Christie', 'Mystery', 'casual', 9.99, 'Ten strangers on an island are accused of murder, and one by one they start to die.', 4),
(14, '9781250301697', 'The Silent Patient', 'Alex Michaelides', 'Mystery', 'casual', 13.99, 'A famous painter shoots her husband and never speaks again.', 5),
(15, '9780735219090', 'Where the Crawdads Sing', 'Delia Owens', 'Fiction', 'casual', 14.99, 'Kya grows up alone in the North Carolina marsh and is accused of a murder.', 6),
(16, '9781451673319', 'Fahrenheit 451', 'Ray Bradbury', 'Science Fiction', 'casual', 10.99, 'A fireman whose job is burning books begins to question everything.', 5),
(17, '9780399590504', 'Educated', 'Tara Westover', 'Nonfiction', 'casual', 15.99, 'A memoir of growing up off the grid in Idaho and leaving to earn a PhD.', 4),
(18, '9780062316097', 'Sapiens', 'Yuval Noah Harari', 'Nonfiction', 'casual', 17.99, 'A brief history of humankind, from the Stone Age to today.', 5),
(19, '9780262033848', 'Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', 'textbook', 89.99, 'The classic textbook on algorithms and data structures (3rd edition).', 3),
(20, '9781593279509', 'Eloquent JavaScript', 'Marijn Haverbeke', 'Computer Science', 'textbook', 34.99, 'A modern introduction to programming in JavaScript (3rd edition).', 6),
(21, '9781491960202', 'Learning Web Design', 'Jennifer Robbins', 'Computer Science', 'textbook', 44.99, 'A beginner''s guide to HTML, CSS, JavaScript and web graphics (5th edition).', 5),
(22, '9781285741550', 'Calculus: Early Transcendentals', 'James Stewart', 'Mathematics', 'textbook', 119.99, 'The widely used calculus textbook (8th edition).', 4),
(23, '9780134093413', 'Campbell Biology', 'Lisa A. Urry', 'Biology', 'textbook', 129.99, 'An introduction to biology for science majors (11th edition).', 2),
(24, '9781305585126', 'Principles of Economics', 'N. Gregory Mankiw', 'Economics', 'textbook', 99.99, 'An introduction to micro- and macroeconomics (8th edition).', 3);

-- books featured on the home page (can change this through phpMyAdin)
UPDATE books SET featured = 1
WHERE title IN ('The Hobbit', 'Harry Potter and the Sorcerer''s Stone', 'Pride and Prejudice', 'The Hunger Games', 'Dune', 'Educated');

INSERT INTO events (event_id, title, event_date, description, book_id, capacity, spots_left) VALUES
(1, 'Fantasy Night: The Hobbit Read-Along', '2026-12-18 18:30:00', 'Snacks, maps, and a group reading of our favorite chapters.', 6, 20, 20),
(2, 'Finals Week Study Hall', '2026-12-12 10:00:00', 'Quiet tables, free coffee, and textbook buyback info.', NULL, 30, 30);

INSERT INTO book_clubs (club_id, name, description, meeting_time, current_book_id) VALUES
(1, 'Classics Club', 'Reading the books everyone says they''ve read.', 'Every other Tuesday, 7 pm', 1),
(2, 'Sci-Fi Circle', 'Space, the future, and everything in between.', 'First Saturday of the month, 2 pm', 11);