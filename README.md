# PHP & MySQL App

A simple PHP application that connects to a MySQL database on a Debian server.

## 📁 Project Structure

```
securty-5/
├── config/
│   └── database.php    # Database configuration
├── index.php           # Main application (CRUD interface)
├── test_connection.php # Connection test script
├── setup.sql           # Database setup script
└── README.md           # This file
```

## 🚀 Setup Instructions

### 1. Configure Your Debian Server

First, ensure MySQL/MariaDB is installed on your Debian server:

```bash
# Install MariaDB (MySQL compatible)
sudo apt update
sudo apt install mariadb-server mariadb-client

# Secure the installation
sudo mysql_secure_installation

# Start and enable the service
sudo systemctl start mariadb
sudo systemctl enable mariadb
```

### 2. Allow Remote Connections (if needed)

Edit the MySQL configuration:

```bash
sudo nano /etc/mysql/mariadb.conf.d/50-server.cnf
```

Find and change:
```
bind-address = 0.0.0.0
```

Restart MySQL:
```bash
sudo systemctl restart mariadb
```

### 3. Open Firewall Port

```bash
sudo ufw allow 3306/tcp
```

### 4. Create Database and User

Log into MySQL:
```bash
sudo mysql -u root -p
```

Run the setup script:
```sql
SOURCE /path/to/setup.sql;
```

Or copy the contents of `setup.sql` and run them directly.

### 5. Configure the Application

Edit `config/database.php` and update these values:

```php
define('DB_HOST', 'your-debian-server-ip');  // e.g., '192.168.1.100'
define('DB_NAME', 'my_database');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 6. Test the Connection

Run the test script:
```bash
php test_connection.php
```

### 7. Run the Application

Start the PHP built-in server:
```bash
php -S localhost:8000
```

Then open your browser to: http://localhost:8000

## 🔧 Features

- ✅ Connect to MySQL on remote Debian server
- ✅ Add new users
- ✅ View all users
- ✅ Delete users
- ✅ Connection status display
- ✅ Prepared statements (SQL injection protection)
- ✅ Clean, responsive UI

## 🔒 Security Notes

1. **Never commit credentials** - Keep `config/database.php` out of version control
2. **Use environment variables** in production for sensitive data
3. **Create a dedicated database user** with limited privileges
4. **Use SSL/TLS** for database connections in production

## 🐛 Troubleshooting

### Connection Refused
- Check MySQL is running: `sudo systemctl status mariadb`
- Verify the IP address is correct
- Check firewall settings

### Access Denied
- Verify username and password
- Ensure user has remote access privileges:
  ```sql
  GRANT ALL PRIVILEGES ON my_database.* TO 'user'@'%' IDENTIFIED BY 'password';
  FLUSH PRIVILEGES;
  ```

### Database Not Found
- Run the `setup.sql` script on your Debian server first
