-- CS20 Final Project: Barnum & Noble
-- featured.sql: run once in phpMyAdmin on the live database
-- adds the featured column to the books table and marks a few books as featured

ALTER TABLE books ADD COLUMN featured TINYINT(1) NOT NULL DEFAULT 0;

-- pick any books we want to be featured
UPDATE books SET featured = 1
WHERE title IN ('The Hobbit', 'Harry Potter and the Sorcerer''s Stone', 'Pride and Prejudice', 'The Hunger Games', 'Dune', 'Educated');