# TravelEscape - Travel & Booking Platform

A fully functional travel and booking platform built with PHP, inspired by Theretowhere.com. Users can discover destinations, book trips, and access comprehensive travel guides.

## ✨ Features

### ✅ Core Functionality
- **Homepage** - Showcases popular destinations, deals, and travel experiences
- **User Authentication** - Complete signup, login, and profile management system
- **Trip Booking System** - Search, compare, and book trips with filters
- **Travel Guide & Blog** - Articles, itineraries, and travel tips
- **Search & Filters** - Advanced destination exploration with price, type, and location filters
- **User Dashboard** - Trip management, saved destinations, and booking history

### 🎨 Design Features
- **Responsive Design** - Works perfectly on desktop and mobile devices
- **Modern UI/UX** - Clean, intuitive interface with smooth animations
- **Dark Theme** - Elegant black and gold color scheme
- **Bootstrap 5** - Modern CSS framework for consistent styling

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Installation Steps

1. **Clone/Download the project**
   ```bash
   # If using git
   git clone <repository-url>
   cd hiltonhotels
   ```

2. **Set up the database**
   - Create a MySQL database named `travel_platform`
   - Import the database schema:
   ```bash
   mysql -u root -p travel_platform < database.sql
   ```

3. **Configure database connection**
   - Edit `config/database.php`
   - Update database credentials:
   ```php
   $host = 'localhost';
   $dbname = 'travel_platform';
   $username = 'your_username';
   $password = 'your_password';
   ```

4. **Upload to web server**
   - Upload all files to your web server's document root
   - Ensure the web server has read/write permissions

5. **Access the application**
   - Open your browser and navigate to the project URL
   - The homepage should load with the travel platform

## 📁 File Structure

```
hiltonhotels/
├── config/
│   └── database.php          # Database configuration
├── index.php                 # Homepage with hero section and popular destinations
├── register.php              # User registration page
├── login.php                 # User login page
├── dashboard.php             # User dashboard with trip management
├── destinations.php          # Destination search and booking system
├── blog.php                  # Travel guide and blog section
├── logout.php                # User logout functionality
├── database.sql              # Database schema and sample data
└── README.md                 # This file
```

## 🔧 Configuration

### Database Tables
- **users** - User accounts and authentication
- **destinations** - Travel destinations with details
- **trips** - User trip bookings
- **saved_destinations** - User wishlist destinations
- **blog_posts** - Travel articles and guides
- **reviews** - User reviews and ratings

### Customization
- **Colors**: Modify CSS variables in each file's `<style>` section
- **Images**: Replace Unsplash image URLs with your own images
- **Content**: Update destination data, blog posts, and sample content
- **Features**: Add new functionality by extending the existing structure

## 🌟 Key Features Explained

### 1. Homepage (`index.php`)
- Hero section with search functionality
- Popular destinations showcase
- Feature highlights
- Responsive navigation

### 2. User Authentication
- **Registration** (`register.php`): User account creation with validation
- **Login** (`login.php`): Secure authentication with session management
- **Dashboard** (`dashboard.php`): Personalized user experience

### 3. Destination System (`destinations.php`)
- Advanced search and filtering
- Price and type-based filtering
- Interactive destination cards
- Booking modal for authenticated users

### 4. Travel Blog (`blog.php`)
- Categorized travel articles
- Search and filter functionality
- Featured post highlighting
- Newsletter signup

### 5. User Dashboard
- Trip statistics and overview
- Upcoming and past trips
- Saved destinations
- Quick action buttons

## 🔒 Security Features

- **Password Hashing**: Uses PHP's `password_hash()` function
- **SQL Injection Prevention**: Prepared statements throughout
- **Session Management**: Secure user sessions
- **Input Validation**: Form data sanitization
- **XSS Protection**: HTML escaping for user content

## 📱 Responsive Design

- **Mobile-First**: Optimized for mobile devices
- **Bootstrap Grid**: Responsive layout system
- **Touch-Friendly**: Optimized for touch interactions
- **Cross-Browser**: Compatible with modern browsers

## 🚀 Performance Optimizations

- **CDN Resources**: Bootstrap and Font Awesome from CDN
- **Optimized Images**: High-quality images with proper sizing
- **Minimal Dependencies**: Lightweight and fast loading
- **Efficient Queries**: Optimized database queries

## 🔧 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify database credentials in `config/database.php`
   - Ensure MySQL service is running
   - Check database exists and is accessible

2. **Page Not Loading**
   - Verify PHP is installed and configured
   - Check web server configuration
   - Ensure file permissions are correct

3. **Session Issues**
   - Verify PHP session support is enabled
   - Check session directory permissions
   - Clear browser cookies if needed

### Debug Mode
To enable debug mode, add this to the top of PHP files:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📈 Future Enhancements

- **Payment Integration**: Stripe/PayPal integration
- **Email Notifications**: Booking confirmations and updates
- **Admin Panel**: Content management system
- **API Development**: RESTful API for mobile apps
- **Multi-language Support**: Internationalization
- **Advanced Search**: Elasticsearch integration
- **Real-time Chat**: Customer support chat
- **Social Features**: User reviews and ratings

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 📞 Support

For support and questions:
- Create an issue in the repository
- Contact the development team
- Check the troubleshooting section above

---

**Built with ❤️ using PHP, MySQL, and Bootstrap**

*TravelEscape - Your Gateway to Adventure*
