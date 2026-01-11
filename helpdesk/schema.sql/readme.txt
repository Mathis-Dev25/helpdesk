Script de création de la base de donné :

CREATE TABLE users (
  Id_users INT UNSIGNED AUTO_INCREMENT,
  username VARCHAR(200) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role TINYINT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (Id_users),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

CREATE TABLE tickets (
  Id_tickets INT UNSIGNED AUTO_INCREMENT,
  title VARCHAR(100) NOT NULL,
  description VARCHAR(300),
  status ENUM('open','in_progress','closed') NOT NULL DEFAULT 'open',
  priority ENUM('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  Id_users INT UNSIGNED NOT NULL,
  PRIMARY KEY (Id_tickets),
  KEY idx_tickets_user (Id_users),
  CONSTRAINT fk_tickets_users
    FOREIGN KEY (Id_users) REFERENCES users(Id_users)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=INNODB;

