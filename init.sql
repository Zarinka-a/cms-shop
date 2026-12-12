CREATE DATABASE IF NOT EXISTS movie_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE movie_store;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(500) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO categories (name) VALUES
('Drama'),
('Sci-Fi'),
('Thriller'),
('Comedy');

INSERT INTO products (category_id, title, price, description, image) VALUES
(1, 'The Last Picture House', 14.99, 'A small-town cinema owner tries to keep the family theater open while the town changes around him.', 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=700&q=80'),
(2, 'Signal from Europa', 19.99, 'A quiet research mission discovers a repeating signal beneath the ice of Europa.', 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=700&q=80'),
(3, 'Night Shift', 12.50, 'A night guard at an empty museum begins to notice that one gallery changes after midnight.', 'https://images.unsplash.com/photo-1519608487953-e999c86e7455?auto=format&fit=crop&w=700&q=80'),
(4, 'Weekend Detour', 9.99, 'Two old friends take a wrong turn on a road trip and find a town with its own unusual rules.', 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=700&q=80'),
(1, 'Paper Planets', 15.00, 'A young illustrator returns home and reconnects with her family through a box of old drawings.', 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=700&q=80');

INSERT INTO admins (login, password) VALUES
('admin', '$2y$05$Yhs66.MFqq1daFyuViIjPuYoJ0fIn3r9jcX22kAzoJsltgboYIPh6');
