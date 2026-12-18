-- schema.sql - ONLY needed if you do not already have these tables from Weeks 2-3.
-- Run it in phpMyAdmin (SQL tab). If your tables already exist, skip to the ALTER line.

CREATE TABLE IF NOT EXISTS Course (
    CourseID   INT AUTO_INCREMENT PRIMARY KEY,
    CourseName VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS Resource (
    ResourceID    INT AUTO_INCREMENT PRIMARY KEY,
    Title         VARCHAR(150) NOT NULL,
    Description   TEXT NULL,
    CourseID      INT NOT NULL,
    ThumbnailFile VARCHAR(255) NULL,
    FOREIGN KEY (CourseID) REFERENCES Course(CourseID)
);

-- If your Resource table already exists, just add the image column:
-- ALTER TABLE Resource ADD ThumbnailFile VARCHAR(255) NULL;

-- Sample data to try the pages:
INSERT INTO Course (CourseName) VALUES ('Web Development'), ('Databases');
INSERT INTO Resource (Title, Description, CourseID)
VALUES ('PHP Basics', 'Intro notes on PHP.', 1),
       ('SQL Joins Cheatsheet', 'INNER and LEFT JOIN examples.', 2);
