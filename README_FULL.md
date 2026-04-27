# SoftLogic - Comprehensive HR & Payroll Management System

![Laravel](https://img.shields.io/badge/Laravel-12.41-red?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=flat-square)
![Status](https://img.shields.io/badge/Status-Production%20Ready-brightgreen?style=flat-square)

## Overview

**SoftLogic** is an enterprise-grade Human Resource Management (HRM) and Payroll Processing System built with Laravel, Livewire, and Tailwind CSS. It provides comprehensive tools for managing employees, contracts, payroll, attendance, leaves, and shifts.

## Key Features

### Employee Management
- Create and manage employee records
- Store personal and professional information
- Track employment history
- Auto-fill designations and departments

### Contract Management  
- Create employment contracts
- Define contract duration and compensation
- Support monthly and daily rates
- Store contract terms and details

### Payroll Processing
- Calculate monthly and daily payroll
- Process salary payments
- Generate payroll reports
- Track payment history

### Attendance & Shifts
- Real-time check-in/check-out system
- Shift scheduling and assignments
- Shift swap management
- Attendance analytics

### Leave Management
- Leave policy configuration
- Leave request submission and approval
- Leave balance tracking
- Multiple leave types support

### Department & Designation
- Organizational structure management
- Department creation and management
- Role and designation definition
- Employee assignment to roles

## Tech Stack

- **Backend**: Laravel 12.41, PHP 8.2+
- **Frontend**: Livewire v3, Blade Templates, Tailwind CSS
- **Database**: MySQL 8.0+
- **Components**: Flux UI Components
- **Real-time**: Livewire Reactive Components

## Installation

### Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & npm

### Setup Steps

1. Clone repository:
   ```bash
   git clone https://github.com/yourusername/softlogic.git
   cd softlogic
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install
   ```

3. Setup environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure database in `.env`

5. Run migrations:
   ```bash
   php artisan migrate:refresh --seed
   ```

6. Build assets:
   ```bash
   npm run build
   ```

7. Start server:
   ```bash
   php artisan serve
   ```

Access at: `http://127.0.0.1:8000`

## Default Login

- Email: admin@example.com
- Password: password

## Project Structure

```
softlogic/
├── app/
│   ├── Http/Controllers/
│   ├── Livewire/Admin/
│   ├── Models/
│   └── Traits/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/livewire/admin/
│   └── css/
├── routes/
│   ├── web.php
│   └── api.php
└── config/
```

## Core Modules

1. **Authentication** - User login, registration, password reset
2. **Company Management** - Multi-tenant support
3. **Employee Management** - CRUD operations
4. **Contract Module** - Contract creation and tracking
5. **Payroll Module** - Salary calculation and processing
6. **Attendance Module** - Check-in/check-out and tracking
7. **Leave Management** - Leave requests and approvals
8. **Shift Management** - Shift scheduling and assignments

## Database Tables

- users
- companies
- departments
- designations
- employees
- contracts
- attendances
- payrolls
- shifts
- leaves
- leave_policies
- permissions
- role_permissions

## API Endpoints

### Authentication
- POST /login - User login
- POST /logout - User logout
- POST /register - User registration

### Employees
- GET /employees - List employees
- POST /employees - Create employee
- GET /employees/{id}/edit - Edit employee

### Contracts
- GET /contracts - List contracts
- POST /contracts - Create contract
- GET /contracts/{id}/edit - Edit contract

### Attendance
- GET /attendance - Attendance list
- POST /attendance/check-in - Check in
- POST /attendance/check-out - Check out

### Payroll
- GET /payrolls - List payrolls
- GET /payrolls/{id}/show - View payroll

### Shifts
- GET /shifts - List shifts
- POST /shifts - Create shift
- GET /shifts/{id}/edit - Edit shift

## Configuration

### Environment Setup
Configure `.env` with:
- Database credentials
- Mail configuration
- Cache settings
- App settings

### Database Configuration
Edit `config/database.php` for MySQL settings

## Testing

Run tests:
```bash
php artisan test
```

Run specific test:
```bash
php artisan test --filter=EmployeeTest
```

## Deployment

### Production Checklist
- Set APP_ENV=production
- Set APP_DEBUG=false
- Generate app key
- Run migrations
- Cache routes and configuration
- Set up SSL certificate
- Configure backups
- Set up monitoring

### Cronjobs
```bash
* * * * * cd /path/to/softlogic && php artisan schedule:run
```

## Security

- CSRF protection
- SQL injection prevention
- XSS protection
- Password hashing with bcrypt
- Permission-based access control
- Environment variables for sensitive data

## Support

- Documentation: https://docs.softlogic.io
- Issues: https://github.com/softlogic/softlogic/issues
- Email: support@softlogic.com

## Contributing

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Submit pull request

## License

MIT License - See LICENSE file

## Credits

Developed by: Engr. Sabbir Hossen

## Project Stats

- Lines of Code: 15,000+
- Database Tables: 20+
- API Endpoints: 50+
- Livewire Components: 30+
- Performance: <200ms avg response

---

**Version**: 1.0.0  
**Status**: Production Ready  
**Last Updated**: April 2025
