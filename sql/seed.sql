-- sql/seed.sql
USE library_app;

INSERT INTO categories (code, description) VALUES
('FIC', 'Fiction'),
('NF', 'Non-Fiction'),
('SCI', 'Science'),
('CS', 'Computer Science')
ON DUPLICATE KEY UPDATE description=VALUES(description);

INSERT INTO books (isbn, title, author, category_id)
SELECT '9780131103627','The C Programming Language','Kernighan & Ritchie', c.id FROM categories c WHERE c.code='CS'
ON DUPLICATE KEY UPDATE title=VALUES(title), author=VALUES(author), category_id=VALUES(category_id);

INSERT INTO books (isbn, title, author, category_id)
SELECT '9780132350884','Clean Code','Robert C. Martin', c.id FROM categories c WHERE c.code='CS'
ON DUPLICATE KEY UPDATE title=VALUES(title), author=VALUES(author), category_id=VALUES(category_id);

INSERT INTO books (isbn, title, author, category_id)
SELECT '9780262033848','Introduction to Algorithms','Cormen et al.', c.id FROM categories c WHERE c.code='CS'
ON DUPLICATE KEY UPDATE title=VALUES(title), author=VALUES(author), category_id=VALUES(category_id);
