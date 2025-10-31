# HoPE Beneficiaries and Tranche Payment Management System

A secure, enterprise-grade web application for managing household beneficiaries and tracking up to three payment tranches per household.

## Features

### Core Functionality
- **CSV Import System**: Validate headers, data types, formats, deduplicate by 'nidhh', preview changes, transactional commit, error reporting
- **CRUD Operations**: Complete beneficiary record management with audit trails
- **Tranche Management**: Track up to 3 payment tranches per household with status calculation
- **Search & Filter**: Advanced filtering by State, LGA, Ward, Community, TrancheStatus, date ranges
- **Analytics Dashboard**: KPIs, demographic charts, payment statistics
- **Export Capabilities**: CSV/Excel export with filtering options

### Security & Access Control
- **Role-Based Authentication**: Admin and StandardUser roles
- **Secure Sessions**: Session management with timeout and security headers
- **Password Security**: Hashing, strength validation, reset functionality
- **CSRF Protection**: Token-based protection for forms
- **Audit Trail**: Complete activity logging with user tracking

### Technical Features
- **Responsive Design**: Bootstrap 5 with mobile-optimized interface
- **Data Validation**: Comprehensive validation for all data types
- **Performance Optimized**: Pagination, indexing, efficient queries
- **Error Handling**: Graceful error handling with logging
- **File Processing**: Chunked processing for large CSV files

## Technology Stack

- **Backend**: Core PHP 8.0+
- **Database**: MySQL 8.0+
- **Frontend**: Bootstrap 5, JavaScript, Chart.js
- **Architecture**: MVC pattern with custom routing

## Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Web server (Apache/Nginx)
- Required PHP extensions: PDO, PDO_MySQL, JSON, mbstring, OpenSSL, Zip

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd beneficiaries-payments
   ```

2. **Configure environment**
   ```bash
   cp .env.example .env
   # Edit .env with your database and application settings
   ```

3. **Set up database**
   ```bash
   # Create database
   mysql -u root -p -e "CREATE DATABASE hope_beneficiaries;"
   
   # Import schema
   mysql -u root -p hope_beneficiaries < database/schema.sql
   
   # Import initial data
   mysql -u root -p hope_beneficiaries < database/init.sql
   
   # Optional: Import sample data for testing
   mysql -u root -p hope_beneficiaries < database/sample_data.sql
   ```

4. **Set permissions**
   ```bash
   chmod 755 uploads exports logs cache temp
   chown -R www-data:www-data uploads exports logs cache temp
   ```

5. **Configure web server**
   - Point document root to the application directory
   - Ensure mod_rewrite is enabled (Apache) or equivalent (Nginx)
   - Configure HTTPS (recommended for production)

## Configuration

### Environment Variables

Key configuration options in `.env`:

```env
# Database
DB_HOST=localhost
DB_NAME=hope_beneficiaries
DB_USER=your_username
DB_PASS=your_password

# Application
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Security
SESSION_LIFETIME=3600
PASSWORD_MIN_LENGTH=8
MAX_LOGIN_ATTEMPTS=5

# File Processing
MAX_UPLOAD_SIZE=52428800
CSV_BATCH_SIZE=1000
```

### Default Users

After running the initialization script, default users are created:

- **Admin**: username: `admin`, password: `admin123`
- **Demo User**: username: `demo_user`, password: `admin123`

**⚠️ Change default passwords immediately in production!**

## Usage

### CSV Import Format

The system expects CSV files with the following headers:

```csv
State,LGA,Ward,Community,nidhh,HouseHoldNo,HAddress,TrancheStatus,TotalAmount,FirstTrancheRecipient,FirstTrancheAccountNumber,FirstTrancheBankName,FirstTranchePaymentDate,FirstTranchePhone,FirstTrancheGender,FirstTrancheAge,FirstTrancheIDType,SecondTrancheRecipient,SecondTrancheAccountNumber,SecondTrancheBankName,SecondTranchePaymentDate,SecondTranchePhone,SecondTrancheGender,SecondTrancheAge,SecondTrancheIDType,ThirdTrancheRecipient,ThirdTrancheAccountNumber,ThirdTrancheBankName,ThirdTranchePaymentDate,ThirdTranchePhone,ThirdTrancheGender,ThirdTrancheAge,ThirdTrancheIDType
```

### Data Validation Rules

- **nidhh**: Required, unique, max 50 chars, alphanumeric
- **Account numbers**: Numeric, 10-20 digits
- **Phone**: E.164 format preferred, fallback 7-15 digits
- **Gender**: Male, Female, Other, Unknown
- **Age**: Integer 0-120
- **TrancheStatus**: NotStarted, Partial, Completed
- **TotalAmount**: Decimal ≥ 0

### User Roles & Permissions

#### Admin Role
- Full system access
- User management
- System configuration
- Data import/export
- All CRUD operations
- System logs and backups

#### StandardUser Role
- Dashboard access
- Beneficiary viewing and editing
- Tranche management
- Data export
- Limited import capabilities

## API Endpoints

The system provides REST-like endpoints for integration:

- `GET /api/beneficiaries` - List beneficiaries with filtering
- `GET /api/stats` - Dashboard statistics
- `GET /api/locations` - Location hierarchy data
- `GET /api/banks` - Bank list

## Database Schema

### Main Tables

- **beneficiaries**: Core beneficiary data with all tranche information
- **users**: System users and authentication
- **audit_log**: Complete activity audit trail
- **import_jobs**: CSV import tracking
- **export_jobs**: Export job tracking
- **banks**: Reference bank data
- **states/lgas**: Location reference data

### Key Indexes

- Primary: `nidhh` (beneficiaries)
- Location: `State`, `LGA`, `Ward`, `Community`
- Status: `TrancheStatus`
- Dates: Payment date fields
- Composite: Location combinations for efficient filtering

## Security Features

### Authentication
- Secure password hashing (PHP password_hash)
- Session management with timeout
- Failed login attempt tracking
- Account lockout protection

### Authorization
- Role-based access control
- Permission-based route protection
- CSRF token validation
- Input sanitization

### Data Protection
- SQL injection prevention (prepared statements)
- XSS protection (output escaping)
- File upload validation
- Audit trail for all changes

## Performance Optimization

### Database
- Proper indexing strategy
- Query optimization
- Connection pooling
- Pagination for large datasets

### File Processing
- Chunked CSV processing
- Background job support
- Memory-efficient streaming
- Progress tracking

### Caching
- Query result caching
- Session optimization
- Static asset optimization

## Monitoring & Maintenance

### Logging
- Application logs in `/logs`
- Error logging with context
- User activity tracking
- Performance monitoring

### Backup & Recovery
- Database backup utilities
- Automated backup scheduling
- Point-in-time recovery
- Data integrity checks

### Maintenance Tasks
- Audit log cleanup
- Session cleanup
- Database optimization
- Cache clearing

## Troubleshooting

### Common Issues

1. **Database Connection Failed**
   - Check database credentials in `.env`
   - Verify MySQL service is running
   - Check firewall settings

2. **File Upload Errors**
   - Check directory permissions
   - Verify `MAX_UPLOAD_SIZE` setting
   - Check PHP `upload_max_filesize`

3. **Session Issues**
   - Check session directory permissions
   - Verify session configuration
   - Clear browser cookies

4. **Import Failures**
   - Validate CSV format and headers
   - Check for duplicate NIDHH values
   - Review error logs for details

### Log Files
- Application: `/logs/app_YYYY-MM-DD.log`
- Errors: PHP error log
- Access: Web server access logs

## Development

### Code Structure
```
├── config/          # Configuration files
├── controllers/     # MVC Controllers
├── models/          # Data models
├── views/           # View templates
├── includes/        # Core classes and utilities
├── assets/          # CSS, JS, images
├── database/        # SQL schema and migrations
├── uploads/         # File uploads
├── exports/         # Generated exports
├── logs/            # Application logs
└── tests/           # Test files
```

### Coding Standards
- PSR-12 coding standards
- Comprehensive error handling
- Input validation and sanitization
- Proper documentation
- Security best practices

## Support

For technical support or questions:
- Review the troubleshooting section
- Check application logs
- Consult the database schema documentation
- Review the audit trail for data issues

## License

This project is proprietary software developed for the HoPE program.

## Version History

- **v1.0.0** - Initial release with core functionality
  - CSV import/export
  - Beneficiary management
  - Tranche tracking
  - User authentication
  - Analytics dashboard

