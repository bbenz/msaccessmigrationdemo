# Access to LAMP Stack Migration

This project migrates a Microsoft Access database to a modern LAMP (Linux, Apache, MySQL, PHP) stack web application.

## Prerequisites

- Microsoft Access installed
- Python 3.8+
- MySQL 8.0+
- Apache 2.4+
- PHP 8.1+

## Step 1: Extract Access Data

### 1.1 Convert Template to Database

1. Open `tf01225343.accdt` in Microsoft Access
2. File → Save As → Save as type: "Microsoft Access Database (*.accdb)"
3. Save as `tf01225343.accdb`
4. Close Access

### 1.2 Install Python Dependencies

```bash
pip install -r requirements.txt
```

### 1.3 Run Extraction Script

```bash
python extract_access_data.py tf01225343.accdb
```

This will create an `extracted_data/` folder with:
- `schema.sql` - MySQL table definitions
- `*.csv` - Data exports for each table
- `import_data.sql` - Data import script
- `metadata.json` - Database structure info

## Step 2: Setup MySQL Database

### 2.1 Create Database

```bash
mysql -u root -p < extracted_data/schema.sql
```

### 2.2 Import Data

```bash
mysql -u root -p < extracted_data/import_data.sql
```

Or manually import CSVs:

```bash
mysql -u root -p your_database_name
```

```sql
LOAD DATA LOCAL INFILE 'extracted_data/TableName.csv'
INTO TABLE TableName
FIELDS TERMINATED BY ','
ENCLOSED BY '"'
LINES TERMINATED BY '\n'
IGNORE 1 ROWS;
```

## Step 3: Setup LAMP Web Application

### 3.1 Configure Apache

Copy the `webapp/` directory to your Apache document root:

```bash
# Linux
sudo cp -r webapp/ /var/www/html/myapp/

# Windows with XAMPP
copy webapp C:\xampp\htdocs\myapp\
```

### 3.2 Configure Database Connection

Edit `webapp/config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 3.3 Set Permissions (Linux)

```bash
sudo chown -R www-data:www-data /var/www/html/myapp/
sudo chmod -R 755 /var/www/html/myapp/
```

### 3.4 Enable Apache Rewrite Module

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

## Step 4: Access the Application

Open your browser and navigate to:

```
http://localhost/myapp/
```

Default login (you can change this):
- Username: admin
- Password: admin123

## Project Structure

```
msaccessmigrationdemo/
├── extract_access_data.py      # Data extraction script
├── requirements.txt            # Python dependencies
├── extracted_data/            # Extracted data (generated)
│   ├── schema.sql
│   ├── import_data.sql
│   └── *.csv
└── webapp/                    # LAMP application
    ├── index.php             # Main entry point
    ├── config/               # Configuration files
    ├── includes/             # PHP includes
    ├── api/                  # REST API endpoints
    ├── assets/               # CSS, JS, images
    └── views/                # HTML templates
```

## Development

The web application follows MVC-like structure:

- **Models**: `webapp/includes/models/` - Database operations
- **Views**: `webapp/views/` - HTML templates
- **Controllers**: `webapp/api/` - Business logic and API endpoints
- **Assets**: `webapp/assets/` - CSS, JavaScript, images

## Security Notes

1. Change default passwords immediately
2. Update database credentials in `config/database.php`
3. Enable HTTPS in production
4. Review and update `.htaccess` rules
5. Sanitize all user inputs (already implemented in base code)

## Troubleshooting

### Python extraction fails
- Ensure Access Database Engine is installed
- Make sure .accdb file is closed
- Check file permissions

### MySQL import fails
- Verify MySQL server is running
- Check user permissions: `GRANT ALL ON database.* TO 'user'@'localhost';`
- Ensure `local_infile` is enabled in MySQL config

### Web app shows blank page
- Check Apache error logs: `/var/log/apache2/error.log`
- Verify PHP is installed: `php -v`
- Check database connection settings

## Next Steps

1. Customize the UI in `webapp/views/`
2. Add business logic in `webapp/api/`
3. Implement additional features
4. Deploy to production server
5. Setup backups and monitoring
