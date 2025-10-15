DROP DATABASE yugoslavia;
CREATE DATABASE yugoslavia;
USE yugoslavia;


CREATE TABLE `users` (
  `id` INT(255) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(100) NOT NULL,
  `user_type` VARCHAR(20) NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `products` (
  `id` INT(255) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `details` VARCHAR(500) NOT NULL,
  `price` INT(255) NOT NULL,
  `image` VARCHAR(100) NOT NULL,
  `category` VARCHAR(100) NOT NULL DEFAULT 'decorations',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `cart` (
  `id` INT(255) NOT NULL AUTO_INCREMENT,
  `user_id` INT(255) NOT NULL,
  `pid` INT(100) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `price` INT(255) NOT NULL,
  `quantity` INT(100) NOT NULL,
  `image` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `reviews` (
  `id` INT(255) NOT NULL AUTO_INCREMENT,
  `user_id` INT(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `number` VARCHAR(12) NOT NULL,
  `message` VARCHAR(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `orders` (
  `id` INT(255) NOT NULL AUTO_INCREMENT,
  `user_id` INT(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `number` VARCHAR(12) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `method` VARCHAR(50) NOT NULL,
  `card_number` VARCHAR(20) DEFAULT NULL,
  `expiry_date` VARCHAR(10) DEFAULT NULL,
  `cvv` VARCHAR(5) DEFAULT NULL,
  `address` VARCHAR(500) NOT NULL,
  `total_products` VARCHAR(255) NOT NULL,
  `total_price` INT(255) NOT NULL,
  `placed_on` VARCHAR(50) NOT NULL,
  `payment_status` VARCHAR(20) NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
