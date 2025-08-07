-- Kashmir Junction Database Schema
-- PostgreSQL Database Setup

-- Create database (run this separately)
-- CREATE DATABASE kashmir_junction;

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    id SERIAL PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tour packages table
CREATE TABLE IF NOT EXISTS tour_packages (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    short_description TEXT,
    full_description TEXT,
    itinerary TEXT,
    price DECIMAL(10,2) NOT NULL,
    duration VARCHAR(100),
    season VARCHAR(50),
    what_included TEXT,
    images JSONB,
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id SERIAL PRIMARY KEY,
    package_id INTEGER REFERENCES tour_packages(id),
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    preferred_date DATE,
    notes TEXT,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_packages_featured ON tour_packages(is_featured);
CREATE INDEX IF NOT EXISTS idx_packages_active ON tour_packages(is_active);
CREATE INDEX IF NOT EXISTS idx_packages_season ON tour_packages(season);
CREATE INDEX IF NOT EXISTS idx_bookings_package ON bookings(package_id);
CREATE INDEX IF NOT EXISTS idx_bookings_status ON bookings(status);

-- Trigger to update updated_at timestamp
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language plpgsql;

CREATE TRIGGER update_tour_packages_updated_at 
    BEFORE UPDATE ON tour_packages 
    FOR EACH ROW 
    EXECUTE FUNCTION update_updated_at_column();

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (email, password, name) VALUES 
('admin@kashmirjunction.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kashmir Junction Admin');

-- Insert sample tour packages
INSERT INTO tour_packages (title, slug, short_description, full_description, itinerary, price, duration, season, what_included, images, is_featured, is_active) VALUES 
('Spring Blossom Kashmir', 'spring-blossom-kashmir', 'Experience the magical spring season with blooming gardens and pleasant weather.', 'Discover Kashmir during its most beautiful season when almond and cherry blossoms paint the valley in pink and white. This 6-day tour covers Srinagar, Pahalgam, and Gulmarg with comfortable accommodations and expert local guides.', 'Day 1: Arrival in Srinagar, Shikara ride\nDay 2: Mughal Gardens tour\nDay 3: Pahalgam excursion\nDay 4: Gulmarg day trip\nDay 5: Local markets and crafts\nDay 6: Departure', 45000.00, '6 Days / 5 Nights', 'Spring', 'Accommodation, Meals, Transportation, Guide, Activities', '{"spring1.jpg","spring2.jpg","spring3.jpg"}', true, true),

('Summer Paradise Kashmir', 'summer-paradise-kashmir', 'Escape the heat with cool mountain air and lush green valleys.', 'Beat the summer heat in the cool mountains of Kashmir. This comprehensive 8-day tour includes all major attractions with premium accommodations and personalized service.', 'Day 1: Srinagar arrival, Dal Lake\nDay 2-3: Gulmarg (2 nights)\nDay 4-5: Pahalgam (2 nights)\nDay 6: Sonamarg day trip\nDay 7: Srinagar local sightseeing\nDay 8: Departure', 65000.00, '8 Days / 7 Nights', 'Summer', 'Deluxe Hotels, All Meals, Private Car, Guide, Activities', '{"summer1.jpg","summer2.jpg","summer3.jpg"}', true, true),

('Autumn Colors Kashmir', 'autumn-colors-kashmir', 'Witness the stunning autumn foliage in golden and crimson hues.', 'Experience Kashmir draped in autumn colors. The Chinar trees turn golden-red creating a magical landscape perfect for photography and peaceful moments.', 'Day 1: Srinagar arrival\nDay 2: Dachigam National Park\nDay 3: Yusmarg day trip\nDay 4: Pahalgam\nDay 5: Gulmarg\nDay 6: Departure', 42000.00, '6 Days / 5 Nights', 'Autumn', 'Accommodation, Meals, Transport, Guide', '{"autumn1.jpg","autumn2.jpg","autumn3.jpg"}', true, true),

('Winter Wonderland Kashmir', 'winter-wonderland-kashmir', 'Experience snow-covered Kashmir with winter sports and cozy stays.', 'Kashmir transforms into a winter wonderland with snow-capped mountains and frozen lakes. Perfect for snow activities and experiencing local winter culture.', 'Day 1: Srinagar arrival\nDay 2-3: Gulmarg skiing (2 nights)\nDay 4: Pahalgam snow activities\nDay 5: Srinagar winter sightseeing\nDay 6: Departure', 55000.00, '6 Days / 5 Nights', 'Winter', 'Heated Hotels, Meals, Transport, Winter Gear, Activities', '{"winter1.jpg","winter2.jpg","winter3.jpg"}', true, true),

('Luxury Kashmir Experience', 'luxury-kashmir-experience', 'Premium luxury tour with 5-star accommodations and exclusive experiences.', 'Indulge in the ultimate Kashmir luxury experience with 5-star houseboats, premium hotels, private guides, and exclusive access to hidden gems.', 'Day 1: Private airport transfer, Luxury houseboat\nDay 2: Private Shikara, Mughal Gardens\nDay 3: Helicopter ride to Gulmarg\nDay 4: Premium Pahalgam resort\nDay 5: Exclusive cultural experiences\nDay 6: VIP departure', 120000.00, '6 Days / 5 Nights', 'All Seasons', '5-Star Hotels, All Premium Meals, Private Transport, Helicopter Ride, Exclusive Access', '{"luxury1.jpg","luxury2.jpg","luxury3.jpg"}', true, true),

('Adventure Kashmir Trek', 'adventure-kashmir-trek', 'Thrilling adventure tour with trekking, camping, and outdoor activities.', 'Perfect for adventure enthusiasts looking for trekking, camping, river rafting, and mountain climbing in the beautiful Kashmir valleys.', 'Day 1: Base camp setup\nDay 2-3: Valley trek (camping)\nDay 4: River rafting\nDay 5: Rock climbing\nDay 6: Return trek\nDay 7: Departure', 38000.00, '7 Days / 6 Nights', 'Summer', 'Camping Equipment, Meals, Adventure Gear, Expert Guides, Safety Equipment', '{"adventure1.jpg","adventure2.jpg","adventure3.jpg"}', false, true);