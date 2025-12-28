-- Insert Admin User
-- Password: admin123 (hashed with password_hash)
USE hthae_store;

-- Delete existing admin user if exists (to avoid duplicate key error)
DELETE FROM users WHERE username = 'admin' OR email = 'admin@hthaestore.com';

-- Insert admin user with correct password hash
-- Password: admin123
INSERT INTO users (username, email, password, full_name, phone, role) VALUES
('admin', 'admin@hthaestore.com', '$2y$10$opuZYpLmjvNXohuXTklhJeFG1YolazUyyzJJwI7G664sNzqwy5a6y', 'المدير العام', '+962 6 123 4567', 'admin');

-- You can also add test users:
INSERT INTO users (username, email, password, full_name, phone, role) VALUES
('testuser', 'test@test.com', '$2y$10$opuZYpLmjvNXohuXTklhJeFG1YolazUyyzJJwI7G664sNzqwy5a6y', 'مستخدم تجريبي', '+962 6 111 1111', 'user');

-- Login credentials:
-- Admin: username = admin, password = admin123
-- Test User: username = testuser, password = admin123
