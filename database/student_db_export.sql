CREATE DATABASE `student_db` ;
USE `student_db`;

DROP TABLE IF EXISTS `classes`;

CREATE TABLE `classes` (
  `class_code` varchar(15) NOT NULL,
  `class_name` varchar(100) NOT NULL,
  `major_code` varchar(5) NOT NULL,
  PRIMARY KEY (`class_code`),
  KEY `fk_classes_majors` (`major_code`),
  CONSTRAINT `fk_classes_majors` FOREIGN KEY (`major_code`) REFERENCES `majors` (`major_code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

LOCK TABLES `classes` WRITE;
INSERT INTO `classes` VALUES 
('DA23QKA','Đại học Quản trị kinh doanh A 2023','QTKD'),
('DA23TTA','Đại học công nghệ thông tin A 2023','CNTT'),
('DA23TTB','Đại học Công nghệ thông tin B 2023','CNTT'),
('DA23TTD','Đại học Công nghệ thông tin D 2023','CNTT');
UNLOCK TABLES;

DROP TABLE IF EXISTS `majors`;

CREATE TABLE `majors` (
  `major_code` varchar(5) NOT NULL,
  `major_name` varchar(100) NOT NULL,
  PRIMARY KEY (`major_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

LOCK TABLES `majors` WRITE;
INSERT INTO `majors` VALUES 
('CNTT','Công nghệ Thông tin'),
('LHS','Luật Hình Sự'),
('QTKD','Quản trị Kinh doanh');
UNLOCK TABLES;

DROP TABLE IF EXISTS `students`;

CREATE TABLE `students` (
  `student_id` varchar(9) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `class_code` varchar(15) NOT NULL,
  PRIMARY KEY (`student_id`),
  KEY `fk_students_classes` (`class_code`),
  CONSTRAINT `fk_students_classes` FOREIGN KEY (`class_code`) REFERENCES `classes` (`class_code`) 
  ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

LOCK TABLES `students` WRITE;
INSERT INTO `students` VALUES 
('110123001','Nguyễn Văn An','an.nguyen@gmail.com','0901234567','DA23TTB'),
('110123002','Trần Thị Bình','binh.tran@gmail.com','0912345678','DA23TTB'),
('110123012','Trần Vũ Ngọc Huỳnh','tranvungochuynh136@gmail.com','0328779845','DA23TTA'),
('210723001','Lê Hoàng Cường','cuong.le@gmail.com','0923456789','DA23TTD');
UNLOCK TABLES;

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

LOCK TABLES `users` WRITE;
INSERT INTO `users` VALUES 
('admin','$2y$10$tu2/OFTNZ9Z6rJIlbOf3oe0Fa97MpH/vHdx/mqaOzrKxjCYe09.9u','admin'),
('user1','$2y$10$nbZkNZaoKSqLG.pNlnJt3OnpmZZm49Fq9ZU3nALVl0PqkudzCeUci','user');
UNLOCK TABLES;