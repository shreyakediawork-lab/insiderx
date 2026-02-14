-- Create database
CREATE DATABASE IF NOT EXISTS insiderx;
USE insiderx;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME,
    venue VARCHAR(200) NOT NULL,
    city VARCHAR(50) DEFAULT 'Raipur',
    target_audience VARCHAR(100) NOT NULL,
    registration_link VARCHAR(500),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    approved TINYINT(1) DEFAULT 0
);

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Contacts table
CREATE TABLE IF NOT EXISTS contacts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password_hash, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample approved events
INSERT INTO events (title, category, description, event_date, start_time, end_time, venue, target_audience, registration_link, approved) VALUES
('National Science Exhibition 2026', 'Academics', 'Join us for an exciting showcase of innovative science projects by students from across Chhattisgarh. Witness groundbreaking experiments, interactive demonstrations, and cutting-edge research presentations. This event aims to inspire young minds and promote scientific thinking among youth.', '2026-03-15', '09:00:00', '17:00:00', 'Pt. Ravishankar Shukla University, Raipur', 'School students, College students', 'https://example.com/register/science-exhibition', 1),

('Raipur Startup Summit 2026', 'Tech & Startups', 'The biggest startup networking event in Chhattisgarh! Connect with entrepreneurs, investors, and industry leaders. Features include pitch competitions, mentorship sessions, funding workshops, and panel discussions on building successful startups in tier-2 cities.', '2026-03-22', '10:00:00', '18:00:00', 'Magneto The Mall, Convention Center', 'College students, Young professionals', 'https://example.com/register/startup-summit', 1),

('Chhattisgarh Folk Dance Festival', 'Arts & Culture', 'Experience the vibrant culture of Chhattisgarh through traditional folk dances including Panthi, Raut Nacha, and Karma. Students will perform, learn, and celebrate our rich cultural heritage. Open workshops on traditional music instruments and costume design included.', '2026-03-28', '16:00:00', '20:00:00', 'Marine Drive Open Air Theatre', 'Open to all', 'https://example.com/register/folk-festival', 1),

('Inter-College Debate Championship', 'Competitions', 'Test your oratory skills in the most prestigious debate competition in Raipur. Topics cover current affairs, social issues, technology, and governance. Prizes worth ₹50,000 and certificates for all participants. Top performers get mentorship opportunities.', '2026-04-05', '09:30:00', '16:00:00', 'Government Engineering College Raipur', 'College students', 'https://example.com/register/debate-championship', 1),

('Digital Marketing Masterclass', 'Workshops & Skill-Building', 'Learn the fundamentals of digital marketing from industry experts. Topics include social media marketing, SEO, content creation, email marketing, and analytics. Hands-on exercises and real-world case studies. Certificate of completion provided.', '2026-04-12', '14:00:00', '18:00:00', 'TechHub Coworking Space, Telibandha', 'College students, Young professionals', 'https://example.com/register/digital-marketing', 1),

('Youth Leadership Conclave', 'Workshops & Skill-Building', 'A transformative two-day program designed to develop leadership qualities in young individuals. Interactive sessions on communication, team building, decision making, and social responsibility. Features talks by successful young leaders from Chhattisgarh.', '2026-04-20', '10:00:00', '17:00:00', 'Hotel Babylon Inn Conference Hall', 'College students', 'https://example.com/register/leadership-conclave', 1);

-- Insert sample testimonials
INSERT INTO testimonials (name, role, message) VALUES
('Ananya Sharma', 'Class 12 Student, DPS Raipur', 'InsiderX helped me discover the Science Exhibition where I presented my physics project. I won second place and it boosted my confidence tremendously. This platform is a game-changer for students in Raipur!'),

('Rohan Patel', 'BCA 2nd Year, NIT Raipur', 'I found the Startup Summit through InsiderX and it completely changed my perspective on entrepreneurship. Met amazing mentors and even pitched my app idea. Highly recommend this platform to every youth in Raipur.'),

('Priya Deshmukh', 'College Student & Cultural Enthusiast', 'The Folk Dance Festival was an incredible experience! InsiderX makes it so easy to find cultural events happening in our city. I love that it focuses specifically on youth-oriented programs.');
