CREATE DATABASE IF NOT EXISTS yoogam2;
USE yoogam2;

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Slider Table
CREATE TABLE IF NOT EXISTS sliders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    subtitle VARCHAR(255),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    duration VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Registrations/Enquiries Table
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    parent_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    course_interest VARCHAR(255) NOT NULL,
    grade VARCHAR(50) NOT NULL,
    message TEXT,
    status ENUM('pending', 'contacted', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Teacher Registrations Table
CREATE TABLE IF NOT EXISTS teacher_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    experience VARCHAR(50),
    city VARCHAR(100),
    qualification VARCHAR(255),
    message TEXT,
    status ENUM('pending', 'reviewed', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$fWvXf9VpE/f7o7y3w/6Oq.vL9Ie5S/y4GvH5P.97I1e/E.X.S.zS'); 

-- Insert some categories
INSERT INTO categories (name) VALUES ('Music'), ('Software'), ('Dance'), ('Art'), ('Business');

-- Insert dummy sliders
INSERT INTO sliders (title, subtitle, image) VALUES 
('Master the Art of Music', 'Learn from world-class musicians anywhere.', 'slider1.jpg'),
('Unlock Your Coding Potential', 'Join the software revolution today.', 'slider2.jpg'),
('Express Yourself Through Dance', 'Professional dance training for all levels.', 'slider3.jpg'),
('Unleash Your Creativity', 'Modern art classes for aspiring creators.', 'slider4.jpg'),
('Global Business Strategy', 'Master the skills to lead anywhere in the world.', 'slider5.jpg');

-- Insert dummy courses
INSERT INTO courses (category_id, title, description, image, duration) VALUES 
(1, 'Professional Piano Masterclass', 'Detailed piano lessons from basics to advanced techniques.', 'course1.jpg', '6 Months'),
(2, 'Full Stack Web Development', 'Master HTML, CSS, JS, PHP and beyond.', 'course2.jpg', '8 Months'),
(3, 'Modern Hip Hop Styles', 'Learn the latest moves from international choreographers.', 'course3.jpg', '3 Months'),
(4, 'Digital Painting Essentials', 'Create stunning art using modern digital tools.', 'course4.jpg', '4 Months'),
(2, 'Python for Data Science', 'Analyze data like a pro with Python libraries.', 'course5.jpg', '5 Months'),
(1, 'Classical Guitar Mastery', 'The ultimate guide to classical guitar playing.', 'course6.jpg', '6 Months'),
(3, 'Salsa Dancing for Beginners', 'Get on the dance floor with confidence.', 'course7.jpg', '2 Months'),
(5, 'Digital Marketing Strategy', 'Grow your business with modern marketing tools.', 'course8.jpg', '4 Months');
