# Client Management System

A modern, responsive web application for managing clients and their associated contacts. Built with PHP, Bootstrap 5, and jQuery, this system provides an intuitive interface for CRUD operations and contact-to-client linking.

## Features

- **Client Management**: Create and view clients with unique client codes
- **Contact Management**: Manage contacts (name, surname, email)
- **Link/Unlink Contacts**: Associate multiple contacts with clients
- **Responsive Design**: Fully responsive layout for mobile, tablet, and desktop screens
- **Session Management**: Secure authentication with session timeout protection
- **User Notifications**: Toast-based notifications for success, error, and warning messages
- **Confirmation Dialogs**: Modal-based confirmations for destructive actions
- **Data Validation**: Client-side and server-side input validation

## Project Structure

```
client-system/
├── app/
│   ├── config/
│   │   └── Database.php          # Database connection configuration
│   ├── controllers/
│   │   ├── ClientController.php  # Client CRUD logic
│   │   └── ContactController.php # Contact CRUD and linking logic
│   ├── models/
│   │   ├── Client.php            # Client model
│   │   └── Contact.php           # Contact model
│   └── helpers/
│       └── Auth.php              # Authentication helpers
├── public/
│   ├── index.php                 # Main application UI
│   ├── ajax.php                  # AJAX request handler
│   ├── login.php                 # Login page
│   ├── logout.php                # Logout handler
│   └── assets/
│       ├── css/
│       │   └── style.css         # Custom styles and responsive design
│       └── js/
│           └── app.js            # Client-side validation and AJAX logic
└── database.sql                  # Database schema and initialization
```

## Requirements

- **PHP 7.4+** (with MySQLi extension)
- **MySQL 5.7+** or **MariaDB**
- **Apache** (or similar web server with mod_rewrite)
- Modern web browser (Chrome, Firefox, Safari, Edge)

## Installation

### 1. Clone/Download the Project
Place the project in your web server root (e.g., `C:\xampp\htdocs\client-system`).

### 2. Import the Database
```bash
mysql -u root -p < database.sql
```

### 3. Configure Database Connection
Edit `app/config/Database.php` and update the connection details:
```php
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'client_system';
```

### 4. Start the Server
For XAMPP:
```bash
Start Apache and MySQL from the XAMPP Control Panel
```

### 5. Access the Application
Navigate to: `http://localhost/client-system/public/`

Default login credentials (check your database setup):
- **Username**: `admin`
- **Password**: `password`

## Usage

### General Tab
- Create new clients by entering a name (2–50 characters, letters & numbers)
- View all clients with their code and contact count

### Contacts Tab
- Add new contacts by entering first name, surname, and email
- View all contacts with their associated client count

### Link/Unlink Contact to Client Tab
- Select a client and contact from dropers
- Click "Link" to associate a contact with a client
- Click "Unlink" to remove the association (with confirmation)
- View all linked contacts grouped by client

## API Endpoints

All AJAX requests are routed through `public/ajax.php`:

### Client Operations
- `POST /ajax.php` with `type=client&action=create` → Create client
- `POST /ajax.php` with `type=client&action=index` → Fetch all clients

### Contact Operations
- `POST /ajax.php` with `type=contact&action=create` → Create contact
- `POST /ajax.php` with `type=contact&action=index` → Fetch all contacts
- `POST /ajax.php` with `type=contact&action=link` → Link contact to client
- `POST /ajax.php` with `type=contact&action=unlink` → Unlink contact from client

## Technologies Used

- **Backend**: PHP (MVC pattern)
- **Frontend**: HTML5, Bootstrap 5.3.0, jQuery 3.6.0
- **Database**: MySQL/MariaDB
- **Styling**: Bootstrap CSS + Custom CSS

## Security Features

- **Session Management**: Automatic timeout after inactivity
- **Authentication**: Login requirement for all pages
- **Input Escaping**: Output is escaped to prevent XSS attacks
- **Error Reporting**: Disabled for production; enabled for development

## Known Issues & Troubleshooting

### Issue: Session Timeout Not Redirecting
**Solution**: Ensure cookies are enabled in your browser

### Issue: Database Connection Failed
**Solution**:
1. Verify MySQL is running
2. Check database credentials in `app/config/Database.php`
3. Ensure the database `client_system` exists

### Issue: Styles Not Loading
**Solution**:
1. Hard-refresh the page (Ctrl+F5)
2. Check browser console for 404 errors
3. Verify file paths in `public/index.php`

## Future Improvements

- [ ] Add unit and integration tests
- [ ] Implement CSRF protection on forms
- [ ] Add pagination and search functionality for large datasets
- [ ] Create user-friendly error pages
- [ ] Migrate to a PHP framework (Laravel, Symfony)
- [ ] Add database migration system
- [ ] Implement role-based access control (RBAC)
- [ ] Add audit logging for all operations

## Contributing

Feel free to submit bug reports, feature requests, or pull requests to improve the system.

## License

This project is provided as-is for educational and development purposes.

## Support

For issues or questions, review the **Known Issues & Troubleshooting** section above or check the browser console for error messages.
