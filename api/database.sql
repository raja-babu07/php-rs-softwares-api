-- Create database
CREATE DATABASE IF NOT EXISTS rs_softwares;
USE rs_softwares;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Content table
CREATE TABLE content (
    id INT PRIMARY KEY AUTO_INCREMENT,
    page_name VARCHAR(50) NOT NULL,
    section_name VARCHAR(50) NOT NULL,
    content_type ENUM('text', 'html', 'json', 'image') DEFAULT 'text',
    content LONGTEXT,
    image_url VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_section (page_name, section_name)
);

-- Projects table
CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category ENUM('web', 'mobile', 'design', 'other') DEFAULT 'web',
    technologies JSON,
    image_url VARCHAR(500),
    live_url VARCHAR(500),
    github_url VARCHAR(500),
    featured BOOLEAN DEFAULT FALSE,
    completed_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Testimonials table
CREATE TABLE testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_name VARCHAR(100) NOT NULL,
    client_position VARCHAR(100),
    client_company VARCHAR(100),
    client_image VARCHAR(500),
    content TEXT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    project VARCHAR(200),
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact submissions
CREATE TABLE contact_submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied', 'archived') DEFAULT 'new',
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Settings table
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value LONGTEXT,
    setting_type ENUM('text', 'number', 'boolean', 'json') DEFAULT 'text'
);

-- Insert default admin (password: Admin@123)
INSERT INTO users (username, email, password, role) 
VALUES ('admin', 'admin@rs-softwares.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert default content for R.S. Softwares
INSERT INTO content (page_name, section_name, content_type, content) VALUES
('home', 'hero_title', 'text', 'Welcome to R.S. Softwares'),
('home', 'hero_description', 'text', 'We build innovative software solutions that drive business growth and digital transformation.'),
('home', 'features', 'json', '[{"icon": "🚀", "title": "Fast Development", "description": "Rapid prototyping and deployment"}, {"icon": "🔒", "title": "Secure Solutions", "description": "Enterprise-grade security"}, {"icon": "📱", "title": "Responsive Design", "description": "Works on all devices"}]'),
('home', 'services_overview', 'text', 'We specialize in custom software development, web applications, mobile apps, and digital transformation solutions.'),
('home', 'cta_button', 'json', '{"text": "Get Started", "link": "/contact"}'),

('services', 'hero_title', 'text', 'Our Services'),
('services', 'hero_subtitle', 'text', 'Comprehensive software solutions for your business needs'),

('about', 'hero_title', 'text', 'About R.S. Softwares'),
('about', 'hero_subtitle', 'text', 'Innovating the future of software solutions'),
('about', 'mission', 'text', 'To deliver exceptional software solutions that empower businesses to thrive in the digital age.'),
('about', 'vision', 'text', 'To be a global leader in innovative software development and digital transformation services.'),
('about', 'values', 'json', '["Excellence in Delivery", "Customer-Centric Approach", "Innovation & Creativity", "Integrity & Transparency", "Continuous Learning"]'),
('about', 'stats', 'json', '[{"value": "50+", "label": "Projects Completed"}, {"value": "30+", "label": "Happy Clients"}, {"value": "5+", "label": "Years Experience"}, {"value": "24/7", "label": "Support"}]'),

('contact', 'hero_title', 'text', 'Contact Us'),
('contact', 'hero_subtitle', 'text', 'Get in touch with our team'),
('contact', 'email', 'text', 'info@rs-softwares.com'),
('contact', 'phone', 'text', '+91 1234567890'),
('contact', 'address', 'text', 'Mumbai, Maharashtra, India'),
('contact', 'working_hours', 'text', 'Mon - Fri: 9:00 AM - 6:00 PM'),
('contact', 'social_links', 'json', '{"linkedin": "https://linkedin.com/company/rs-softwares", "github": "https://github.com/rs-softwares", "twitter": "https://twitter.com/rs_softwares"}');

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type) VALUES
('site_title', 'R.S. Softwares', 'text'),
('site_description', 'Innovative software solutions provider', 'text'),
('contact_email', 'info@rs-softwares.com', 'text'),
('contact_phone', '+91 1234567890', 'text'),
('address', 'Mumbai, India', 'text'),
('footer_text', '© 2024 R.S. Softwares. All rights reserved.', 'text'),
('meta_keywords', 'software development, web apps, mobile apps, custom software', 'text'),
('meta_author', 'R.S. Softwares', 'text');

-- Insert sample projects
INSERT INTO projects (title, description, category, technologies, featured, completed_date) VALUES
('E-Commerce Platform', 'Full-featured online shopping platform with admin panel', 'web', '["React", "Node.js", "MongoDB", "Express"]', TRUE, '2023-11-15'),
('Mobile Banking App', 'Secure banking application for iOS & Android', 'mobile', '["React Native", "Firebase", "Redux"]', TRUE, '2023-09-20'),
('Corporate Website', 'Modern responsive website for tech company', 'web', '["HTML5", "CSS3", "JavaScript", "PHP"]', FALSE, '2023-08-10');

-- Insert sample testimonials
INSERT INTO testimonials (client_name, client_position, client_company, content, rating, project, featured) VALUES
('Rajesh Kumar', 'CEO', 'TechCorp Solutions', 'R.S. Softwares delivered exceptional results for our e-commerce platform. Highly recommended!', 5, 'E-Commerce Platform', TRUE),
('Priya Sharma', 'CTO', 'FinTech Innovations', 'Professional team, timely delivery, and excellent support throughout the project.', 4, 'Mobile Banking App', TRUE);