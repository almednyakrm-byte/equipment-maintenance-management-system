CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE آلات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE معدات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مواد_إصلاح (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_آلات (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  آلة_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (آلة_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (آلة_id) REFERENCES آلات(id)
);

CREATE TABLE user_معدات (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  معدات_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (معدات_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (معدات_id) REFERENCES معدات(id)
);

CREATE TABLE user_مواد_إصلاح (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  مواد_إصلاح_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (مواد_إصلاح_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (مواد_إصلاح_id) REFERENCES مواد_إصلاح(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO آلات (name, description)
VALUES ('آلة 1', 'وصف آلة 1'),
       ('آلة 2', 'وصف آلة 2'),
       ('آلة 3', 'وصف آلة 3');

INSERT INTO معدات (name, description)
VALUES ('معدة 1', 'وصف معدة 1'),
       ('معدة 2', 'وصف معدة 2'),
       ('معدة 3', 'وصف معدة 3');

INSERT INTO مواد_إصلاح (name, description)
VALUES ('مادة إصلاح 1', 'وصف مادة إصلاح 1'),
       ('مادة إصلاح 2', 'وصف مادة إصلاح 2'),
       ('مادة إصلاح 3', 'وصف مادة إصلاح 3');