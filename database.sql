-- Travel Platform Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS travel_platform;
USE travel_platform;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Destinations table
CREATE TABLE destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    country VARCHAR(100),
    city VARCHAR(100),
    type ENUM('Beach', 'City', 'Island', 'Mountain', 'Forest', 'Desert') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    duration INT NOT NULL,
    image_url VARCHAR(255),
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_reviews INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Trips table (user bookings)
CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destination_id INT NOT NULL,
    destination VARCHAR(100) NOT NULL,
    departure_date DATE NOT NULL,
    return_date DATE NOT NULL,
    duration INT NOT NULL,
    travelers INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('Confirmed', 'Pending', 'Cancelled') DEFAULT 'Pending',
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);

-- Saved destinations (user wishlist)
CREATE TABLE saved_destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destination_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);

-- Blog posts table
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    excerpt TEXT,
    content LONGTEXT NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    image_url VARCHAR(255),
    read_time INT DEFAULT 5,
    views INT DEFAULT 0,
    published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Reviews table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trip_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE
);

-- Sample data for destinations
INSERT INTO destinations (name, description, country, city, type, price, duration, image_url, rating, total_reviews) VALUES
('Bali, Indonesia', 'Tropical paradise with beautiful beaches and rich culture', 'Indonesia', 'Bali', 'Beach', 899.00, 7, 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3', 4.8, 156),
('Paris, France', 'The city of love with iconic landmarks and amazing cuisine', 'France', 'Paris', 'City', 1299.00, 5, 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3', 4.9, 203),
('Santorini, Greece', 'Stunning sunsets and white-washed buildings by the sea', 'Greece', 'Santorini', 'Island', 1199.00, 6, 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?ixlib=rb-4.0.3', 4.7, 98),
('Tokyo, Japan', 'Modern metropolis with ancient traditions and amazing food', 'Japan', 'Tokyo', 'City', 1499.00, 8, 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?ixlib=rb-4.0.3', 4.6, 134),
('Maldives', 'Crystal clear waters and overwater bungalows', 'Maldives', 'Male', 'Beach', 2499.00, 7, 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?ixlib=rb-4.0.3', 4.9, 87),
('New York, USA', 'The city that never sleeps with endless entertainment', 'USA', 'New York', 'City', 999.00, 4, 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?ixlib=rb-4.0.3', 4.5, 189);

-- Sample data for blog posts
INSERT INTO blog_posts (title, excerpt, content, author, category, image_url, read_time) VALUES
('10 Must-Visit Hidden Gems in Europe', 'Discover the lesser-known destinations that will make your European adventure truly unforgettable.', 'Europe is full of amazing destinations, but some of the best experiences come from visiting places that aren\'t on every tourist\'s radar. From charming villages to hidden beaches, these destinations offer authentic experiences that will make your trip truly special.', 'Travel Expert', 'Travel Tips', 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?ixlib=rb-4.0.3', 5),
('Complete Bali Itinerary: 7 Days of Paradise', 'Plan your perfect week in Bali with our comprehensive guide covering temples, beaches, and culture.', 'Bali is a paradise island that offers something for every type of traveler. From spiritual temples to pristine beaches, this 7-day itinerary will help you make the most of your time in this magical destination.', 'Island Explorer', 'Itineraries', 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3', 8),
('Budget Travel: How to See the World for Less', 'Smart strategies to make your travel dreams come true without breaking the bank.', 'Traveling doesn\'t have to be expensive. With the right planning and mindset, you can explore amazing destinations while staying within your budget. Learn the secrets of budget travel from experienced travelers.', 'Budget Traveler', 'Budget Travel', 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3', 6);
