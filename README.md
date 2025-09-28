# SmartBill POS System

A comprehensive Point of Sale (POS) system built with PHP and MySQL, featuring QR code support, dynamic themes, notifications, flexible role-based access, and revenue reporting.

## Features

### Core Features
- **Products Management**: Add, edit, delete products with QR code generation
- **Invoice System**: QR scanner input, cart functionality, invoice generation
- **Customer Management**: Store customer info with purchase history
- **Stock Alerts**: Notifications when products are low in stock
- **Sales History**: Complete transaction history with filters
- **Profit Calculation**: Automatic profit calculation (sale price - cost price)

### Advanced Features
- **Revenue Reports**: Comprehensive reports with charts and analytics
- **Role-Based Access**: Flexible permissions system
- **Notification System**: Real-time alerts and confirmations
- **Dynamic Themes**: 5 themes with day/night mode support
- **Mobile Responsive**: Works on all devices
- **QR Code Support**: Generate and scan QR codes for products
- **Export Options**: PDF and Excel export for invoices and reports

## Installation

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- XAMPP/WAMP/LAMP (for local development)

### Setup Instructions

1. **Clone/Download the project**
   ```bash
   git clone https://github.com/yourusername/smartbill-pos.git
   cd smartbill-pos
   ```

2. **Database Setup**
   - Create a MySQL database named `smartbill`
   - Import the database structure:
   ```bash
   mysql -u root -p smartbill < database/smartbill.sql
   ```

3. **Configure Database Connection**
   - Edit `config/database.php` with your database credentials:
   ```php
   private $host = 'localhost';
   private $db_name = 'smartbill';
   private $username = 'your_username';
   private $password = 'your_password';
   ```

4. **Set Permissions**
   ```bash
   chmod 755 uploads/
   chmod 755 backups/
   chmod 755 temp/
   ```

5. **Access the System**
   - Open your browser and navigate to: `http://localhost/smartbill`
   - Login with default credentials:
     - **Admin**: username: `admin`, password: `password`
     - **Manager**: username: `manager`, password: `password`
     - **Cashier**: username: `cashier`, password: `password`

## User Roles & Permissions

### Admin
- Full system access
- User management
- System settings
- All reports and analytics

### Manager
- Product management
- Invoice creation
- Customer management
- Reports access
- No user management

### Cashier
- Invoice creation
- Customer lookup
- Sales history
- Basic dashboard

### Stock Manager
- Product management
- Inventory tracking
- Stock alerts
- Reports access

## Usage Guide

### Adding Products
1. Go to **Products** → **Add Product**
2. Fill in product details (name, price, stock, category)
3. Generate QR code for easy scanning
4. Set minimum stock levels for alerts

### Creating Invoices
1. Go to **New Invoice**
2. Use QR scanner or manual barcode entry
3. Add products to cart
4. Apply discounts if needed
5. Select customer and payment method
6. Complete the transaction

### Managing Customers
1. Go to **Customers** → **Add Customer**
2. Enter customer information
3. View purchase history
4. Track customer spending

### Viewing Reports
1. Go to **Revenue Reports**
2. Select date range and period
3. View charts and analytics
4. Export data as needed

## Technical Details

### Database Structure
- **users**: User accounts and authentication
- **roles**: User roles and permissions
- **role_permissions**: Permission assignments
- **products**: Product catalog
- **customers**: Customer information
- **invoices**: Transaction records
- **invoice_items**: Invoice line items
- **notifications**: System notifications
- **settings**: System configuration

### Security Features
- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- Session-based authentication
- Role-based access control

### Mobile Responsiveness
- Bootstrap 5 framework
- Responsive design
- Touch-friendly interface
- Mobile-optimized forms

## Customization

### Themes
The system includes 5 built-in themes:
- Blue (default)
- Green
- Red
- Purple
- Classic

### Adding Custom Themes
1. Edit `config/config.php`
2. Add your theme to the `THEMES` array
3. Update CSS variables in `includes/header.php`

### Customizing Permissions
1. Add new permissions to the database
2. Update role assignments
3. Modify permission checks in PHP files

## Troubleshooting

### Common Issues

**Database Connection Error**
- Check database credentials in `config/database.php`
- Ensure MySQL service is running
- Verify database exists

**QR Scanner Not Working**
- Ensure camera permissions are granted
- Use HTTPS for camera access
- Check browser compatibility

**Theme Not Applying**
- Clear browser cache
- Check file permissions
- Verify theme configuration

### Performance Optimization
- Enable MySQL query caching
- Optimize database indexes
- Use CDN for static assets
- Enable PHP opcache

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For support and questions:
- Create an issue on GitHub
- Email: support@smartbill.com
- Documentation: [Link to documentation]

## Changelog

### Version 1.0.0
- Initial release
- Core POS functionality
- QR code support
- Role-based access
- Revenue reporting
- Mobile responsive design
- Theme system
- Notification system

---

**SmartBill POS System** - A complete solution for small to medium businesses.
