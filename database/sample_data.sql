-- Sample Data for Kashmir Junction
-- Run this after creating the tables

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (email, password, name) VALUES 
('admin@kashmirjunction.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kashmir Junction Admin')
ON CONFLICT (email) DO NOTHING;

-- Insert sample tour packages
INSERT INTO tour_packages (title, slug, short_description, full_description, itinerary, price, duration, season, what_included, images, is_featured, is_active) VALUES 
(
    'Spring Blossom Kashmir', 
    'spring-blossom-kashmir', 
    'Experience the magical spring season with blooming gardens and pleasant weather.', 
    'Discover Kashmir during its most beautiful season when almond and cherry blossoms paint the valley in pink and white. This 6-day tour covers Srinagar, Pahalgam, and Gulmarg with comfortable accommodations and expert local guides.', 
    'Day 1: Arrival in Srinagar, Shikara ride
Day 2: Mughal Gardens tour
Day 3: Pahalgam excursion
Day 4: Gulmarg day trip
Day 5: Local markets and crafts
Day 6: Departure', 
    45000.00, 
    '6 Days / 5 Nights', 
    'spring', 
    'Accommodation, Meals, Transportation, Guide, Activities', 
    '["spring1.jpg","spring2.jpg","spring3.jpg"]', 
    true, 
    true
),
(
    'Summer Paradise Kashmir', 
    'summer-paradise-kashmir', 
    'Escape the heat with cool mountain air and lush green valleys.', 
    'Beat the summer heat in the cool mountains of Kashmir. This comprehensive 8-day tour includes all major attractions with premium accommodations and personalized service.', 
    'Day 1: Srinagar arrival, Dal Lake
Day 2-3: Gulmarg (2 nights)
Day 4-5: Pahalgam (2 nights)
Day 6: Sonamarg day trip
Day 7: Srinagar local sightseeing
Day 8: Departure', 
    65000.00, 
    '8 Days / 7 Nights', 
    'summer', 
    'Deluxe Hotels, All Meals, Private Car, Guide, Activities', 
    '["summer1.jpg","summer2.jpg","summer3.jpg"]', 
    true, 
    true
),
(
    'Autumn Colors Kashmir', 
    'autumn-colors-kashmir', 
    'Witness the stunning autumn foliage in golden and crimson hues.', 
    'Experience Kashmir draped in autumn colors. The Chinar trees turn golden-red creating a magical landscape perfect for photography and peaceful moments.', 
    'Day 1: Srinagar arrival
Day 2: Dachigam National Park
Day 3: Yusmarg day trip
Day 4: Pahalgam
Day 5: Gulmarg
Day 6: Departure', 
    42000.00, 
    '6 Days / 5 Nights', 
    'autumn', 
    'Accommodation, Meals, Transport, Guide', 
    '["autumn1.jpg","autumn2.jpg","autumn3.jpg"]', 
    true, 
    true
),
(
    'Winter Wonderland Kashmir', 
    'winter-wonderland-kashmir', 
    'Experience snow-covered Kashmir with winter sports and cozy stays.', 
    'Kashmir transforms into a winter wonderland with snow-capped mountains and frozen lakes. Perfect for snow activities and experiencing local winter culture.', 
    'Day 1: Srinagar arrival
Day 2-3: Gulmarg skiing (2 nights)
Day 4: Pahalgam snow activities
Day 5: Srinagar winter sightseeing
Day 6: Departure', 
    55000.00, 
    '6 Days / 5 Nights', 
    'winter', 
    'Heated Hotels, Meals, Transport, Winter Gear, Activities', 
    '["winter1.jpg","winter2.jpg","winter3.jpg"]', 
    true, 
    true
),
(
    'Luxury Kashmir Experience', 
    'luxury-kashmir-experience', 
    'Premium luxury tour with 5-star accommodations and exclusive experiences.', 
    'Indulge in the ultimate Kashmir luxury experience with 5-star houseboats, premium hotels, private guides, and exclusive access to hidden gems.', 
    'Day 1: Private airport transfer, Luxury houseboat
Day 2: Private Shikara, Mughal Gardens
Day 3: Helicopter ride to Gulmarg
Day 4: Premium Pahalgam resort
Day 5: Exclusive cultural experiences
Day 6: VIP departure', 
    120000.00, 
    '6 Days / 5 Nights', 
    'summer', 
    '5-Star Hotels, All Premium Meals, Private Transport, Helicopter Ride, Exclusive Access', 
    '["luxury1.jpg","luxury2.jpg","luxury3.jpg"]', 
    true, 
    true
),
(
    'Adventure Kashmir Trek', 
    'adventure-kashmir-trek', 
    'Thrilling adventure tour with trekking, camping, and outdoor activities.', 
    'Perfect for adventure enthusiasts looking for trekking, camping, river rafting, and mountain climbing in the beautiful Kashmir valleys.', 
    'Day 1: Base camp setup
Day 2-3: Valley trek (camping)
Day 4: River rafting
Day 5: Rock climbing
Day 6: Return trek
Day 7: Departure', 
    38000.00, 
    '7 Days / 6 Nights', 
    'summer', 
    'Camping Equipment, Meals, Adventure Gear, Expert Guides, Safety Equipment', 
    '["adventure1.jpg","adventure2.jpg","adventure3.jpg"]', 
    false, 
    true
)
ON CONFLICT (slug) DO NOTHING;

-- Insert sample bookings
INSERT INTO bookings (package_id, name, email, phone, preferred_date, notes, status) VALUES 
(1, 'Rahul Sharma', 'rahul.sharma@email.com', '+91-9876543210', '2025-04-15', 'Looking forward to the spring blossoms!', 'confirmed'),
(2, 'Priya Patel', 'priya.patel@email.com', '+91-9876543211', '2025-06-20', 'Family vacation for 4 people.', 'pending'),
(3, 'Amit Singh', 'amit.singh@email.com', '+91-9876543212', '2025-10-10', 'Interested in photography opportunities.', 'confirmed'),
(1, 'Neha Gupta', 'neha.gupta@email.com', '+91-9876543213', '2025-03-25', 'Honeymoon trip', 'pending'),
(4, 'Vikram Mehta', 'vikram.mehta@email.com', '+91-9876543214', '2025-12-15', 'Love skiing and winter sports!', 'confirmed');

-- Insert sample contact messages
INSERT INTO contact_messages (name, email, phone, subject, message) VALUES 
('John Doe', 'john.doe@email.com', '+91-9876543215', 'custom-package', 'I would like to create a custom 10-day Kashmir package for my family of 6. Can you help?'),
('Sarah Johnson', 'sarah.j@email.com', '+91-9876543216', 'general-inquiry', 'What is the best time to visit Kashmir for photography?'),
('Michael Brown', 'michael.b@email.com', '+91-9876543217', 'booking-help', 'I need help modifying my existing booking for the Summer Paradise package.');