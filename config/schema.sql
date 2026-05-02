-- ============================================================
-- Wanderlust Travel Management System — Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS wanderlust_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wanderlust_db;

-- ---------------------------------------------------------------
-- USERS (role: user | admin)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120) NOT NULL,
    email       VARCHAR(180) NOT NULL UNIQUE,
    phone       VARCHAR(20),
    password    VARCHAR(255) NOT NULL,
    address     TEXT,
    role        ENUM('user','admin') DEFAULT 'user',
    is_blocked  TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------
-- CATEGORIES
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(80) NOT NULL UNIQUE,
    icon  VARCHAR(10) DEFAULT '🏔'
);

-- ---------------------------------------------------------------
-- PACKAGES
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS packages (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    category_id  INT,
    title        VARCHAR(200) NOT NULL,
    description  TEXT,
    destination  VARCHAR(150),
    price_adult  DECIMAL(10,2) NOT NULL,
    price_child  DECIMAL(10,2) DEFAULT 0,
    duration     INT NOT NULL COMMENT 'days',
    start_date   DATE,
    image        VARCHAR(255) DEFAULT 'default.jpg',
    status       ENUM('active','inactive') DEFAULT 'active',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ---------------------------------------------------------------
-- BOOKINGS
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS bookings (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    package_id      INT NOT NULL,
    travel_date     DATE NOT NULL,
    adults          INT DEFAULT 1,
    children        INT DEFAULT 0,
    total_amount    DECIMAL(12,2) NOT NULL,
    status          ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
    payment_status  ENUM('unpaid','paid','refunded') DEFAULT 'unpaid',
    notes           TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------
-- ENQUIRIES / CONTACT
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS enquiries (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(120) NOT NULL,
    email      VARCHAR(180) NOT NULL,
    phone      VARCHAR(20),
    subject    VARCHAR(200),
    message    TEXT NOT NULL,
    status     ENUM('unread','read','replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------
-- TESTIMONIALS / FEEDBACK
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS testimonials (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT,
    name       VARCHAR(120),
    city       VARCHAR(80),
    message    TEXT NOT NULL,
    rating     TINYINT DEFAULT 5,
    approved   TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Admin user (password: Admin@1234)
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin', 'admin@wanderlust.com', '9999999999',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample regular user (password: User@1234)
INSERT INTO users (name, email, phone, password, address) VALUES
('Priya Sharma', 'priya@example.com', '9876543210',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mumbai, Maharashtra');

-- Categories
INSERT INTO categories (name, icon) VALUES
('Hill Station', '⛰'),
('Beach',        '🏖'),
('Adventure',    '🧗'),
('Heritage',     '🏛'),
('Wildlife',     '🦁'),
('Pilgrimage',   '🙏');

-- Packages
INSERT INTO packages (category_id, title, description, destination, price_adult, price_child, duration, start_date, image) VALUES
(1, 'Manali Magic Winter Escape',
 'Experience the snow-capped peaks of Manali. Includes hotel stay, local sightseeing, Rohtang Pass visit, and Solang Valley snow activities. A perfect retreat for nature lovers and couples.',
 'Manali, Himachal Pradesh', 12500.00, 7500.00, 5, '2025-12-01', 'manali.jpg'),

(2, 'Andaman Islands Paradise',
 'Crystal clear waters, white sandy beaches, and vibrant coral reefs await. Package includes Port Blair, Havelock Island, Neil Island, and Radhanagar Beach visit.',
 'Andaman & Nicobar', 28000.00, 16000.00, 6, '2025-11-15', 'andaman.jpg'),

(3, 'Rishikesh River Rafting & Yoga',
 'Thrilling white-water rafting on the Ganges, bungee jumping, camping under stars, and morning yoga sessions. Perfect for adventure seekers.',
 'Rishikesh, Uttarakhand', 8500.00, 5000.00, 4, '2025-10-20', 'rishikesh.jpg'),

(4, 'Rajasthan Royal Heritage Tour',
 'Explore the majestic forts and palaces of Jaipur, Jodhpur, and Udaipur. Stay in heritage havelis and witness the colours of the desert state.',
 'Rajasthan', 18000.00, 10000.00, 7, '2025-11-01', 'rajasthan.jpg'),

(5, 'Jim Corbett Wildlife Safari',
 'Spot tigers, elephants, and leopards in the wild. Includes jungle safari rides, nature walks, bird-watching, and eco-lodge stay.',
 'Jim Corbett, Uttarakhand', 14000.00, 8000.00, 3, '2025-10-10', 'corbett.jpg'),

(1, 'Coorg Coffee & Mist Trail',
 'Wander through coffee plantations, Abbey Falls, Raja\'s Seat, and Namdroling Monastery. A serene escape into Karnataka\'s Scotland.',
 'Coorg, Karnataka', 11000.00, 6500.00, 4, '2025-11-20', 'coorg.jpg');

-- Sample bookings
INSERT INTO bookings (user_id, package_id, travel_date, adults, children, total_amount, status, payment_status) VALUES
(2, 1, '2025-12-10', 2, 1, 32500.00, 'confirmed', 'paid'),
(2, 3, '2025-10-25', 1, 0, 8500.00,  'pending',   'unpaid');

-- Sample testimonial
INSERT INTO testimonials (user_id, name, city, message, rating, approved) VALUES
(2, 'Priya Sharma', 'Mumbai',
 'Booked our Manali trip through Wanderlust and it was absolutely flawless. The team handled everything perfectly!',
 5, 1);

-- Sample enquiry
INSERT INTO enquiries (name, email, phone, subject, message) VALUES
('Rahul Desai', 'rahul@example.com', '9988776655',
 'Group Tour Enquiry',
 'Hi, I am looking for a group package for 10 adults to Goa in December. Please share details and pricing.');
