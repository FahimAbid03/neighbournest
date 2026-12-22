CREATE DATABASE IF NOT EXISTS neighbournest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE neighbournest;
SET NAMES utf8mb4;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(254) UNIQUE NOT NULL,
 building VARCHAR(120) NOT NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('Resident','Admin') DEFAULT 'Resident',
 status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending'
) ENGINE=InnoDB;

CREATE TABLE posts (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 category VARCHAR(40), title VARCHAR(200), body TEXT,
 state VARCHAR(20) DEFAULT 'Open',
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE comments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 post_id INT NOT NULL,
 user_id INT NOT NULL,
 body TEXT,
 FOREIGN KEY (post_id) REFERENCES posts(id),
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE reports (
 id INT AUTO_INCREMENT PRIMARY KEY,
 post_id INT NOT NULL,
 user_id INT NOT NULL,
 reason TEXT, status VARCHAR(25) DEFAULT 'Pending review',
 FOREIGN KEY (post_id) REFERENCES posts(id),
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE events (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(200), details VARCHAR(200), location VARCHAR(200), description TEXT,
 status VARCHAR(20) DEFAULT 'Published'
) ENGINE=InnoDB;

CREATE TABLE services (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(200), category VARCHAR(200), location VARCHAR(200), description TEXT,
 status VARCHAR(20) DEFAULT 'Active'
) ENGINE=InnoDB;

CREATE TABLE issues (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 title VARCHAR(200), category VARCHAR(40), location VARCHAR(200), description TEXT,
 status VARCHAR(20) DEFAULT 'Open',
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE issue_updates (
 id INT AUTO_INCREMENT PRIMARY KEY,
 issue_id INT NOT NULL,
 status VARCHAR(20), progress TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (issue_id) REFERENCES issues(id)
) ENGINE=InnoDB;

CREATE TABLE post_likes (
 user_id INT NOT NULL,
 post_id INT NOT NULL,
 PRIMARY KEY(user_id, post_id),
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (post_id) REFERENCES posts(id)
) ENGINE=InnoDB;

CREATE TABLE event_rsvps (
 user_id INT NOT NULL,
 event_id INT NOT NULL,
 PRIMARY KEY(user_id, event_id),
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (event_id) REFERENCES events(id)
) ENGINE=InnoDB;

CREATE TABLE issue_support (
 user_id INT NOT NULL,
 issue_id INT NOT NULL,
 PRIMARY KEY(user_id, issue_id),
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (issue_id) REFERENCES issues(id)
) ENGINE=InnoDB;

INSERT INTO users (name,email,building,password_hash,role,status) VALUES
('Community Admin','admin@example.com','Office','$2y$10$Ov9L6piWVPa6msfRtD8CHO9SYGrqVWqkz6VdSDmrsXlN3Dhsuxw4O','Admin','Approved'),
('Asha Sultana','asha@example.com','Block A','$2y$10$djHqNT8B55lYRJ5vs691j.xyaTuHwQLMO4wI4Ese4.nwoGbL.gRNm','Resident','Approved'),
('Samiul Hasan','samiul@example.com','Block C','$2y$10$djHqNT8B55lYRJ5vs691j.xyaTuHwQLMO4wI4Ese4.nwoGbL.gRNm','Resident','Pending');


INSERT INTO users(name,email,building,password_hash,status) VALUES
('Nadia Rahman', 'nadia.rahman@example.com', 'Block B', '$2y$10$djHqNT8B55lYRJ5vs691j.xyaTuHwQLMO4wI4Ese4.nwoGbL.gRNm', 'Pending'),
('Mira', 'mira@example.com', 'Block A', '!', 'Approved'),
('Rafi', 'rafi@example.com', 'Block B', '!', 'Approved'),
('Nadia', 'nadia@example.com', 'Block C', '!', 'Approved'),
('Samira', 'samira@example.com', 'Block A', '!', 'Approved'),
('Anika', 'anika@example.com', 'Block B', '!', 'Approved'),
('Amin', 'amin@example.com', 'Block C', '!', 'Approved'),
('Sajid', 'sajid@example.com', 'Block A', '!', 'Approved'),
('Arif', 'arif@example.com', 'Block B', '!', 'Approved'),
('Maliha', 'maliha@example.com', 'Block C', '!', 'Approved'),
('Anwar', 'anwar@example.com', 'Block A', '!', 'Approved'),
('Shafiq', 'shafiq@example.com', 'Block B', '!', 'Approved'),
('Sumaiya', 'sumaiya@example.com', 'Block C', '!', 'Approved'),
('Nabila', 'nabila@example.com', 'Block A', '!', 'Approved'),
('Javed', 'javed@example.com', 'Block B', '!', 'Approved'),
('Imran', 'imran@example.com', 'Block C', '!', 'Approved'),
('Sharna', 'sharna@example.com', 'Block A', '!', 'Approved'),
('Tania', 'tania@example.com', 'Block B', '!', 'Approved'),
('Tariq', 'tariq@example.com', 'Block C', '!', 'Approved');

INSERT INTO posts(user_id,category,title,body,state) VALUES
(5, 'Announcement', 'Weekend community clean-up', 'Meet by the main gate on Friday at 8:00 AM. Bring reusable gloves if you have them. Everyone is welcome!', 'Open'),
(6, 'Borrow', 'Does anyone have a ladder to lend?', 'I need it for a small repair this weekend.', 'Open'),
(7, 'Help', 'Need help carrying a bookshelf', 'Saturday morning, around 10:00. Block B.', 'Open'),
(8, 'Giveaway', 'Books looking for a new home', 'A small collection of school books in Block A.', 'Open'),
(2, 'Borrow', 'Can I borrow a watering can?', 'I need a watering can for this weekend. Please reply below if you can lend one.', 'Open'),
(2, 'Giveaway', 'Extra plant pots available', 'Six small terracotta pots.', 'Completed');

INSERT INTO comments(post_id,user_id,body) VALUES
(1, 2, 'I will bring two extra pairs of gloves.'),
(5, 2, 'I can lend mine. We can arrange a handover here.');

INSERT INTO events(title,details,location,description) VALUES
('Rooftop gardening afternoon', 'Friday · 4:00 PM', 'Greenview rooftop garden', 'Bring plant cuttings, questions and your curiosity.'),
('Neighbourhood clean-up', 'Friday · 8:00 AM', 'Main gate', 'A one-hour clean-up of common spaces.');
INSERT INTO services(name,category,location,description) VALUES
('Greenview Repair Desk','Repairs','Community office','Electrical and plumbing repairs'),
('Community Study Corner','Tutoring','Community centre','Tutoring and study support'),
('Neighbourhood Grocery','Grocery','Block C','Everyday groceries close to home');

INSERT INTO issues(user_id,title,category,location,description,status) VALUES
(2, 'Streetlight near the main gate', 'Lighting', 'Block A entrance', 'The streetlight beside the main gate is not working.', 'In progress'),
(2, 'Water leak in the common garden', 'Water', 'Common garden', 'Water is leaking from the outdoor pipe.', 'Open'),
(2, 'Waste bins near Block B', 'Waste', 'Block B', 'Extra waste bins are needed.', 'Resolved');

INSERT INTO issue_updates(issue_id,status,progress,created_at) VALUES
(1, 'Open', 'Issue submitted.', '2026-11-01 12:00:00'),
(1, 'In progress', 'Electrician has been contacted.', '2026-11-02 12:00:00'),
(2, 'Open', 'Issue submitted.', '2026-11-04 12:00:00'),
(3, 'Open', 'Issue submitted.', '2026-11-01 12:00:00'),
(3, 'Resolved', 'New bins installed.', '2026-11-05 12:00:00');

INSERT INTO post_likes(user_id,post_id) VALUES
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(5, 3),
(6, 3),
(7, 3),
(5, 4),
(6, 4),
(7, 4),
(8, 4),
(5, 5),
(5, 6),
(6, 6);

INSERT INTO issue_support(user_id,issue_id) VALUES
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(5, 3),
(6, 3),
(7, 3),
(8, 3),
(9, 3),
(10, 3),
(11, 3);

INSERT INTO event_rsvps(user_id,event_id) VALUES
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2);

INSERT INTO reports(post_id,user_id,reason) VALUES
(1, 2, 'Sample report: unrelated advertising (spam)');
