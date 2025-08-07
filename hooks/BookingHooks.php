<?php
class BookingHooks {
    
    public static function beforeBooking($bookingData) {
        // Validate booking data
        self::validateBookingData($bookingData);
        
        // Log booking attempt
        error_log("New booking attempt for package ID: " . $bookingData['package_id']);
    }
    
    public static function afterBooking($bookingData) {
        // Send notification email
        self::sendBookingNotification($bookingData);
        
        // Trigger WebSocket notification
        self::triggerRealtimeNotification($bookingData);
        
        // Log successful booking
        error_log("Booking successful for: " . $bookingData['name'] . " (" . $bookingData['email'] . ")");
    }
    
    private static function validateBookingData($data) {
        $required = ['package_id', 'name', 'email', 'phone'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }
    }
    
    private static function sendBookingNotification($data) {
        // In a real application, you would send an email here
        // For now, we'll just log it
        error_log("Email notification sent for booking: " . $data['name']);
    }
    
    private static function triggerRealtimeNotification($data) {
        // Trigger WebSocket notification to admin
        $notificationData = [
            'type' => 'new_booking',
            'data' => $data,
            'timestamp' => time()
        ];
        
        // In a real application, you would send this to your WebSocket server
        // For now, we'll save it to a temp file that the WebSocket can read
        file_put_contents('sockets/notifications.json', json_encode($notificationData) . "\n", FILE_APPEND);
    }
}
?>