

# URL Shortener Service

A multi-role URL shortening service built with Laravel featuring role-based access control and invitation system.

## 🚀 Features

- **Multi-Role Authentication**: SuperAdmin, Admin, Member, Sales, Manager
- **URL Shortening**: Create and manage shortened URLs
- **Role-Based Access Control**: Granular permissions for each role
- **Invitation System**: Controlled user invitation flow
- **Secure URL Resolution**: Authentication-required URL redirection

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- MySQL 5.7

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/url-shortener.git
cd url-shortener
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=url_shortener
DB_USERNAME=root
DB_PASSWORD=

```

### 5. Database Setup
```bash
# Create database (for MySQL)
php artisan db:create

# Run migrations
php artisan migrate

# Seed database with SuperAdmin
php artisan db:seed
```





### 6. Storage Permissions
```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

### 7. Serve the Application
```bash
# Development server
php artisan serve
```

## 👥 Default Credentials

| Role       | Name         | Email                  | Password       |
|------------|--------------|-----------------------|-----------------|
| SuperAdmin | Super Admin  | super_admin@gmail.com  | SuperAdmin@123 |
| Admin      | Admin User   | admin@gmail.com        | Admin@123      |
| Member     | Member User  | member@gmail.com       | Member@123     |
| Sales      | Sales User   | sales@gmail.com        | Sales@123      |
| Manager    | Manager User | manager@gmail.com      | Manager@123    |



## 🗄️ Database Schema

### Tables
1. **users** - User accounts with roles
2. **roles** - Available roles (SuperAdmin, Admin, Member, Sales, Manager)
3. **companies** - Company/organization data
4. **short_urls** - URL shortening records
5. **invitations** - User invitation records
6. **role_user** - User-role pivot table


## 🔐 Role Permissions Matrix

### URL Creation
| Role | Can Create URLs |
|------|-----------------|
| SuperAdmin | ❌ No |
| Admin | ❌ No |
| Member | ❌ No |
| Sales | ✅ Yes (assumed) |
| Manager | ✅ Yes (assumed) |

### URL Visibility 
| Role | Visibility Scope |
|------|-----------------|
| SuperAdmin | ❌ Cannot see all URLs |    : I added where('company_id', 0), so SuperAdmin cannot see all URLs; only URLs with company_id = 0 are visible to them.
| Admin | ✅ URLs NOT from their company |  :  If only one company exists in the system, it is not tied to a particular user. In this case, an Admin can still access URLs from that company if it exists in the system. 
| Member | ✅ URLs NOT created by themselves :   All short links created by other users are visible and displayed correctly.



## 📞 Support
