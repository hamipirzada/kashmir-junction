<?php
class DemoData {
    
    public static function getPackages() {
        return [
            [
                'id' => 1,
                'title' => 'Spring Blossom Kashmir',
                'slug' => 'spring-blossom-kashmir',
                'short_description' => 'Experience the magical spring season with blooming gardens and pleasant weather.',
                'full_description' => 'Discover Kashmir during its most beautiful season when almond and cherry blossoms paint the valley in pink and white. This 6-day tour covers Srinagar, Pahalgam, and Gulmarg with comfortable accommodations and expert local guides.',
                'itinerary' => "Day 1: Arrival in Srinagar, Shikara ride\nDay 2: Mughal Gardens tour\nDay 3: Pahalgam excursion\nDay 4: Gulmarg day trip\nDay 5: Local markets and crafts\nDay 6: Departure",
                'price' => 45000.00,
                'duration' => '6 Days / 5 Nights',
                'season' => 'Spring',
                'what_included' => 'Accommodation, Meals, Transportation, Guide, Activities',
                'images' => '["spring1.jpg","spring2.jpg","spring3.jpg"]',
                'is_featured' => true,
                'is_active' => true,
                'created_at' => '2024-01-01 10:00:00',
                'updated_at' => '2024-01-01 10:00:00'
            ],
            [
                'id' => 2,
                'title' => 'Summer Paradise Kashmir',
                'slug' => 'summer-paradise-kashmir',
                'short_description' => 'Escape the heat with cool mountain air and lush green valleys.',
                'full_description' => 'Beat the summer heat in the cool mountains of Kashmir. This comprehensive 8-day tour includes all major attractions with premium accommodations and personalized service.',
                'itinerary' => "Day 1: Srinagar arrival, Dal Lake\nDay 2-3: Gulmarg (2 nights)\nDay 4-5: Pahalgam (2 nights)\nDay 6: Sonamarg day trip\nDay 7: Srinagar local sightseeing\nDay 8: Departure",
                'price' => 65000.00,
                'duration' => '8 Days / 7 Nights',
                'season' => 'Summer',
                'what_included' => 'Deluxe Hotels, All Meals, Private Car, Guide, Activities',
                'images' => '["summer1.jpg","summer2.jpg","summer3.jpg"]',
                'is_featured' => true,
                'is_active' => true,
                'created_at' => '2024-01-02 10:00:00',
                'updated_at' => '2024-01-02 10:00:00'
            ],
            [
                'id' => 3,
                'title' => 'Autumn Colors Kashmir',
                'slug' => 'autumn-colors-kashmir',
                'short_description' => 'Witness the stunning autumn foliage in golden and crimson hues.',
                'full_description' => 'Experience Kashmir draped in autumn colors. The Chinar trees turn golden-red creating a magical landscape perfect for photography and peaceful moments.',
                'itinerary' => "Day 1: Srinagar arrival\nDay 2: Dachigam National Park\nDay 3: Yusmarg day trip\nDay 4: Pahalgam\nDay 5: Gulmarg\nDay 6: Departure",
                'price' => 42000.00,
                'duration' => '6 Days / 5 Nights',
                'season' => 'Autumn',
                'what_included' => 'Accommodation, Meals, Transport, Guide',
                'images' => '["autumn1.jpg","autumn2.jpg","autumn3.jpg"]',
                'is_featured' => true,
                'is_active' => true,
                'created_at' => '2024-01-03 10:00:00',
                'updated_at' => '2024-01-03 10:00:00'
            ],
            [
                'id' => 4,
                'title' => 'Winter Wonderland Kashmir',
                'slug' => 'winter-wonderland-kashmir',
                'short_description' => 'Experience snow-covered Kashmir with winter sports and cozy stays.',
                'full_description' => 'Kashmir transforms into a winter wonderland with snow-capped mountains and frozen lakes. Perfect for snow activities and experiencing local winter culture.',
                'itinerary' => "Day 1: Srinagar arrival\nDay 2-3: Gulmarg skiing (2 nights)\nDay 4: Pahalgam snow activities\nDay 5: Srinagar winter sightseeing\nDay 6: Departure",
                'price' => 55000.00,
                'duration' => '6 Days / 5 Nights',
                'season' => 'Winter',
                'what_included' => 'Heated Hotels, Meals, Transport, Winter Gear, Activities',
                'images' => '["winter1.jpg","winter2.jpg","winter3.jpg"]',
                'is_featured' => true,
                'is_active' => true,
                'created_at' => '2024-01-04 10:00:00',
                'updated_at' => '2024-01-04 10:00:00'
            ],
            [
                'id' => 5,
                'title' => 'Luxury Kashmir Experience',
                'slug' => 'luxury-kashmir-experience',
                'short_description' => 'Premium luxury tour with 5-star accommodations and exclusive experiences.',
                'full_description' => 'Indulge in the ultimate Kashmir luxury experience with 5-star houseboats, premium hotels, private guides, and exclusive access to hidden gems.',
                'itinerary' => "Day 1: Private airport transfer, Luxury houseboat\nDay 2: Private Shikara, Mughal Gardens\nDay 3: Helicopter ride to Gulmarg\nDay 4: Premium Pahalgam resort\nDay 5: Exclusive cultural experiences\nDay 6: VIP departure",
                'price' => 120000.00,
                'duration' => '6 Days / 5 Nights',
                'season' => 'All Seasons',
                'what_included' => '5-Star Hotels, All Premium Meals, Private Transport, Helicopter Ride, Exclusive Access',
                'images' => '["luxury1.jpg","luxury2.jpg","luxury3.jpg"]',
                'is_featured' => false,
                'is_active' => true,
                'created_at' => '2024-01-05 10:00:00',
                'updated_at' => '2024-01-05 10:00:00'
            ]
        ];
    }
    
    public static function getFeaturedPackages() {
        return array_filter(self::getPackages(), function($package) {
            return $package['is_featured'] && $package['is_active'];
        });
    }
    
    public static function getPackageById($id) {
        $packages = self::getPackages();
        foreach ($packages as $package) {
            if ($package['id'] == $id && $package['is_active']) {
                return $package;
            }
        }
        return false;
    }
    
    public static function getBookings() {
        return [
            [
                'id' => 1,
                'package_id' => 1,
                'name' => 'Rajesh Kumar',
                'email' => 'rajesh@example.com',
                'phone' => '+91 9876543210',
                'preferred_date' => '2024-03-15',
                'notes' => 'Vegetarian meals preferred',
                'status' => 'confirmed',
                'created_at' => '2024-02-20 14:30:00',
                'package_title' => 'Spring Blossom Kashmir',
                'package_price' => 45000.00
            ],
            [
                'id' => 2,
                'package_id' => 2,
                'name' => 'Priya Sharma',
                'email' => 'priya@example.com',
                'phone' => '+91 9876543211',
                'preferred_date' => '2024-06-10',
                'notes' => 'Honeymoon package',
                'status' => 'pending',
                'created_at' => '2024-05-25 09:15:00',
                'package_title' => 'Summer Paradise Kashmir',
                'package_price' => 65000.00
            ],
            [
                'id' => 3,
                'package_id' => 3,
                'name' => 'Amit Patel',
                'email' => 'amit@example.com',
                'phone' => '+91 9876543212',
                'preferred_date' => '2024-10-05',
                'notes' => 'Photography tour',
                'status' => 'confirmed',
                'created_at' => '2024-09-10 16:45:00',
                'package_title' => 'Autumn Colors Kashmir',
                'package_price' => 42000.00
            ]
        ];
    }
}
?>