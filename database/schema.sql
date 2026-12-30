-- Shukla Marble Art Database
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
CREATE DATABASE IF NOT EXISTS shukla_marble CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shukla_marble;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(160) NOT NULL UNIQUE,
  parent_id INT NULL,
  description TEXT NULL,
  meta_title VARCHAR(255) NULL,
  meta_description TEXT NULL,
  image VARCHAR(255) NULL,
  sort_order INT DEFAULT 0,
  status TINYINT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(270) NOT NULL UNIQUE,
  short_desc TEXT NULL,
  description TEXT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  sale_price DECIMAL(12,2) NULL,
  sku VARCHAR(80) NULL,
  image VARCHAR(255) NULL,
  gallery TEXT NULL,
  height VARCHAR(80) NULL,
  material VARCHAR(120) DEFAULT 'White Marble',
  is_featured TINYINT DEFAULT 0,
  status TINYINT DEFAULT 1,
  meta_title VARCHAR(255) NULL,
  meta_description TEXT NULL,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NULL,
  name VARCHAR(150) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  email VARCHAR(150) NULL,
  city VARCHAR(120) NULL,
  message TEXT NULL,
  product_name VARCHAR(255) NULL,
  product_price DECIMAL(12,2) NULL,
  source VARCHAR(80) DEFAULT 'product',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE pages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(210) NOT NULL UNIQUE,
  content LONGTEXT NULL,
  status TINYINT DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO admins (name, email, password) VALUES ('Admin', 'admin@shuklamarbleart.com', '$2y$10$SpX1tFvlF.1Gl.i9b7M5huB1yb7NjQLnCGZrlsWkBCNOUtlSupVCO');
INSERT INTO settings (setting_key, setting_value) VALUES ('site_name', 'Shukla Marble Art');
INSERT INTO settings (setting_key, setting_value) VALUES ('tagline', 'Handcrafted Marble Statues from Rajasthan');
INSERT INTO settings (setting_key, setting_value) VALUES ('phone', '+91-9413437108');
INSERT INTO settings (setting_key, setting_value) VALUES ('whatsapp', '919413437108');
INSERT INTO settings (setting_key, setting_value) VALUES ('email', 'info@shuklamarbleart.com');
INSERT INTO settings (setting_key, setting_value) VALUES ('address', 'Near Sarheta Mod (Turn), Delhi-Alwar Road, Ramgarh, Alwar, Rajasthan-301026');
INSERT INTO settings (setting_key, setting_value) VALUES ('opening_hours', '9:00 AM to 6:00 PM');
INSERT INTO settings (setting_key, setting_value) VALUES ('about_short', 'Distinguished manufacturer of intricately carved marble statues of Hindu gods and goddesses from Alwar, Rajasthan.');
INSERT INTO settings (setting_key, setting_value) VALUES ('about_full', 'We are a distinguished manufacturer and exporter of intricately carved marble and stone statues that breathe life into the divine pantheon of Hindu gods and goddesses. We are experts in designing and manufacturing statues of Marble Moorti, Ram Darbar, Radha Krishna, Hanuman, Ganesha, Sai Baba, Durga Maa, Shiv Parvati, and Panchmukhi Hanuman. With a rich legacy of artistry and craftsmanship, we have been dedicated to sculpting exquisite pieces of art that encapsulate the spiritual essence of Indian culture for generations. We are located in Ramgarh (near railway station), Alwar (Rajasthan).');
INSERT INTO settings (setting_key, setting_value) VALUES ('facebook', '');
INSERT INTO settings (setting_key, setting_value) VALUES ('instagram', '');
INSERT INTO settings (setting_key, setting_value) VALUES ('youtube', '');
INSERT INTO settings (setting_key, setting_value) VALUES ('google_maps', 'https://www.google.com/maps/search/?api=1&query=Shukla+Marble+Art+Near+Sarheta+Mod+Delhi-Alwar+Road+Ramgarh+Alwar+Rajasthan+301026');
INSERT INTO settings (setting_key, setting_value) VALUES ('currency_symbol', '₹');
INSERT INTO settings (setting_key, setting_value) VALUES ('public_base_url', 'https://shuklamarbleart.com');
INSERT INTO settings (setting_key, setting_value) VALUES ('seo_home_title', 'Shukla Marble Art | Buy Marble Statue & Murti Online from Alwar, Rajasthan');
INSERT INTO settings (setting_key, setting_value) VALUES ('seo_home_description', 'Buy handcrafted marble statues online from Shukla Marble Art, Alwar. Ganesh, Hanuman, Durga Mata, Ram Darbar, Shiv Parvati & custom Makrana marble murtis. Order on WhatsApp.');
INSERT INTO settings (setting_key, setting_value) VALUES ('seo_default_keywords', 'marble statue, marble murti, ganesh marble statue, hanuman marble murti, durga mata statue, custom marble statue Alwar, Shukla Marble Art');
INSERT INTO settings (setting_key, setting_value) VALUES ('google_site_verification', '');
INSERT INTO settings (setting_key, setting_value) VALUES ('google_analytics_id', '');
INSERT INTO settings (setting_key, setting_value) VALUES ('google_tag_manager_id', '');
INSERT INTO settings (setting_key, setting_value) VALUES ('custom_head_code', '');
INSERT INTO settings (setting_key, setting_value) VALUES ('hero_eyebrow', 'Marble Statue Manufacturer · Alwar, Rajasthan');
INSERT INTO settings (setting_key, setting_value) VALUES ('hero_text', 'Buy authentic Makrana marble statues online — Ganesh, Hanuman, Durga Mata, Ram Darbar & custom murtis. Direct WhatsApp ordering from our Ramgarh workshop.');
INSERT INTO settings (setting_key, setting_value) VALUES ('business_city', 'Alwar');
INSERT INTO settings (setting_key, setting_value) VALUES ('business_state', 'Rajasthan');
INSERT INTO settings (setting_key, setting_value) VALUES ('business_pincode', '301026');
INSERT INTO settings (setting_key, setting_value) VALUES ('business_lat', '27.577764');
INSERT INTO settings (setting_key, setting_value) VALUES ('business_lng', '76.80349');
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (1, 'Hindu God Statue', 'hindu-god-statue', NULL, 1, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (2, 'Personalised Statues', 'personalised-statues', NULL, 2, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (3, 'Leader Statues', 'leader-statues', NULL, 3, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (4, 'Home Decor', 'home-decor', NULL, 4, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (5, 'Spiritual Gurus', 'spiritual-gurus', NULL, 5, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (10, 'Bhairav Ji', 'bhairav-ji', 1, 10, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (11, 'Durga Mata', 'durga-mata', 1, 11, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (12, 'Ganesh Ji', 'ganesh-ji', 1, 12, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (13, 'Hanuman Ji', 'hanuman-ji', 1, 13, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (14, 'Khatu Shyam Ji', 'khatu-shyam-ji', 1, 14, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (15, 'Krishna Bhagvan', 'krishna-bhagvan', 1, 15, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (16, 'Mata Lakshmi', 'mata-lakshmi', 1, 16, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (17, 'Saraswati Mata', 'saraswati-mata', 1, 17, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (18, 'Ram Darbar', 'ram-darbar', 1, 18, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (19, 'Shiv Parvati', 'shiv-parvati', 1, 19, 1);
INSERT INTO categories (id, name, slug, parent_id, sort_order, status) VALUES (20, 'Vishnu Ji', 'vishnu-ji', 1, 20, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (1, 10, '2 ft Bhairav Ji Idol on elevated platform', '2-ft-bhairav-ji-idol-on-elevated-platform-1', 'Presenting the majestic and awe-inspiring Black Bhairav ​​Ji
idol, which is exquisitely crafted as ..', 'Presenting the majestic and awe-inspiring Black Bhairav ​​Ji
idol, which is exquisitely crafted as ..', 18000.0, '2-ft-bhairav-ji-idol-on-elevated-platform-5893a276.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (2, 10, '3 ft Kaal Bhairav Statue in Pink Dress', '3-ft-kaal-bhairav-statue-in-pink-dress-2', 'Embrace the majestic aura of Bhairav Ji with this captivating black statue. Standing regally on a pl..', 'Embrace the majestic aura of Bhairav Ji with this captivating black statue. Standing regally on a pl..', 30000.0, '3-ft-kaal-bhairav-statue-in-pink-dress-a598d6e3.jpeg', 'White Marble', 1, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (3, 10, '3.5 Fit Kal Bhairav JI Statue', '3-5-fit-kal-bhairav-ji-statue-3', 'Capture the fierce yet divine presence of Bhairav Ji with our striking black statue, expertly crafte..', 'Capture the fierce yet divine presence of Bhairav Ji with our striking black statue, expertly crafte..', 65000.0, '3-5-fit-kal-bhairav-ji-statue-94552cde.jpg', 'White Marble', 1, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (4, 10, 'Black Kal Bhairav Murti in Black Marble 2 feet', 'black-kal-bhairav-murti-in-black-marble-2-feet-4', 'This meticulously crafted 2-feet Black Kal Bhairav Murti in black marble showcases Lord Bhairav in a..', 'This meticulously crafted 2-feet Black Kal Bhairav Murti in black marble showcases Lord Bhairav in a..', 24000.0, 'black-kal-bhairav-murti-in-black-marble-2-feet-eba87f38.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (5, 11, 'Durga Mata on  brown Lion', 'durga-mata-on-brown-lion-5', 'An exquisite Durga Mata statue, elegantly seated upon a majestic painted brown lion. This divine scu..', 'An exquisite Durga Mata statue, elegantly seated upon a majestic painted brown lion. This divine scu..', 35000.0, 'durga-mata-on-brown-lion-a7e92b7c.webp', 'White Marble', 1, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (6, 11, '2.5 fit  White decorated Durga mata', '2-5-fit-white-decorated-durga-mata-6', 'Introducing the resplendent Goddess Durga Statue, a masterpiece of divine craftsmanship crafted from..', 'Introducing the resplendent Goddess Durga Statue, a masterpiece of divine craftsmanship crafted from..', 32000.0, '2-5-fit-white-decorated-durga-mata-1eee5f78.jpg', 'White Marble', 1, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (7, 11, '3 Ft Durga Mata', '3-ft-durga-mata-7', 'Elevate your sacred space with the divine presence of our 4
ft Asta Bhuja Goddess Durga Mata Statue..', 'Elevate your sacred space with the divine presence of our 4
ft Asta Bhuja Goddess Durga Mata Statue..', 45000.0, '3-ft-durga-mata-576bd182.jpg', 'White Marble', 1, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (8, 11, '4 ft Goddess Durga Mata Statue', '4-ft-goddess-durga-mata-statue-8', 'Elevate your sacred space with the divine presence of
our 4 ft Asta Bhuja Goddess Durga Mata Statue..', 'Elevate your sacred space with the divine presence of
our 4 ft Asta Bhuja Goddess Durga Mata Statue..', 85000.0, '4-ft-goddess-durga-mata-statue-95059c8f.jpg', 'White Marble', 1, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (9, 12, '1.5 feet Lord Ganesh marble idol Beauty & Elegance', '1-5-feet-lord-ganesh-marble-idol-beauty-elegance-9', 'Introducing our stunning Lord Ganesh marble idol, standing tall at a height of 3.5 feet and seated g..', 'Introducing our stunning Lord Ganesh marble idol, standing tall at a height of 3.5 feet and seated g..', 18000.0, '1-5-feet-lord-ganesh-marble-idol-beauty-elegance-274d375e.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (10, 12, '2 Feet Sitting Lord Ganesh Idol of White Marble 3 ft height', '2-feet-sitting-lord-ganesh-idol-of-white-marble-3-ft-height-10', 'Our magnificent Lord Ganesh marble idol, height of 3 feet and seated upon a grand platform supported..', 'Our magnificent Lord Ganesh marble idol, height of 3 feet and seated upon a grand platform supported..', 25000.0, '2-feet-sitting-lord-ganesh-idol-of-white-marble-3-ft-height-696b409c.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (11, 12, '2 Ft Ganesh Ji Statue', '2-ft-ganesh-ji-statue-11', 'Ganesh Ji Statue..', 'Ganesh Ji Statue..', 28000.0, '2-ft-ganesh-ji-statue-f0edb5cf.jpg', 'White Marble', 1, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (12, 12, '3 ft Sitting Ganesh ji white marble Laddu at his trunk', '3-ft-sitting-ganesh-ji-white-marble-laddu-at-his-trunk-12', 'Introducing our exquisite Lord Ganesh idol, handcrafted from pure white marble and standing proudly ..', 'Introducing our exquisite Lord Ganesh idol, handcrafted from pure white marble and standing proudly ..', 31000.0, '3-ft-sitting-ganesh-ji-white-marble-laddu-at-his-trunk-f9073b0f.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (13, 12, '3.5 Ft White Marble Lord Ganesh Idol Wearing Pagadi', '3-5-ft-white-marble-lord-ganesh-idol-wearing-pagadi-13', 'Presenting our exquisite 3.5-foot white marble Lord Ganesh idol, seated comfortably on a lavishly de..', 'Presenting our exquisite 3.5-foot white marble Lord Ganesh idol, seated comfortably on a lavishly de..', 55000.0, '3-5-ft-white-marble-lord-ganesh-idol-wearing-pagadi-119424d1.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (14, 13, '2 feet white and Golden Hanuman Ji Murti Sitting Position', '2-feet-white-and-golden-hanuman-ji-murti-sitting-position-14', 'This Cute Lord Hanuman idol, crafted from pure white marble, is a masterpiece of divine artistry. Ha..', 'This Cute Lord Hanuman idol, crafted from pure white marble, is a masterpiece of divine artistry. Ha..', 22000.0, '2-feet-white-and-golden-hanuman-ji-murti-sitting-position-f42ee50e.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (15, 13, '2.5 Feet White Marble Idol of Lord Hanuman in Padmasan Pose', '2-5-feet-white-marble-idol-of-lord-hanuman-in-padmasan-pose-15', 'Behold the serene beauty of our White Marble Idol of Lord Hanuman, depicted in a divine posture that..', 'Behold the serene beauty of our White Marble Idol of Lord Hanuman, depicted in a divine posture that..', 39000.0, '2-5-feet-white-marble-idol-of-lord-hanuman-in-padmasan-pose-3dc5dad4.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (16, 13, '2.5 Feet White Marble Panchmukhi Lord Hanuman idol', '2-5-feet-white-marble-panchmukhi-lord-hanuman-idol-16', 'This magnificent Panchmukhi Lord Hanuman idol is a stunning representation of divine strength and pr..', 'This magnificent Panchmukhi Lord Hanuman idol is a stunning representation of divine strength and pr..', 75000.0, '2-5-feet-white-marble-panchmukhi-lord-hanuman-idol-73c88b14.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (17, 13, '3.5 ft White Marble Idol of Lord Hanuman with Golden Gada', '3-5-ft-white-marble-idol-of-lord-hanuman-with-golden-gada-17', 'This magnificent Lord Hanuman idol is meticulously crafted from pure white marble. Hanuman ji stands..', 'This magnificent Lord Hanuman idol is meticulously crafted from pure white marble. Hanuman ji stands..', 35000.0, '3-5-ft-white-marble-idol-of-lord-hanuman-with-golden-gada-aea9c85b.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (18, 13, '4 feet Hanuman Ji Murti Standing Position', '4-feet-hanuman-ji-murti-standing-position-18', 'This stunning Lord Hanuman idol is expertly crafted from pristine white marble. Hanuman ji stands wi..', 'This stunning Lord Hanuman idol is expertly crafted from pristine white marble. Hanuman ji stands wi..', 61000.0, '4-feet-hanuman-ji-murti-standing-position-c1e6c65c.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (19, 14, '15 inch Half Bust Statue of Khatu Shyam JI', '15-inch-half-bust-statue-of-khatu-shyam-ji-19', 'Buy 3 Ft Half Bust Statue of Khatu Shyam JI..', 'Buy 3 Ft Half Bust Statue of Khatu Shyam JI..', 15000.0, '15-inch-half-bust-statue-of-khatu-shyam-ji-0d411db5.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (20, 14, '2 Ft Half Bust Statue of Khatu Shyam JI', '2-ft-half-bust-statue-of-khatu-shyam-ji-20', '4 Ft Half Bust Statue of Khatu Shyam JI..', '4 Ft Half Bust Statue of Khatu Shyam JI..', 25000.0, '2-ft-half-bust-statue-of-khatu-shyam-ji-37ed892f.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (21, 14, '3 Ft Half Bust Statue of Khatu Shyam JI', '3-ft-half-bust-statue-of-khatu-shyam-ji-21', '3 Fit Statue of Khatu Shyam JI..', '3 Fit Statue of Khatu Shyam JI..', 25000.0, '3-ft-half-bust-statue-of-khatu-shyam-ji-39ffef69.jpeg', 'White Marble', 1, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (22, 15, '2 Ft Cute Bhagwan Shri Krishna Murti with Cow', '2-ft-cute-bhagwan-shri-krishna-murti-with-cow-22', 'Capture the divine essence of Lord Krishna with this exquisitely crafted murti. The idol portrays Lo..', 'Capture the divine essence of Lord Krishna with this exquisitely crafted murti. The idol portrays Lo..', 24000.0, '2-ft-cute-bhagwan-shri-krishna-murti-with-cow-a02c6198.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (23, 15, '4 Feet White Marble Lord Krishna idol/ Murti/ Statue/ with Peacock', '4-feet-white-marble-lord-krishna-idol-murti-statue-with-peacock-23', 'Introducing the exquisite Bhagwan Shri Krishna Murti, a beautifully crafted idol that captures the d..', 'Introducing the exquisite Bhagwan Shri Krishna Murti, a beautifully crafted idol that captures the d..', 55000.0, '4-feet-white-marble-lord-krishna-idol-murti-statue-with-peac-8bbd4cb3.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (24, 16, 'Feet Lakshmi Marble Statue Sitting on Lotus', 'feet-lakshmi-marble-statue-sitting-on-lotus-24', 'Buy the 5 Feet Lakshmi Marble Statue Sitting on the Lotus, the elephant is also carved..', 'Buy the 5 Feet Lakshmi Marble Statue Sitting on the Lotus, the elephant is also carved..', 24000.0, 'feet-lakshmi-marble-statue-sitting-on-lotus-d4a6703f.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (25, 16, 'Goddess Lakshmi with Elephant statue of 2 feet', 'goddess-lakshmi-with-elephant-statue-of-2-feet-25', 'Goddess Lakshmi with Elephant
statue of 2 feet..', 'Goddess Lakshmi with Elephant
statue of 2 feet..', 25000.0, 'goddess-lakshmi-with-elephant-statue-of-2-feet-819e3192.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (26, 16, 'Lakshmi ji with Elephant statue of 2 feet', 'lakshmi-ji-with-elephant-statue-of-2-feet-26', 'Lakshmi ji with Elephant statue of
2 feet..', 'Lakshmi ji with Elephant statue of
2 feet..', 25000.0, 'lakshmi-ji-with-elephant-statue-of-2-feet-be546095.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (27, 16, 'Lakshmi with Owl statue of 2 feet Marble', 'lakshmi-with-owl-statue-of-2-feet-marble-27', 'Lakshmi with Owl statue of 2 feet
Marble..', 'Lakshmi with Owl statue of 2 feet
Marble..', 25000.0, 'lakshmi-with-owl-statue-of-2-feet-marble-ea93290d.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (28, 17, 'Goddess Saraswati Murti', 'goddess-saraswati-murti-28', 'Made from white marble Goddess
Saraswati Murti at best price..', 'Made from white marble Goddess
Saraswati Murti at best price..', 25000.0, 'goddess-saraswati-murti-687030ad.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (29, 17, 'Maa Saraswati Idol Online', 'maa-saraswati-idol-online-29', 'Shop Goddess Saraswati Idol Indian Hindu goddess online from best makers of statues i..', 'Shop Goddess Saraswati Idol Indian Hindu goddess online from best makers of statues i..', 27000.0, 'maa-saraswati-idol-online-6a872b58.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (30, 17, 'Marble Saraswati Statue online', 'marble-saraswati-statue-online-30', 'Made from Makarana Marble
Saraswati Statue in Alwar, Rajasthan available for buying online directly..', 'Made from Makarana Marble
Saraswati Statue in Alwar, Rajasthan available for buying online directly..', 26000.0, 'marble-saraswati-statue-online-2df92302.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (31, 17, 'Mata Saraswati Murti online', 'mata-saraswati-murti-online-31', 'Buy Mata
Saraswati Murti online  from manufacturers in Rajasthan ..', 'Buy Mata
Saraswati Murti online  from manufacturers in Rajasthan ..', 25000.0, 'mata-saraswati-murti-online-d0221228.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (32, 17, 'Saraswati Murti Marble ( Sangmarmar )', 'saraswati-murti-marble-sangmarmar-32', 'Buy Online from the manufacturer in Rajasthan the best Saraswati Murti Marble ( Sangmarmar ) ..', 'Buy Online from the manufacturer in Rajasthan the best Saraswati Murti Marble ( Sangmarmar ) ..', 25000.0, 'saraswati-murti-marble-sangmarmar-51c93cad.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (33, 17, 'White marble Sarasvati statue', 'white-marble-sarasvati-statue-33', 'Buy Online directly from the manufacturer in Rajasthan Best quality White marble Sarasvati statue ma..', 'Buy Online directly from the manufacturer in Rajasthan Best quality White marble Sarasvati statue ma..', 25000.0, 'white-marble-sarasvati-statue-dc6ff216.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (34, 18, '3 Ft Ram Darbar Marble Murti', '3-ft-ram-darbar-marble-murti-34', 'Ram Darbar Marble Murti..', 'Ram Darbar Marble Murti..', 75000.0, '3-ft-ram-darbar-marble-murti-e61ef683.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (35, 19, 'Colorful Shiv Parvati Marble Statue (Murti) of 2 feet', 'colorful-shiv-parvati-marble-statue-murti-of-2-feet-35', 'This stunning Shiv Parvati Statue, crafted from high-quality Makrana marble in Rajasthan, captures t..', 'This stunning Shiv Parvati Statue, crafted from high-quality Makrana marble in Rajasthan, captures t..', 20000.0, 'colorful-shiv-parvati-marble-statue-murti-of-2-feet-a3935be2.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (36, 19, 'Shiv Parivar Statue Makarana Marble Rajasthan (3 feet)', 'shiv-parivar-statue-makarana-marble-rajasthan-3-feet-36', 'Shiv Parvati Marble Statue (3 Feet) with Complete Shiv ParivarElevate your space with the divine Shi..', 'Shiv Parvati Marble Statue (3 Feet) with Complete Shiv ParivarElevate your space with the divine Shi..', 25000.0, 'shiv-parivar-statue-makarana-marble-rajasthan-3-feet-b7fe8f1c.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (37, 19, 'Shiv Parvati Marble Murti 2 Feet Height', 'shiv-parvati-marble-murti-2-feet-height-37', 'This beautifully crafted 2-feet marble statue captures Lord Shiva and Goddess Parvati seated gracefu..', 'This beautifully crafted 2-feet marble statue captures Lord Shiva and Goddess Parvati seated gracefu..', 25000.0, 'shiv-parvati-marble-murti-2-feet-height-fe18aeae.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (38, 19, '3 Feet Shiv Parvati Marble Statue', '3-feet-shiv-parvati-marble-statue-38', 'This set of Shiv Parvati Independent Marble Statues brings the powerful and serene presence of Lord ..', 'This set of Shiv Parvati Independent Marble Statues brings the powerful and serene presence of Lord ..', 30000.0, '3-feet-shiv-parvati-marble-statue-e987b191.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (39, 19, 'Shiv and Parvati Marble Statues – Standing Together Casually (3 Feet)', 'shiv-and-parvati-marble-statues-standing-together-casually-3-feet-39', 'This is a beautiful set of Shiv and Parvati Marble Statues, crafted in creamy brown and white shades..', 'This is a beautiful set of Shiv and Parvati Marble Statues, crafted in creamy brown and white shades..', 25000.0, 'shiv-and-parvati-marble-statues-standing-together-casually-3-6763ac7d.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (40, 19, '2 Feet Shiv Parvati Parivar Murti in White Marble', '2-feet-shiv-parvati-parivar-murti-in-white-marble-40', 'Shiv Parvati Marble Statue with Divine Family – 2 FeetThis exquisite Shiv Parvati Marble Statue beau..', 'Shiv Parvati Marble Statue with Divine Family – 2 FeetThis exquisite Shiv Parvati Marble Statue beau..', 25000.0, '2-feet-shiv-parvati-parivar-murti-in-white-marble-16884b6c.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (41, 20, '3 Feet Statue of Standing Lord Vishnu in Divine', '3-feet-statue-of-standing-lord-vishnu-in-divine-41', 'Lord Vishnu, standing majestically on a stunning platform adorned with intricate golden and red embe..', 'Lord Vishnu, standing majestically on a stunning platform adorned with intricate golden and red embe..', 35500.0, '3-feet-statue-of-standing-lord-vishnu-in-divine-ddc9e3f9.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (42, 2, '3D Statue of an Elderly Woman', '3d-statue-of-an-elderly-woman-42', 'Our exquisite 3D Statue of an Elderly Woman captures the grace and beauty of age with meticulous det..', 'Our exquisite 3D Statue of an Elderly Woman captures the grace and beauty of age with meticulous det..', 25000.0, '3d-statue-of-an-elderly-woman-ff8ec273.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (43, 2, 'Statue of Father or Grand Father', 'statue-of-father-or-grand-father-43', 'Our remarkable 3D Statue of an Elderly Gentleman captures the timeless elegance and wisdom of age. T..', 'Our remarkable 3D Statue of an Elderly Gentleman captures the timeless elegance and wisdom of age. T..', 25000.0, 'statue-of-father-or-grand-father-5f03a890.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (44, 2, 'Staute of Army Personal', 'staute-of-army-personal-44', 'One-of-a-kind Army Personnel Statue, meticulously crafted by our skilled team to honor the brave men..', 'One-of-a-kind Army Personnel Statue, meticulously crafted by our skilled team to honor the brave men..', 25000.0, 'staute-of-army-personal-bd1e02ab.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (45, 3, '2 Ft Marble Ambedkar Ji Murti', '2-ft-marble-ambedkar-ji-murti-45', 'B. R. Ambedkar was popularly known as Babasaheb Ambedkar and everyone knows that he was one of the a..', 'B. R. Ambedkar was popularly known as Babasaheb Ambedkar and everyone knows that he was one of the a..', 25000.0, '2-ft-marble-ambedkar-ji-murti-9d055b42.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (46, 4, 'feet Cow and Calf White Marble Statue', 'feet-cow-and-calf-white-marble-statue-46', 'Our Cow and Calf Marble Statue, a tender depiction of maternal love and care crafted from pure white..', 'Our Cow and Calf Marble Statue, a tender depiction of maternal love and care crafted from pure white..', 18000.0, 'feet-cow-and-calf-white-marble-statue-0d492612.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (47, 5, '2Feet Sant Swami Narayan White Marble Satute', '2feet-sant-swami-narayan-white-marble-satute-47', 'Stunning white marble idol capturing the divine essence of Sant Swami Narayan. This intricately craf..', 'Stunning white marble idol capturing the divine essence of Sant Swami Narayan. This intricately craf..', 25000.0, '2feet-sant-swami-narayan-white-marble-satute-b4261973.jpeg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (48, 5, '3 Feet Sant Ravidas Statue (Murti) Marble', '3-feet-sant-ravidas-statue-murti-marble-48', 'White marble idol featuring Sant Ravidas in a serene posture. This finely crafted piece depicts Sant..', 'White marble idol featuring Sant Ravidas in a serene posture. This finely crafted piece depicts Sant..', 65000.0, '3-feet-sant-ravidas-statue-murti-marble-18968073.jpg', 'White Marble', 0, 1);
INSERT INTO products (id, category_id, name, slug, short_desc, description, price, image, material, is_featured, status) VALUES (49, 5, '3 Ft Marble Gajanan Maharaj Murti', '3-ft-marble-gajanan-maharaj-murti-49', 'Marble Gajanand maharaj statue. Shri Statue Mart is one of the leading Manufacturers and Suppliers o..', 'Marble Gajanand maharaj statue. Shri Statue Mart is one of the leading Manufacturers and Suppliers o..', 65000.0, '3-ft-marble-gajanan-maharaj-murti-de7a03a1.jpg', 'White Marble', 0, 1);
SET FOREIGN_KEY_CHECKS=1;