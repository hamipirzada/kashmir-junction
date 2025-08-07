# Kashmir Junction - Premium Tour & Travel Website

A premium, multi-page PHP web application for Kashmir Junction, a high-end tour and travel agency. Features elegant design, modern animations, and real-time admin notifications.

## 🌟 Features

### Frontend
- **Responsive Design**: Modern, animation-rich interface that works on all devices
- **Seasonal Showcase**: Beautiful presentation of Kashmir across all seasons
- **Interactive Elements**: Smooth animations, scroll effects, and visual transitions
- **User-Friendly Navigation**: Intuitive booking flow without user registration

### Backend
- **MVC Architecture**: Clean, modular PHP code with controllers, models, and views
- **PostgreSQL Database**: Robust data storage for packages, bookings, and admin users
- **Admin Panel**: Comprehensive dashboard for managing packages and bookings
- **Real-time Notifications**: WebSocket integration for instant booking alerts

### Key Pages
1. **Homepage** - Animated landing with hero carousel and feature sections
2. **Packages** - Filterable tour package listings with detailed information
3. **Package Details** - Comprehensive package information with booking integration
4. **Booking** - Simple, streamlined booking process
5. **About** - Company story, team, and values
6. **Contact** - Multiple contact options with integrated map
7. **Admin Panel** - Complete management system for packages and bookings

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript, Alpine.js, Swiper.js
- **Backend**: PHP (Custom MVC Framework)
- **Database**: PostgreSQL
- **Real-time**: Node.js WebSocket Server
- **Styling**: Custom CSS with modern animations and effects

## 📋 Prerequisites

- PHP 7.4 or higher
- PostgreSQL 12 or higher
- Node.js 14 or higher (for WebSocket server)
- Web server (Apache/Nginx)
- Composer (for PHP dependencies, if any)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd KashmirJunction
```

### 2. Database Setup
```sql
-- Create database
CREATE DATABASE kashmir_junction;

-- Run the schema file
psql -U postgres -d kashmir_junction -f database/schema.sql
```

### 3. Configure Database Connection
Edit `config/config.php` with your database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'kashmir_junction');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 4. Set Up Web Server
Configure your web server to point to the project directory:

#### Apache (.htaccess)
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

#### Nginx
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 5. Start WebSocket Server (Optional)
```bash
# Install dependencies
cd sockets
npm install ws

# Start WebSocket server
node websocket-server.js
```

### 6. Set Permissions
```bash
chmod -R 755 assets/
chmod -R 755 uploads/ # if you create this directory for image uploads
```

## 🎯 Usage

### Accessing the Website
- **Public Website**: `http://your-domain.com/`
- **Admin Panel**: `http://your-domain.com/admin`

### Admin Credentials
- **Email**: `admin@kashmirjunction.com`
- **Password**: `admin123`

### Main Features
1. **Browse Packages**: View all available tour packages
2. **Package Details**: See comprehensive information about each package
3. **Book Tours**: Simple booking process without user registration
4. **Admin Management**: Full CRUD operations for packages and bookings
5. **Real-time Notifications**: Instant booking alerts in admin panel

## 📱 Key Functionality

### Public Features
- **Homepage**: Hero carousel, featured packages, testimonials
- **Package Browsing**: Filter by season, price, and preferences
- **Booking System**: Direct booking with confirmation
- **Contact Forms**: Multiple ways to get in touch
- **Responsive Design**: Works on desktop, tablet, and mobile

### Admin Features
- **Dashboard**: Overview of bookings, packages, and revenue
- **Package Management**: Add, edit, delete tour packages
- **Booking Management**: View and update booking status
- **Real-time Notifications**: Instant alerts for new bookings
- **Export Features**: Download booking data as CSV

## 🎨 Customization

### Adding New Packages
1. Log into admin panel
2. Go to Packages > Add Package
3. Fill in package details and pricing
4. Upload images and set featured status

### Modifying Design
- **Colors**: Edit CSS variables in `assets/css/main.css`
- **Animations**: Modify `assets/css/animations.css`
- **Layout**: Update template files in `views/`

### Database Schema
The application uses three main tables:
- `admin_users`: Admin login credentials
- `tour_packages`: Package information and pricing
- `bookings`: Customer booking records

## 🔧 Configuration

### Environment Variables
You can set these in your environment or modify `config/config.php`:
- `DB_HOST`: Database host
- `DB_NAME`: Database name
- `DB_USER`: Database username
- `DB_PASS`: Database password
- `BASE_URL`: Website base URL
- `WEBSOCKET_PORT`: WebSocket server port (default: 8080)

### Email Configuration
To enable email notifications, configure SMTP settings in the booking hooks:
```php
// In hooks/BookingHooks.php
private static function sendBookingNotification($data) {
    // Configure your SMTP settings here
}
```

## 🚀 Deployment

### Production Checklist
1. ✅ Update database credentials
2. ✅ Set secure admin passwords
3. ✅ Configure SSL certificates
4. ✅ Set up backup procedures
5. ✅ Configure email notifications
6. ✅ Test WebSocket functionality
7. ✅ Optimize images and assets

### Performance Optimization
- Enable gzip compression
- Set up caching headers
- Optimize images
- Minify CSS/JS files
- Use a CDN for assets

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE.md](LICENSE.md) file for details.

## 🙏 Acknowledgments

- **Design Inspiration**: Kashmir's natural beauty and seasonal diversity
- **Icons**: Font Awesome
- **Fonts**: Google Fonts (Playfair Display, Inter)
- **Animations**: Custom CSS animations and Alpine.js
- **Maps**: Google Maps integration

## 📞 Support

For support and questions:
- **Email**: support@kashmirjunction.com
- **Documentation**: Check the `/docs` folder for detailed guides
- **Issues**: Use GitHub issues for bug reports

## 🔄 Updates

### Version 1.0.0
- Initial release with full functionality
- Admin panel with real-time notifications
- Complete booking system
- Responsive design across all devices
- WebSocket integration for live updates

---

**Built with ❤️ for Kashmir Junction Tours & Travels**