-- HTHAE Store - Database Schema
-- Footwear E-commerce Website

CREATE DATABASE IF NOT EXISTS hthae_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hthae_store;

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    price DECIMAL(10, 2) NOT NULL,
    old_price DECIMAL(10, 2) DEFAULT NULL,
    short_desc TEXT,
    full_desc TEXT,
    material VARCHAR(255) DEFAULT NULL,
    brand VARCHAR(100) DEFAULT NULL,
    gender ENUM('Men', 'Women', 'Unisex', 'Kids') DEFAULT 'Unisex',
    rating DECIMAL(2, 1) DEFAULT 0.0,
    stock INT DEFAULT 0,
    sku VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category_id),
    INDEX idx_slug (slug),
    INDEX idx_brand (brand),
    INDEX idx_price (price),
    INDEX idx_rating (rating),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Product Images Table
CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    is_main TINYINT(1) DEFAULT 0,
    INDEX idx_product (product_id),
    INDEX idx_main (is_main),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Product Variants Table (Size and Color combinations)
CREATE TABLE product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    size VARCHAR(20) NOT NULL,
    color VARCHAR(50) NOT NULL,
    stock INT DEFAULT 0,
    INDEX idx_product (product_id),
    INDEX idx_size (size),
    INDEX idx_color (color),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_variant (product_id, size, color)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reviews Table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    author VARCHAR(100) NOT NULL,
    stars INT NOT NULL CHECK (stars >= 1 AND stars <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_product (product_id),
    INDEX idx_stars (stars),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    customer_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at),
    INDEX idx_user (user_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    variant_id INT DEFAULT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- HTHAE Store - Seed Data
-- Inserting categories and products with fake data

USE hthae_store;

-- Insert Categories
INSERT INTO categories (name, slug) VALUES
('Sneakers', 'sneakers'),
('Boots', 'boots'),
('Sandals', 'sandals'),
('Formal Shoes', 'formal-shoes'),
('Slippers', 'slippers'),
('Sports Shoes', 'sports-shoes'),
('Casual Shoes', 'casual-shoes');

-- Insert Products for Sneakers (7 products)
INSERT INTO products (category_id, name, slug, price, old_price, short_desc, full_desc, material, brand, gender, rating, stock, sku) VALUES
(1, 'Classic White Running Sneakers', 'classic-white-running-sneakers', 45.99, 59.99, 'Comfortable white running sneakers perfect for daily wear', 'These classic white running sneakers feature a breathable mesh upper and cushioned sole for maximum comfort. Perfect for walking, jogging, or casual wear. Made with high-quality materials for durability.', 'Mesh, Rubber', 'Nike', 'Unisex', 4.5, 50, 'SNK-001-WHT'),
(1, 'Black Athletic Sneakers', 'black-athletic-sneakers', 52.50, NULL, 'Stylish black athletic sneakers with modern design', 'Premium black athletic sneakers designed for performance and style. Features advanced cushioning technology and a sleek design that works for both sports and casual occasions.', 'Synthetic Leather, EVA', 'Adidas', 'Men', 4.7, 35, 'SNK-002-BLK'),
(1, 'Colorful Canvas Sneakers', 'colorful-canvas-sneakers', 38.75, 45.00, 'Vibrant canvas sneakers in multiple colors', 'Fun and comfortable canvas sneakers available in various vibrant colors. Lightweight design with a classic look that never goes out of style. Perfect for everyday casual wear.', 'Canvas, Rubber', 'Converse', 'Unisex', 4.3, 60, 'SNK-003-CNV'),
(1, 'High-Top Basketball Sneakers', 'high-top-basketball-sneakers', 89.99, 110.00, 'Professional high-top basketball sneakers', 'Professional-grade high-top basketball sneakers with ankle support and superior traction. Designed for serious players who demand performance and style on the court.', 'Leather, Synthetic', 'Jordan', 'Men', 4.8, 25, 'SNK-004-HTP'),
(1, 'Minimalist Running Sneakers', 'minimalist-running-sneakers', 65.00, NULL, 'Lightweight minimalist running shoes', 'Ultra-lightweight minimalist running sneakers with zero-drop design. Perfect for natural running enthusiasts who prefer minimal cushioning and maximum ground feel.', 'Mesh, Foam', 'New Balance', 'Unisex', 4.4, 40, 'SNK-005-MIN'),
(1, 'Retro Style Sneakers', 'retro-style-sneakers', 55.50, 70.00, 'Vintage-inspired retro sneakers', 'Classic retro-style sneakers that bring back the 80s and 90s vibes. Bold colors and timeless design make these a statement piece for any casual outfit.', 'Leather, Rubber', 'Puma', 'Unisex', 4.6, 45, 'SNK-006-RTR'),
(1, 'Eco-Friendly Recycled Sneakers', 'eco-friendly-recycled-sneakers', 72.99, NULL, 'Sustainable sneakers made from recycled materials', 'Environmentally conscious sneakers made from 100% recycled materials. Comfortable, durable, and stylish while helping reduce your carbon footprint. Perfect for eco-conscious consumers.', 'Recycled Plastic, Organic Cotton', 'EcoStep', 'Unisex', 4.5, 30, 'SNK-007-ECO');

-- Insert Products for Boots (7 products)
INSERT INTO products (category_id, name, slug, price, old_price, short_desc, full_desc, material, brand, gender, rating, stock, sku) VALUES
(2, 'Leather Ankle Boots', 'leather-ankle-boots', 95.00, 120.00, 'Classic leather ankle boots for men', 'Premium genuine leather ankle boots with a timeless design. Durable construction and comfortable fit make these perfect for both formal and casual occasions. Handcrafted with attention to detail.', 'Genuine Leather, Rubber Sole', 'Timberland', 'Men', 4.7, 28, 'BOT-001-ANK'),
(2, 'Combat Style Boots', 'combat-style-boots', 110.50, NULL, 'Rugged combat-style boots with steel toe', 'Heavy-duty combat-style boots designed for durability and protection. Features steel toe cap, waterproof construction, and superior grip. Ideal for outdoor work and adventures.', 'Leather, Steel Toe', 'Caterpillar', 'Men', 4.6, 20, 'BOT-002-CMB'),
(2, 'Winter Snow Boots', 'winter-snow-boots', 85.75, 105.00, 'Insulated winter boots for cold weather', 'Warm and waterproof winter boots perfect for snowy conditions. Features thermal insulation, waterproof membrane, and slip-resistant sole. Keep your feet warm and dry all winter long.', 'Synthetic, Insulated', 'Columbia', 'Unisex', 4.5, 35, 'BOT-003-SNW'),
(2, 'Fashion Ankle Boots', 'fashion-ankle-boots', 78.99, 95.00, 'Stylish ankle boots for women', 'Elegant fashion ankle boots with a modern heel design. Perfect for office wear or evening outings. Comfortable padding and quality materials ensure all-day comfort.', 'Synthetic Leather, Heel', 'Zara', 'Women', 4.4, 42, 'BOT-004-FSH'),
(2, 'Hiking Boots', 'hiking-boots', 125.00, NULL, 'Professional hiking boots for outdoor adventures', 'Professional-grade hiking boots designed for serious trekkers. Features advanced ankle support, breathable materials, and superior traction on various terrains. Built to last through countless adventures.', 'Leather, Gore-Tex', 'Salomon', 'Unisex', 4.8, 18, 'BOT-005-HIK'),
(2, 'Chelsea Boots', 'chelsea-boots', 88.50, 110.00, 'Classic Chelsea boots with elastic sides', 'Timeless Chelsea boots with elastic side panels for easy on/off. Versatile design works for both casual and semi-formal occasions. Premium materials and craftsmanship.', 'Genuine Leather', 'Clarks', 'Men', 4.6, 32, 'BOT-006-CHL'),
(2, 'Cowboy Boots', 'cowboy-boots', 145.99, 180.00, 'Authentic Western-style cowboy boots', 'Authentic Western-style cowboy boots with intricate stitching and traditional design. Made from premium leather with a distinctive pointed toe and slanted heel. A true statement piece.', 'Genuine Leather, Exotic Trim', 'Ariat', 'Unisex', 4.7, 15, 'BOT-007-CWB');

-- Insert Products for Sandals (7 products)
INSERT INTO products (category_id, name, slug, price, old_price, short_desc, full_desc, material, brand, gender, rating, stock, sku) VALUES
(3, 'Sport Sandals', 'sport-sandals', 35.00, 45.00, 'Comfortable sport sandals for active lifestyle', 'Lightweight and breathable sport sandals perfect for hiking, beach, or casual wear. Quick-drying materials and adjustable straps ensure a secure fit. Great for warm weather activities.', 'Synthetic, EVA', 'Teva', 'Unisex', 4.4, 55, 'SND-001-SPT'),
(3, 'Leather Slide Sandals', 'leather-slide-sandals', 42.50, NULL, 'Classic leather slide sandals', 'Simple and elegant leather slide sandals with a minimalist design. Comfortable footbed and durable construction. Perfect for casual summer days or beach outings.', 'Genuine Leather', 'Birkenstock', 'Unisex', 4.6, 48, 'SND-002-SLD'),
(3, 'Flip Flops', 'flip-flops', 12.99, 18.00, 'Classic rubber flip flops', 'Essential summer footwear - comfortable rubber flip flops in various colors. Lightweight, waterproof, and perfect for pool, beach, or casual wear. Affordable and practical.', 'Rubber, EVA', 'Havaianas', 'Unisex', 4.2, 100, 'SND-003-FLP'),
(3, 'Gladiator Sandals', 'gladiator-sandals', 55.75, 70.00, 'Fashionable gladiator-style sandals', 'Stylish gladiator sandals with multiple straps and modern design. Perfect for summer fashion. Comfortable sole and adjustable straps for a perfect fit.', 'Synthetic Leather', 'Steve Madden', 'Women', 4.5, 38, 'SND-004-GLD'),
(3, 'Orthopedic Sandals', 'orthopedic-sandals', 68.99, NULL, 'Comfortable orthopedic sandals with arch support', 'Therapeutic sandals designed with proper arch support and cushioning. Ideal for people with foot problems or those who stand for long periods. Comfort meets style.', 'Leather, Cork', 'Vionic', 'Unisex', 4.7, 30, 'SND-005-ORT'),
(3, 'Wedge Sandals', 'wedge-sandals', 49.50, 65.00, 'Elegant wedge sandals for women', 'Fashionable wedge sandals with a comfortable heel height. Perfect for summer events, parties, or casual outings. Stylish design that adds height without sacrificing comfort.', 'Synthetic, Wedge Heel', 'Nine West', 'Women', 4.4, 40, 'SND-006-WDG'),
(3, 'Water Sports Sandals', 'water-sports-sandals', 38.00, 48.00, 'Quick-dry water sports sandals', 'Specialized water sports sandals designed for activities like kayaking, rafting, or beach sports. Quick-drying, secure fit, and excellent grip on wet surfaces.', 'Neoprene, Rubber', 'Keen', 'Unisex', 4.5, 45, 'SND-007-WTR');

-- Insert Products for Formal Shoes (7 products)
INSERT INTO products (category_id, name, slug, price, old_price, short_desc, full_desc, material, brand, gender, rating, stock, sku) VALUES
(4, 'Oxford Dress Shoes', 'oxford-dress-shoes', 120.00, 150.00, 'Classic black Oxford dress shoes', 'Traditional black Oxford dress shoes with closed lacing system. Perfect for formal occasions, business meetings, and special events. Premium leather and expert craftsmanship.', 'Genuine Leather', 'Allen Edmonds', 'Men', 4.8, 25, 'FRM-001-OXF'),
(4, 'Derby Shoes', 'derby-shoes', 105.50, NULL, 'Brown Derby shoes with open lacing', 'Elegant brown Derby shoes with open lacing design. Versatile enough for both formal and business casual occasions. Comfortable fit and durable construction.', 'Genuine Leather', 'Cole Haan', 'Men', 4.6, 30, 'FRM-002-DRB'),
(4, 'Women\'s Heeled Pumps', 'womens-heeled-pumps', 89.99, 115.00, 'Classic black pumps with medium heel', 'Timeless black pumps with a comfortable medium heel height. Perfect for office, formal events, or professional settings. Quality materials ensure durability and comfort.', 'Synthetic Leather, Heel', 'Naturalizer', 'Women', 4.5, 35, 'FRM-003-PMP'),
(4, 'Brogue Shoes', 'brogue-shoes', 115.75, 140.00, 'Decorative brogue dress shoes', 'Stylish brogue shoes with decorative perforations and wingtip design. Adds character to formal attire while maintaining professionalism. Premium quality materials.', 'Genuine Leather', 'Loake', 'Men', 4.7, 22, 'FRM-004-BRG'),
(4, 'Women\'s Flats', 'womens-flats', 65.00, NULL, 'Comfortable formal flats for women', 'Elegant and comfortable formal flats perfect for long days at the office. Classic design that never goes out of style. Supportive insole and quality construction.', 'Leather', 'Tory Burch', 'Women', 4.4, 40, 'FRM-005-FLT'),
(4, 'Monk Strap Shoes', 'monk-strap-shoes', 125.99, 155.00, 'Sophisticated monk strap dress shoes', 'Distinctive monk strap shoes with buckle closure instead of laces. Sophisticated design that stands out while maintaining formal elegance. Premium leather construction.', 'Genuine Leather', 'Meermin', 'Men', 4.6, 20, 'FRM-006-MNK'),
(4, 'Women\'s Ankle Strap Heels', 'womens-ankle-strap-heels', 95.50, 120.00, 'Elegant ankle strap high heels', 'Beautiful ankle strap heels with a secure fit and elegant design. Perfect for formal events, parties, or special occasions. Comfortable padding and quality materials.', 'Synthetic Leather, Heel', 'Sam Edelman', 'Women', 4.5, 28, 'FRM-007-STR');

-- Insert Products for Slippers (7 products)
INSERT INTO products (category_id, name, slug, price, old_price, short_desc, full_desc, material, brand, gender, rating, stock, sku) VALUES
(5, 'Fuzzy House Slippers', 'fuzzy-house-slippers', 25.99, 35.00, 'Warm and cozy fuzzy slippers', 'Ultra-soft and warm fuzzy slippers perfect for lounging at home. Plush lining keeps your feet warm and comfortable. Non-slip sole for safety on smooth surfaces.', 'Faux Fur, Rubber Sole', 'Ugg', 'Unisex', 4.5, 60, 'SLP-001-FZZ'),
(5, 'Memory Foam Slippers', 'memory-foam-slippers', 32.50, NULL, 'Comfortable memory foam slippers', 'Luxurious memory foam slippers that mold to your feet for ultimate comfort. Perfect for people who stand or walk a lot at home. Supportive and cushioned.', 'Memory Foam, Fleece', 'Acorn', 'Unisex', 4.6, 50, 'SLP-002-MFM'),
(5, 'Leather Moccasins', 'leather-moccasins', 45.00, 58.00, 'Classic leather moccasin slippers', 'Traditional leather moccasin slippers with soft suede lining. Timeless design and quality craftsmanship. Perfect for indoor comfort with a touch of elegance.', 'Genuine Leather', 'Minnetonka', 'Unisex', 4.4, 45, 'SLP-003-MOC'),
(5, 'Open-Toe Slippers', 'open-toe-slippers', 18.75, 25.00, 'Breathable open-toe slippers', 'Lightweight open-toe slippers perfect for warmer weather. Breathable design keeps feet cool while providing comfort and protection. Easy to slip on and off.', 'Fabric, Rubber', 'Isotoner', 'Unisex', 4.3, 70, 'SLP-004-OPN'),
(5, 'Hard Sole Slippers', 'hard-sole-slippers', 38.99, NULL, 'Durable hard sole slippers', 'Indoor/outdoor slippers with a hard sole for durability. Can be worn both inside and for quick trips outside. Comfortable upper with protective sole.', 'Fabric, Hard Sole', 'L.L.Bean', 'Unisex', 4.5, 40, 'SLP-005-HRD'),
(5, 'Bootie Slippers', 'bootie-slippers', 29.50, 38.00, 'Ankle-high bootie slippers', 'Cozy ankle-high bootie slippers that provide extra warmth and coverage. Perfect for cold floors or chilly mornings. Soft lining and comfortable fit.', 'Fleece, Rubber Sole', 'Bombas', 'Unisex', 4.4, 55, 'SLP-006-BOT'),
(5, 'Slide-On Slippers', 'slide-on-slippers', 22.00, 30.00, 'Easy slide-on slippers', 'Simple and convenient slide-on slippers with a backless design. Easy to put on and take off. Comfortable for quick trips around the house.', 'Fabric, EVA', 'Glerups', 'Unisex', 4.3, 65, 'SLP-007-SLD');

-- Insert Products for Sports Shoes (7 products)
INSERT INTO products (category_id, name, slug, price, old_price, short_desc, full_desc, material, brand, gender, rating, stock, sku) VALUES
(6, 'Running Shoes', 'running-shoes', 75.99, 95.00, 'Professional running shoes with cushioning', 'High-performance running shoes with advanced cushioning technology. Designed for long-distance runners who need support and comfort. Breathable upper and responsive sole.', 'Mesh, EVA Foam', 'Asics', 'Unisex', 4.7, 35, 'SPT-001-RUN'),
(6, 'Cross Training Shoes', 'cross-training-shoes', 82.50, NULL, 'Versatile cross-training athletic shoes', 'Multi-purpose cross-training shoes perfect for gym workouts, HIIT, and various sports. Excellent stability and support for lateral movements. Durable construction.', 'Synthetic, Foam', 'Reebok', 'Unisex', 4.6, 30, 'SPT-002-XTR'),
(6, 'Basketball Shoes', 'basketball-shoes', 95.00, 120.00, 'High-performance basketball shoes', 'Professional basketball shoes with superior ankle support and court grip. Designed for serious players who need performance, comfort, and style on the court.', 'Leather, Air Cushion', 'Nike', 'Men', 4.8, 25, 'SPT-003-BSK'),
(6, 'Tennis Shoes', 'tennis-shoes', 68.75, 85.00, 'Court-specific tennis shoes', 'Specialized tennis shoes designed for court surfaces. Features lateral support, durable outsole, and breathable upper. Perfect for competitive and recreational play.', 'Synthetic, Rubber', 'Adidas', 'Unisex', 4.5, 32, 'SPT-004-TNS'),
(6, 'Walking Shoes', 'walking-shoes', 55.99, NULL, 'Comfortable walking shoes for daily use', 'Comfortable walking shoes with excellent arch support and cushioning. Perfect for daily walks, errands, or light exercise. Supportive design for long periods on your feet.', 'Mesh, Memory Foam', 'Skechers', 'Unisex', 4.4, 45, 'SPT-005-WLK'),
(6, 'Soccer Cleats', 'soccer-cleats', 88.50, 110.00, 'Professional soccer cleats', 'High-performance soccer cleats with studded outsole for excellent traction on grass. Lightweight design and superior ball control. Used by professional players.', 'Synthetic, Cleats', 'Puma', 'Unisex', 4.7, 28, 'SPT-006-SOC'),
(6, 'Trail Running Shoes', 'trail-running-shoes', 79.99, 100.00, 'Rugged trail running shoes', 'Durable trail running shoes designed for off-road terrain. Features aggressive tread pattern, protective toe cap, and waterproof construction. Conquer any trail with confidence.', 'Mesh, Vibram Sole', 'Salomon', 'Unisex', 4.6, 22, 'SPT-007-TRL');

-- Insert Products for Casual Shoes (7 products)
INSERT INTO products (category_id, name, slug, price, old_price, short_desc, full_desc, material, brand, gender, rating, stock, sku) VALUES
(7, 'Loafers', 'loafers', 65.00, 80.00, 'Classic leather loafers', 'Timeless leather loafers perfect for business casual or smart casual occasions. Slip-on design with comfortable fit. Versatile style that works with various outfits.', 'Genuine Leather', 'Bass', 'Men', 4.5, 38, 'CSL-001-LOF'),
(7, 'Espadrilles', 'espadrilles', 42.99, NULL, 'Comfortable canvas espadrilles', 'Classic canvas espadrilles with jute rope sole. Lightweight and breathable, perfect for summer casual wear. Timeless Mediterranean style that never goes out of fashion.', 'Canvas, Jute', 'Soludos', 'Unisex', 4.4, 50, 'CSL-002-ESP'),
(7, 'Boat Shoes', 'boat-shoes', 58.50, 72.00, 'Classic boat shoes with non-slip sole', 'Traditional boat shoes with non-marking rubber sole. Perfect for casual wear, boating, or preppy style. Durable construction and comfortable fit.', 'Leather, Rubber', 'Sperry', 'Unisex', 4.6, 40, 'CSL-003-BOT'),
(7, 'Moccasins', 'moccasins', 52.75, 65.00, 'Soft leather moccasins', 'Comfortable leather moccasins with soft sole. Perfect for casual indoor or outdoor wear. Classic design with modern comfort features.', 'Genuine Leather', 'Minnetonka', 'Unisex', 4.5, 45, 'CSL-004-MOC'),
(7, 'Slip-On Sneakers', 'slip-on-sneakers', 48.99, NULL, 'Convenient slip-on casual sneakers', 'Easy slip-on sneakers with elastic sides for convenience. Comfortable and stylish for everyday casual wear. No laces needed - just slip and go.', 'Canvas, Rubber', 'Vans', 'Unisex', 4.4, 55, 'CSL-005-SLP'),
(7, 'Driving Shoes', 'driving-shoes', 72.00, 90.00, 'Comfortable driving moccasins', 'Specialized driving shoes with flexible sole and comfortable fit. Perfect for long drives or casual wear. Features pebble-grain sole for better pedal grip.', 'Leather, Pebble Sole', 'Tod\'s', 'Men', 4.6, 30, 'CSL-006-DRV'),
(7, 'Casual Oxfords', 'casual-oxfords', 68.50, 85.00, 'Casual-style Oxford shoes', 'Relaxed Oxford shoes perfect for smart casual occasions. More comfortable than formal Oxfords while maintaining a polished look. Versatile and stylish.', 'Leather, Rubber Sole', 'Clarks', 'Men', 4.5, 35, 'CSL-007-OXF');

-- Get product IDs for images and variants (using variables would be better, but for simplicity, we'll use subqueries)
-- Note: In a real scenario, you'd want to use LAST_INSERT_ID() or get IDs programmatically

-- Insert Product Images (3 images per product, using Unsplash dynamic URLs)
-- For each product, we'll insert 3 images with the first one as main

-- Sneakers Images
INSERT INTO product_images (product_id, image_url, is_main) VALUES
(1, 'https://source.unsplash.com/featured/800x800/?white,sneakers', 1),
(1, 'https://source.unsplash.com/featured/800x800/?running,shoes', 0),
(1, 'https://source.unsplash.com/featured/800x800/?athletic,footwear', 0),
(2, 'https://source.unsplash.com/featured/800x800/?black,sneakers', 1),
(2, 'https://source.unsplash.com/featured/800x800/?athletic,shoes', 0),
(2, 'https://source.unsplash.com/featured/800x800/?sport,footwear', 0),
(3, 'https://source.unsplash.com/featured/800x800/?canvas,sneakers', 1),
(3, 'https://source.unsplash.com/featured/800x800/?casual,shoes', 0),
(3, 'https://source.unsplash.com/featured/800x800/?colorful,footwear', 0),
(4, 'https://source.unsplash.com/featured/800x800/?basketball,shoes', 1),
(4, 'https://source.unsplash.com/featured/800x800/?high-top,sneakers', 0),
(4, 'https://source.unsplash.com/featured/800x800/?sport,footwear', 0),
(5, 'https://source.unsplash.com/featured/800x800/?minimalist,shoes', 1),
(5, 'https://source.unsplash.com/featured/800x800/?running,footwear', 0),
(5, 'https://source.unsplash.com/featured/800x800/?lightweight,shoes', 0),
(6, 'https://source.unsplash.com/featured/800x800/?retro,sneakers', 1),
(6, 'https://source.unsplash.com/featured/800x800/?vintage,shoes', 0),
(6, 'https://source.unsplash.com/featured/800x800/?classic,footwear', 0),
(7, 'https://source.unsplash.com/featured/800x800/?eco,shoes', 1),
(7, 'https://source.unsplash.com/featured/800x800/?sustainable,footwear', 0),
(7, 'https://source.unsplash.com/featured/800x800/?recycled,shoes', 0);

-- Boots Images
INSERT INTO product_images (product_id, image_url, is_main) VALUES
(8, 'https://source.unsplash.com/featured/800x800/?leather,boots', 1),
(8, 'https://source.unsplash.com/featured/800x800/?ankle,boots', 0),
(8, 'https://source.unsplash.com/featured/800x800/?formal,boots', 0),
(9, 'https://source.unsplash.com/featured/800x800/?combat,boots', 1),
(9, 'https://source.unsplash.com/featured/800x800/?work,boots', 0),
(9, 'https://source.unsplash.com/featured/800x800/?steel-toe,boots', 0),
(10, 'https://source.unsplash.com/featured/800x800/?winter,boots', 1),
(10, 'https://source.unsplash.com/featured/800x800/?snow,boots', 0),
(10, 'https://source.unsplash.com/featured/800x800/?insulated,boots', 0),
(11, 'https://source.unsplash.com/featured/800x800/?fashion,boots', 1),
(11, 'https://source.unsplash.com/featured/800x800/?ankle,boots,women', 0),
(11, 'https://source.unsplash.com/featured/800x800/?heel,boots', 0),
(12, 'https://source.unsplash.com/featured/800x800/?hiking,boots', 1),
(12, 'https://source.unsplash.com/featured/800x800/?outdoor,boots', 0),
(12, 'https://source.unsplash.com/featured/800x800/?trail,boots', 0),
(13, 'https://source.unsplash.com/featured/800x800/?chelsea,boots', 1),
(13, 'https://source.unsplash.com/featured/800x800/?elastic,boots', 0),
(13, 'https://source.unsplash.com/featured/800x800/?classic,boots', 0),
(14, 'https://source.unsplash.com/featured/800x800/?cowboy,boots', 1),
(14, 'https://source.unsplash.com/featured/800x800/?western,boots', 0),
(14, 'https://source.unsplash.com/featured/800x800/?leather,boots', 0);

-- Sandals Images
INSERT INTO product_images (product_id, image_url, is_main) VALUES
(15, 'https://source.unsplash.com/featured/800x800/?sport,sandals', 1),
(15, 'https://source.unsplash.com/featured/800x800/?hiking,sandals', 0),
(15, 'https://source.unsplash.com/featured/800x800/?outdoor,sandals', 0),
(16, 'https://source.unsplash.com/featured/800x800/?leather,sandals', 1),
(16, 'https://source.unsplash.com/featured/800x800/?slide,sandals', 0),
(16, 'https://source.unsplash.com/featured/800x800/?casual,sandals', 0),
(17, 'https://source.unsplash.com/featured/800x800/?flip,flops', 1),
(17, 'https://source.unsplash.com/featured/800x800/?beach,sandals', 0),
(17, 'https://source.unsplash.com/featured/800x800/?rubber,sandals', 0),
(18, 'https://source.unsplash.com/featured/800x800/?gladiator,sandals', 1),
(18, 'https://source.unsplash.com/featured/800x800/?strappy,sandals', 0),
(18, 'https://source.unsplash.com/featured/800x800/?fashion,sandals', 0),
(19, 'https://source.unsplash.com/featured/800x800/?orthopedic,sandals', 1),
(19, 'https://source.unsplash.com/featured/800x800/?comfort,sandals', 0),
(19, 'https://source.unsplash.com/featured/800x800/?support,sandals', 0),
(20, 'https://source.unsplash.com/featured/800x800/?wedge,sandals', 1),
(20, 'https://source.unsplash.com/featured/800x800/?heel,sandals', 0),
(20, 'https://source.unsplash.com/featured/800x800/?fashion,sandals', 0),
(21, 'https://source.unsplash.com/featured/800x800/?water,sandals', 1),
(21, 'https://source.unsplash.com/featured/800x800/?aqua,sandals', 0),
(21, 'https://source.unsplash.com/featured/800x800/?sport,sandals', 0);

-- Formal Shoes Images
INSERT INTO product_images (product_id, image_url, is_main) VALUES
(22, 'https://source.unsplash.com/featured/800x800/?oxford,shoes', 1),
(22, 'https://source.unsplash.com/featured/800x800/?dress,shoes', 0),
(22, 'https://source.unsplash.com/featured/800x800/?formal,shoes', 0),
(23, 'https://source.unsplash.com/featured/800x800/?derby,shoes', 1),
(23, 'https://source.unsplash.com/featured/800x800/?brown,shoes', 0),
(23, 'https://source.unsplash.com/featured/800x800/?business,shoes', 0),
(24, 'https://source.unsplash.com/featured/800x800/?pumps,heels', 1),
(24, 'https://source.unsplash.com/featured/800x800/?women,heels', 0),
(24, 'https://source.unsplash.com/featured/800x800/?formal,heels', 0),
(25, 'https://source.unsplash.com/featured/800x800/?brogue,shoes', 1),
(25, 'https://source.unsplash.com/featured/800x800/?wingtip,shoes', 0),
(25, 'https://source.unsplash.com/featured/800x800/?dress,shoes', 0),
(26, 'https://source.unsplash.com/featured/800x800/?flats,women', 1),
(26, 'https://source.unsplash.com/featured/800x800/?formal,flats', 0),
(26, 'https://source.unsplash.com/featured/800x800/?office,shoes', 0),
(27, 'https://source.unsplash.com/featured/800x800/?monk,strap,shoes', 1),
(27, 'https://source.unsplash.com/featured/800x800/?buckle,shoes', 0),
(27, 'https://source.unsplash.com/featured/800x800/?dress,shoes', 0),
(28, 'https://source.unsplash.com/featured/800x800/?ankle,strap,heels', 1),
(28, 'https://source.unsplash.com/featured/800x800/?women,heels', 0),
(28, 'https://source.unsplash.com/featured/800x800/?formal,heels', 0);

-- Slippers Images
INSERT INTO product_images (product_id, image_url, is_main) VALUES
(29, 'https://source.unsplash.com/featured/800x800/?fuzzy,slippers', 1),
(29, 'https://source.unsplash.com/featured/800x800/?warm,slippers', 0),
(29, 'https://source.unsplash.com/featured/800x800/?house,slippers', 0),
(30, 'https://source.unsplash.com/featured/800x800/?memory,foam,slippers', 1),
(30, 'https://source.unsplash.com/featured/800x800/?comfort,slippers', 0),
(30, 'https://source.unsplash.com/featured/800x800/?cushion,slippers', 0),
(31, 'https://source.unsplash.com/featured/800x800/?moccasin,slippers', 1),
(31, 'https://source.unsplash.com/featured/800x800/?leather,slippers', 0),
(31, 'https://source.unsplash.com/featured/800x800/?indoor,slippers', 0),
(32, 'https://source.unsplash.com/featured/800x800/?open-toe,slippers', 1),
(32, 'https://source.unsplash.com/featured/800x800/?breathable,slippers', 0),
(32, 'https://source.unsplash.com/featured/800x800/?summer,slippers', 0),
(33, 'https://source.unsplash.com/featured/800x800/?hard-sole,slippers', 1),
(33, 'https://source.unsplash.com/featured/800x800/?outdoor,slippers', 0),
(33, 'https://source.unsplash.com/featured/800x800/?durable,slippers', 0),
(34, 'https://source.unsplash.com/featured/800x800/?bootie,slippers', 1),
(34, 'https://source.unsplash.com/featured/800x800/?ankle,slippers', 0),
(34, 'https://source.unsplash.com/featured/800x800/?warm,slippers', 0),
(35, 'https://source.unsplash.com/featured/800x800/?slide-on,slippers', 1),
(35, 'https://source.unsplash.com/featured/800x800/?backless,slippers', 0),
(35, 'https://source.unsplash.com/featured/800x800/?casual,slippers', 0);

-- Sports Shoes Images
INSERT INTO product_images (product_id, image_url, is_main) VALUES
(36, 'https://source.unsplash.com/featured/800x800/?running,shoes', 1),
(36, 'https://source.unsplash.com/featured/800x800/?athletic,shoes', 0),
(36, 'https://source.unsplash.com/featured/800x800/?sport,shoes', 0),
(37, 'https://source.unsplash.com/featured/800x800/?cross-training,shoes', 1),
(37, 'https://source.unsplash.com/featured/800x800/?gym,shoes', 0),
(37, 'https://source.unsplash.com/featured/800x800/?training,shoes', 0),
(38, 'https://source.unsplash.com/featured/800x800/?basketball,shoes', 1),
(38, 'https://source.unsplash.com/featured/800x800/?sport,shoes', 0),
(38, 'https://source.unsplash.com/featured/800x800/?athletic,shoes', 0),
(39, 'https://source.unsplash.com/featured/800x800/?tennis,shoes', 1),
(39, 'https://source.unsplash.com/featured/800x800/?court,shoes', 0),
(39, 'https://source.unsplash.com/featured/800x800/?sport,shoes', 0),
(40, 'https://source.unsplash.com/featured/800x800/?walking,shoes', 1),
(40, 'https://source.unsplash.com/featured/800x800/?comfort,shoes', 0),
(40, 'https://source.unsplash.com/featured/800x800/?casual,shoes', 0),
(41, 'https://source.unsplash.com/featured/800x800/?soccer,cleats', 1),
(41, 'https://source.unsplash.com/featured/800x800/?football,shoes', 0),
(41, 'https://source.unsplash.com/featured/800x800/?sport,shoes', 0),
(42, 'https://source.unsplash.com/featured/800x800/?trail,running,shoes', 1),
(42, 'https://source.unsplash.com/featured/800x800/?outdoor,shoes', 0),
(42, 'https://source.unsplash.com/featured/800x800/?hiking,shoes', 0);

-- Casual Shoes Images
INSERT INTO product_images (product_id, image_url, is_main) VALUES
(43, 'https://source.unsplash.com/featured/800x800/?loafers', 1),
(43, 'https://source.unsplash.com/featured/800x800/?casual,shoes', 0),
(43, 'https://source.unsplash.com/featured/800x800/?leather,shoes', 0),
(44, 'https://source.unsplash.com/featured/800x800/?espadrilles', 1),
(44, 'https://source.unsplash.com/featured/800x800/?canvas,shoes', 0),
(44, 'https://source.unsplash.com/featured/800x800/?summer,shoes', 0),
(45, 'https://source.unsplash.com/featured/800x800/?boat,shoes', 1),
(45, 'https://source.unsplash.com/featured/800x800/?casual,shoes', 0),
(45, 'https://source.unsplash.com/featured/800x800/?leather,shoes', 0),
(46, 'https://source.unsplash.com/featured/800x800/?moccasins', 1),
(46, 'https://source.unsplash.com/featured/800x800/?casual,shoes', 0),
(46, 'https://source.unsplash.com/featured/800x800/?comfort,shoes', 0),
(47, 'https://source.unsplash.com/featured/800x800/?slip-on,sneakers', 1),
(47, 'https://source.unsplash.com/featured/800x800/?casual,shoes', 0),
(47, 'https://source.unsplash.com/featured/800x800/?canvas,shoes', 0),
(48, 'https://source.unsplash.com/featured/800x800/?driving,shoes', 1),
(48, 'https://source.unsplash.com/featured/800x800/?casual,shoes', 0),
(48, 'https://source.unsplash.com/featured/800x800/?leather,shoes', 0),
(49, 'https://source.unsplash.com/featured/800x800/?casual,oxfords', 1),
(49, 'https://source.unsplash.com/featured/800x800/?business,casual,shoes', 0),
(49, 'https://source.unsplash.com/featured/800x800/?leather,shoes', 0);

-- Insert Product Variants (Size and Color combinations)
-- Each product gets at least 3 sizes and 2 colors = 6 variants minimum

-- Sneakers Variants (Products 1-7)
INSERT INTO product_variants (product_id, size, color, stock) VALUES
(1, '40', 'White', 8), (1, '41', 'White', 10), (1, '42', 'White', 8), (1, '43', 'White', 7), (1, '44', 'White', 9), (1, '45', 'White', 8),
(1, '40', 'Black', 5), (1, '41', 'Black', 6), (1, '42', 'Black', 5), (1, '43', 'Black', 4), (1, '44', 'Black', 6), (1, '45', 'Black', 5),
(2, '41', 'Black', 6), (2, '42', 'Black', 7), (2, '43', 'Black', 6), (2, '44', 'Black', 8), (2, '45', 'Black', 8),
(2, '41', 'Gray', 4), (2, '42', 'Gray', 5), (2, '43', 'Gray', 4), (2, '44', 'Gray', 5), (2, '45', 'Gray', 4),
(3, '38', 'Red', 10), (3, '39', 'Red', 12), (3, '40', 'Red', 10), (3, '41', 'Red', 11), (3, '42', 'Red', 9), (3, '43', 'Red', 8),
(3, '38', 'Blue', 8), (3, '39', 'Blue', 9), (3, '40', 'Blue', 8), (3, '41', 'Blue', 9), (3, '42', 'Blue', 7), (3, '43', 'Blue', 7),
(4, '42', 'Black', 4), (4, '43', 'Black', 5), (4, '44', 'Black', 5), (4, '45', 'Black', 6), (4, '46', 'Black', 5),
(4, '42', 'White', 3), (4, '43', 'White', 4), (4, '44', 'White', 4), (4, '45', 'White', 4), (4, '46', 'White', 3),
(5, '39', 'Gray', 7), (5, '40', 'Gray', 8), (5, '41', 'Gray', 7), (5, '42', 'Gray', 9), (5, '43', 'Gray', 9),
(5, '39', 'Black', 5), (5, '40', 'Black', 6), (5, '41', 'Black', 5), (5, '42', 'Black', 6), (5, '43', 'Black', 6),
(6, '40', 'Red', 8), (6, '41', 'Red', 9), (6, '42', 'Red', 8), (6, '43', 'Red', 10), (6, '44', 'Red', 10),
(6, '40', 'Blue', 6), (6, '41', 'Blue', 7), (6, '42', 'Blue', 6), (6, '43', 'Blue', 7), (6, '44', 'Blue', 7),
(7, '39', 'Green', 5), (7, '40', 'Green', 6), (7, '41', 'Green', 5), (7, '42', 'Green', 7), (7, '43', 'Green', 7),
(7, '39', 'Beige', 4), (7, '40', 'Beige', 5), (7, '41', 'Beige', 4), (7, '42', 'Beige', 5), (7, '43', 'Beige', 5);

-- Boots Variants (Products 8-14)
INSERT INTO product_variants (product_id, size, color, stock) VALUES
(8, '41', 'Brown', 5), (8, '42', 'Brown', 6), (8, '43', 'Brown', 5), (8, '44', 'Brown', 6), (8, '45', 'Brown', 6),
(8, '41', 'Black', 4), (8, '42', 'Black', 5), (8, '43', 'Black', 4), (8, '44', 'Black', 5), (8, '45', 'Black', 5),
(9, '42', 'Black', 3), (9, '43', 'Black', 4), (9, '44', 'Black', 4), (9, '45', 'Black', 5), (9, '46', 'Black', 4),
(9, '42', 'Brown', 2), (9, '43', 'Brown', 3), (9, '44', 'Brown', 3), (9, '45', 'Brown', 3), (9, '46', 'Brown', 2),
(10, '40', 'Black', 6), (10, '41', 'Black', 7), (10, '42', 'Black', 6), (10, '43', 'Black', 8), (10, '44', 'Black', 8),
(10, '40', 'Brown', 5), (10, '41', 'Brown', 6), (10, '42', 'Brown', 5), (10, '43', 'Brown', 6), (10, '44', 'Brown', 6),
(11, '37', 'Black', 7), (11, '38', 'Black', 8), (11, '39', 'Black', 7), (11, '40', 'Black', 10), (11, '41', 'Black', 10),
(11, '37', 'Brown', 5), (11, '38', 'Brown', 6), (11, '39', 'Brown', 5), (11, '40', 'Brown', 7), (11, '41', 'Brown', 7),
(12, '41', 'Brown', 3), (12, '42', 'Brown', 4), (12, '43', 'Brown', 3), (12, '44', 'Brown', 4), (12, '45', 'Brown', 4),
(12, '41', 'Gray', 2), (12, '42', 'Gray', 3), (12, '43', 'Gray', 2), (12, '44', 'Gray', 3), (12, '45', 'Gray', 3),
(13, '40', 'Brown', 5), (13, '41', 'Brown', 6), (13, '42', 'Brown', 5), (13, '43', 'Brown', 8), (13, '44', 'Brown', 8),
(13, '40', 'Black', 4), (13, '41', 'Black', 5), (13, '42', 'Black', 4), (13, '43', 'Black', 6), (13, '44', 'Black', 6),
(14, '40', 'Brown', 2), (14, '41', 'Brown', 3), (14, '42', 'Brown', 2), (14, '43', 'Brown', 4), (14, '44', 'Brown', 4),
(14, '40', 'Black', 2), (14, '41', 'Black', 2), (14, '42', 'Black', 2), (14, '43', 'Black', 3), (14, '44', 'Black', 3);

-- Sandals Variants (Products 15-21)
INSERT INTO product_variants (product_id, size, color, stock) VALUES
(15, '39', 'Black', 9), (15, '40', 'Black', 10), (15, '41', 'Black', 9), (15, '42', 'Black', 11), (15, '43', 'Black', 11), (15, '44', 'Black', 10),
(15, '39', 'Blue', 7), (15, '40', 'Blue', 8), (15, '41', 'Blue', 7), (15, '42', 'Blue', 8), (15, '43', 'Blue', 8), (15, '44', 'Blue', 7),
(16, '38', 'Brown', 8), (16, '39', 'Brown', 9), (16, '40', 'Brown', 8), (16, '41', 'Brown', 10), (16, '42', 'Brown', 10), (16, '43', 'Brown', 9),
(16, '38', 'Black', 6), (16, '39', 'Black', 7), (16, '40', 'Black', 6), (16, '41', 'Black', 8), (16, '42', 'Black', 8), (16, '43', 'Black', 7),
(17, '38', 'Blue', 15), (17, '39', 'Blue', 18), (17, '40', 'Blue', 15), (17, '41', 'Blue', 17), (17, '42', 'Blue', 17), (17, '43', 'Blue', 18),
(17, '38', 'Red', 12), (17, '39', 'Red', 14), (17, '40', 'Red', 12), (17, '41', 'Red', 15), (17, '42', 'Red', 15), (17, '43', 'Red', 14),
(18, '36', 'Black', 6), (18, '37', 'Black', 7), (18, '38', 'Black', 6), (18, '39', 'Black', 9), (18, '40', 'Black', 10),
(18, '36', 'Brown', 5), (18, '37', 'Brown', 6), (18, '38', 'Brown', 5), (18, '39', 'Brown', 7), (18, '40', 'Brown', 7),
(19, '39', 'Beige', 5), (19, '40', 'Beige', 6), (19, '41', 'Beige', 5), (19, '42', 'Beige', 7), (19, '43', 'Beige', 7),
(19, '39', 'Black', 4), (19, '40', 'Black', 5), (19, '41', 'Black', 4), (19, '42', 'Black', 5), (19, '43', 'Black', 5),
(20, '36', 'Black', 6), (20, '37', 'Black', 7), (20, '38', 'Black', 6), (20, '39', 'Black', 9), (20, '40', 'Black', 10),
(20, '36', 'Nude', 5), (20, '37', 'Nude', 6), (20, '38', 'Nude', 5), (20, '39', 'Nude', 7), (20, '40', 'Nude', 7),
(21, '40', 'Black', 7), (21, '41', 'Black', 8), (21, '42', 'Black', 7), (21, '43', 'Black', 9), (21, '44', 'Black', 9), (21, '45', 'Black', 8),
(21, '40', 'Blue', 6), (21, '41', 'Blue', 7), (21, '42', 'Blue', 6), (21, '43', 'Blue', 7), (21, '44', 'Blue', 7), (21, '45', 'Blue', 6);

-- Formal Shoes Variants (Products 22-28)
INSERT INTO product_variants (product_id, size, color, stock) VALUES
(22, '41', 'Black', 4), (22, '42', 'Black', 5), (22, '43', 'Black', 4), (22, '44', 'Black', 6), (22, '45', 'Black', 6),
(22, '41', 'Brown', 3), (22, '42', 'Brown', 4), (22, '43', 'Brown', 3), (22, '44', 'Brown', 4), (22, '45', 'Brown', 4),
(23, '40', 'Brown', 5), (23, '41', 'Brown', 6), (23, '42', 'Brown', 5), (23, '43', 'Brown', 7), (23, '44', 'Brown', 7),
(23, '40', 'Black', 4), (23, '41', 'Black', 5), (23, '42', 'Black', 4), (23, '43', 'Black', 5), (23, '44', 'Black', 5),
(24, '36', 'Black', 6), (24, '37', 'Black', 7), (24, '38', 'Black', 6), (24, '39', 'Black', 8), (24, '40', 'Black', 8),
(24, '36', 'Nude', 5), (24, '37', 'Nude', 6), (24, '38', 'Nude', 5), (24, '39', 'Nude', 6), (24, '40', 'Nude', 6),
(25, '41', 'Brown', 3), (25, '42', 'Brown', 4), (25, '43', 'Brown', 3), (25, '44', 'Brown', 5), (25, '45', 'Brown', 5),
(25, '41', 'Black', 3), (25, '42', 'Black', 3), (25, '43', 'Black', 3), (25, '44', 'Black', 4), (25, '45', 'Black', 4),
(26, '36', 'Black', 7), (26, '37', 'Black', 8), (26, '38', 'Black', 7), (26, '39', 'Black', 9), (26, '40', 'Black', 9),
(26, '36', 'Brown', 6), (26, '37', 'Brown', 7), (26, '38', 'Brown', 6), (26, '39', 'Brown', 7), (26, '40', 'Brown', 7),
(27, '41', 'Brown', 3), (27, '42', 'Brown', 4), (27, '43', 'Brown', 3), (27, '44', 'Brown', 5), (27, '45', 'Brown', 5),
(27, '41', 'Black', 3), (27, '42', 'Black', 3), (27, '43', 'Black', 3), (27, '44', 'Black', 4), (27, '45', 'Black', 4),
(28, '36', 'Black', 4), (28, '37', 'Black', 5), (28, '38', 'Black', 4), (28, '39', 'Black', 7), (28, '40', 'Black', 8),
(28, '36', 'Red', 3), (28, '37', 'Red', 4), (28, '38', 'Red', 3), (28, '39', 'Red', 5), (28, '40', 'Red', 5);

-- Slippers Variants (Products 29-35)
INSERT INTO product_variants (product_id, size, color, stock) VALUES
(29, '38', 'Gray', 10), (29, '39', 'Gray', 12), (29, '40', 'Gray', 10), (29, '41', 'Gray', 11), (29, '42', 'Gray', 11), (29, '43', 'Gray', 10),
(29, '38', 'Brown', 8), (29, '39', 'Brown', 9), (29, '40', 'Brown', 8), (29, '41', 'Brown', 9), (29, '42', 'Brown', 9), (29, '43', 'Brown', 8),
(30, '38', 'Beige', 8), (30, '39', 'Beige', 9), (30, '40', 'Beige', 8), (30, '41', 'Beige', 10), (30, '42', 'Beige', 10), (30, '43', 'Beige', 9),
(30, '38', 'Gray', 7), (30, '39', 'Gray', 8), (30, '40', 'Gray', 7), (30, '41', 'Gray', 8), (30, '42', 'Gray', 8), (30, '43', 'Gray', 7),
(31, '39', 'Brown', 7), (31, '40', 'Brown', 8), (31, '41', 'Brown', 7), (31, '42', 'Brown', 9), (31, '43', 'Brown', 9), (31, '44', 'Brown', 8),
(31, '39', 'Black', 6), (31, '40', 'Black', 7), (31, '41', 'Black', 6), (31, '42', 'Black', 7), (31, '43', 'Black', 7), (31, '44', 'Black', 6),
(32, '37', 'Blue', 12), (32, '38', 'Blue', 14), (32, '39', 'Blue', 12), (32, '40', 'Blue', 15), (32, '41', 'Blue', 17),
(32, '37', 'Pink', 10), (32, '38', 'Pink', 12), (32, '39', 'Pink', 10), (32, '40', 'Pink', 13), (32, '41', 'Pink', 13),
(33, '39', 'Gray', 7), (33, '40', 'Gray', 8), (33, '41', 'Gray', 7), (33, '42', 'Gray', 9), (33, '43', 'Gray', 9),
(33, '39', 'Brown', 6), (33, '40', 'Brown', 7), (33, '41', 'Brown', 6), (33, '42', 'Brown', 7), (33, '43', 'Brown', 7),
(34, '38', 'Gray', 9), (34, '39', 'Gray', 10), (34, '40', 'Gray', 9), (34, '41', 'Gray', 11), (34, '42', 'Gray', 11), (34, '43', 'Gray', 10),
(34, '38', 'Pink', 7), (34, '39', 'Pink', 8), (34, '40', 'Pink', 7), (34, '41', 'Pink', 9), (34, '42', 'Pink', 9), (34, '43', 'Pink', 8),
(35, '38', 'Beige', 11), (35, '39', 'Beige', 12), (35, '40', 'Beige', 11), (35, '41', 'Beige', 13), (35, '42', 'Beige', 13), (35, '43', 'Beige', 12),
(35, '38', 'Gray', 9), (35, '39', 'Gray', 10), (35, '40', 'Gray', 9), (35, '41', 'Gray', 11), (35, '42', 'Gray', 11), (35, '43', 'Gray', 10);

-- Sports Shoes Variants (Products 36-42)
INSERT INTO product_variants (product_id, size, color, stock) VALUES
(36, '40', 'White', 6), (36, '41', 'White', 7), (36, '42', 'White', 6), (36, '43', 'White', 8), (36, '44', 'White', 8),
(36, '40', 'Blue', 5), (36, '41', 'Blue', 6), (36, '42', 'Blue', 5), (36, '43', 'Blue', 6), (36, '44', 'Blue', 6),
(37, '40', 'Black', 5), (37, '41', 'Black', 6), (37, '42', 'Black', 5), (37, '43', 'Black', 7), (37, '44', 'Black', 7),
(37, '40', 'Red', 4), (37, '41', 'Red', 5), (37, '42', 'Red', 4), (37, '43', 'Red', 5), (37, '44', 'Red', 5),
(38, '42', 'Black', 4), (38, '43', 'Black', 5), (38, '44', 'Black', 5), (38, '45', 'Black', 6), (38, '46', 'Black', 6),
(38, '42', 'White', 3), (38, '43', 'White', 4), (38, '44', 'White', 4), (38, '45', 'White', 4), (38, '46', 'White', 4),
(39, '39', 'White', 5), (39, '40', 'White', 6), (39, '41', 'White', 5), (39, '42', 'White', 7), (39, '43', 'White', 7),
(39, '39', 'Blue', 4), (39, '40', 'Blue', 5), (39, '41', 'Blue', 4), (39, '42', 'Blue', 5), (39, '43', 'Blue', 5),
(40, '39', 'Gray', 7), (40, '40', 'Gray', 8), (40, '41', 'Gray', 7), (40, '42', 'Gray', 9), (40, '43', 'Gray', 9), (40, '44', 'Gray', 8),
(40, '39', 'Black', 6), (40, '40', 'Black', 7), (40, '41', 'Black', 6), (40, '42', 'Black', 7), (40, '43', 'Black', 7), (40, '44', 'Black', 6),
(41, '40', 'Black', 5), (41, '41', 'Black', 6), (41, '42', 'Black', 5), (41, '43', 'Black', 6), (41, '44', 'Black', 6), (41, '45', 'Black', 5),
(41, '40', 'White', 4), (41, '41', 'White', 5), (41, '42', 'White', 4), (41, '43', 'White', 5), (41, '44', 'White', 5), (41, '45', 'White', 4),
(42, '40', 'Black', 4), (42, '41', 'Black', 5), (42, '42', 'Black', 4), (42, '43', 'Black', 5), (42, '44', 'Black', 5),
(42, '40', 'Green', 3), (42, '41', 'Green', 4), (42, '42', 'Green', 3), (42, '43', 'Green', 4), (42, '44', 'Green', 4);

-- Casual Shoes Variants (Products 43-49)
INSERT INTO product_variants (product_id, size, color, stock) VALUES
(43, '40', 'Brown', 6), (43, '41', 'Brown', 7), (43, '42', 'Brown', 6), (43, '43', 'Brown', 8), (43, '44', 'Brown', 8), (43, '45', 'Brown', 7),
(43, '40', 'Black', 5), (43, '41', 'Black', 6), (43, '42', 'Black', 5), (43, '43', 'Black', 6), (43, '44', 'Black', 6), (43, '45', 'Black', 5),
(44, '38', 'Navy', 8), (44, '39', 'Navy', 9), (44, '40', 'Navy', 8), (44, '41', 'Navy', 10), (44, '42', 'Navy', 10), (44, '43', 'Navy', 9),
(44, '38', 'Red', 7), (44, '39', 'Red', 8), (44, '40', 'Red', 7), (44, '41', 'Red', 8), (44, '42', 'Red', 8), (44, '43', 'Red', 7),
(45, '40', 'Brown', 6), (45, '41', 'Brown', 7), (45, '42', 'Brown', 6), (45, '43', 'Brown', 8), (45, '44', 'Brown', 8), (45, '45', 'Brown', 7),
(45, '40', 'Navy', 5), (45, '41', 'Navy', 6), (45, '42', 'Navy', 5), (45, '43', 'Navy', 6), (45, '44', 'Navy', 6), (45, '45', 'Navy', 5),
(46, '39', 'Brown', 7), (46, '40', 'Brown', 8), (46, '41', 'Brown', 7), (46, '42', 'Brown', 9), (46, '43', 'Brown', 9), (46, '44', 'Brown', 8),
(46, '39', 'Black', 6), (46, '40', 'Black', 7), (46, '41', 'Black', 6), (46, '42', 'Black', 7), (46, '43', 'Black', 7), (46, '44', 'Black', 6),
(47, '38', 'Black', 9), (47, '39', 'Black', 10), (47, '40', 'Black', 9), (47, '41', 'Black', 11), (47, '42', 'Black', 11), (47, '43', 'Black', 10),
(47, '38', 'White', 8), (47, '39', 'White', 9), (47, '40', 'White', 8), (47, '41', 'White', 9), (47, '42', 'White', 9), (47, '43', 'White', 8),
(48, '40', 'Brown', 5), (48, '41', 'Brown', 6), (48, '42', 'Brown', 5), (48, '43', 'Brown', 7), (48, '44', 'Brown', 7),
(48, '40', 'Black', 4), (48, '41', 'Black', 5), (48, '42', 'Black', 4), (48, '43', 'Black', 5), (48, '44', 'Black', 5),
(49, '40', 'Brown', 6), (49, '41', 'Brown', 7), (49, '42', 'Brown', 6), (49, '43', 'Brown', 8), (49, '44', 'Brown', 8), (49, '45', 'Brown', 7),
(49, '40', 'Black', 5), (49, '41', 'Black', 6), (49, '42', 'Black', 5), (49, '43', 'Black', 6), (49, '44', 'Black', 6), (49, '45', 'Black', 5);

-- Insert Sample Reviews
INSERT INTO reviews (product_id, author, stars, comment, created_at) VALUES
(1, 'Ahmed Ali', 5, 'Excellent quality and very comfortable. Perfect for daily use!', '2024-01-15 10:30:00'),
(1, 'Sara Mohammad', 4, 'Good shoes, but the sizing runs a bit small. Otherwise great!', '2024-01-20 14:20:00'),
(2, 'Omar Hassan', 5, 'Best athletic shoes I\'ve ever owned. Highly recommended!', '2024-02-01 09:15:00'),
(8, 'Khalid Ibrahim', 4, 'Great boots, very durable. Perfect for work.', '2024-02-10 16:45:00'),
(15, 'Layla Ahmad', 5, 'Love these sandals! So comfortable for hiking.', '2024-02-15 11:30:00'),
(22, 'Yusuf Mahmoud', 5, 'Perfect formal shoes. Great quality and fit.', '2024-03-01 13:20:00'),
(29, 'Fatima Saleh', 4, 'Warm and cozy slippers. Perfect for winter.', '2024-03-05 10:00:00'),
(36, 'Hassan Ali', 5, 'Excellent running shoes. Great cushioning!', '2024-03-10 15:30:00'),
(43, 'Noor Abdullah', 4, 'Nice loafers, comfortable for all-day wear.', '2024-03-15 12:00:00');

-- Insert Admin User
-- Password: admin123 (hashed with password_hash)
USE hthae_store;

INSERT INTO users (username, email, password, full_name, phone, role) VALUES
('admin', 'admin@hthaestore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', '+962 6 123 4567', 'admin');

-- Password for admin: admin123
-- You can change it after first login

