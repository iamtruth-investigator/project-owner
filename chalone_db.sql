USE chalone_db;

CREATE TABLE admins(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), password VARCHAR(255));
INSERT INTO admins(username,password) VALUES('admin', '$2y$10$tDnKPUMOGC0DP8hDmv1s3Osv2frgKleBhMKBKKjJvEBq3YoSBvOSi');

CREATE TABLE customers(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), email VARCHAR(100), password VARCHAR(255));

CREATE TABLE packages(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(100), category VARCHAR(50), description TEXT, price DECIMAL(10,2));

CREATE TABLE bookings(id INT AUTO_INCREMENT PRIMARY KEY, customer_id INT, package_id INT, status VARCHAR(20));

CREATE TABLE payments(id INT AUTO_INCREMENT PRIMARY KEY, booking_id INT, amount DECIMAL(10,2), method VARCHAR(50), status VARCHAR(20));

INSERT INTO packages (title, category, description, price) VALUES
('Luxury Getaway', 'Luxury', 'Escape to exotic destinations with private transfers, 5-star stays and VIP treatment.', 50000.00),
('Elite Explorer', 'Luxury', 'For adventurers who crave class — curated experiences with first-class comfort.', 45000.00),
('Opulent Odyssey', 'Luxury', 'Tour the globe with ultra-luxury cruises, fine dining and bespoke cultural events.', 60000.00),
('Comfort Voyage', 'Midrange', 'Enjoy a balance of comfort and style with 4-star hotels and guided tours.', 25000.00),
('City Explorer', 'Midrange', 'Discover vibrant cities with expert guides and cozy boutique accommodations.', 20000.00),
('Cultural Journeys', 'Midrange', 'Immerse yourself in authentic local experiences with thoughtfully planned itineraries.', 22000.00),
('Smart Traveler', 'Budget', 'Affordable adventures with great value accommodations and local transport.', 10000.00),
('Explorer Essentials', 'Budget', 'Experience the must-see sights on a budget, with group tours and local guides.', 8000.00),
('Backpacker Special', 'Budget', 'Perfect for adventurous souls looking to explore on a shoestring.', 7000.00);

ALTER TABLE bookings ADD COLUMN name VARCHAR(100);
ALTER TABLE bookings ADD COLUMN email VARCHAR(100);
ALTER TABLE bookings ADD COLUMN phone VARCHAR(50);
ALTER TABLE bookings ADD COLUMN fromLoc VARCHAR(100);
ALTER TABLE bookings ADD COLUMN toLoc VARCHAR(100);
ALTER TABLE bookings ADD COLUMN startDate DATE;
ALTER TABLE bookings ADD COLUMN endDate DATE;
ALTER TABLE bookings ADD COLUMN total DECIMAL(10,2);
