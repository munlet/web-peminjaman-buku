-- SQL schema for library project
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  member_code VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(200) NOT NULL
);

CREATE TABLE IF NOT EXISTS books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NOT NULL,
  publisher VARCHAR(255),
  year INT,
  isbn VARCHAR(50),
  quantity INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS borrows (
  id INT AUTO_INCREMENT PRIMARY KEY,
  member_code VARCHAR(50) NOT NULL,
  book_id INT NOT NULL,
  borrow_date DATE NOT NULL,
  due_date DATE NOT NULL,
  return_date DATE DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- sample admin (username: admin, password: admin123)
INSERT INTO admins (username, password) VALUES
('admin', '$2b$12$ERYZRZZq0ExU51eJFdjfF.Ld3YuSOKEM/sMaFK1zEECcpOINg3PFy'); -- replace hash

-- sample members
INSERT INTO members (member_code, name) VALUES
('M001', 'Budi Santoso'),
('M002', 'Siti Aminah');

-- sample books
INSERT INTO books (title, author, publisher, year, isbn, quantity) VALUES
('Pemrograman PHP Dasar', 'Andi Wijaya', 'Erlangga', 2018, '978-1234567890', 5),
('Belajar MySQL', 'Rina Putri', 'Gramedia', 2019, '978-0987654321', 3);
