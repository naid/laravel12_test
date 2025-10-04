# Laravel Docker Test Environment

A complete Laravel development environment running in Docker containers, ready for testing and GitHub deployment.

## 🚀 Features

- **Laravel 10** with PHP 8.2
- **MySQL 8.0** database
- **Nginx** web server
- **phpMyAdmin** for database management
- **Docker Compose** for easy orchestration
- **Git** ready for version control

## 📋 Prerequisites

- Docker Desktop installed and running
- Git (for version control)

## 🛠️ Quick Start

### 1. Clone and Setup

```bash
# Clone the repository
git clone <your-repo-url>
cd laravel_test

# Copy environment file
copy env.example .env
```

### 2. Start the Environment

```bash
# Build and start all containers
docker-compose up -d --build

# Install Laravel dependencies
docker-compose exec app composer install

# Generate application key
docker-compose exec app php artisan key:generate

# Run database migrations
docker-compose exec app php artisan migrate
```

### 3. Access the Application

- **Laravel App**: http://localhost:8080
- **phpMyAdmin**: http://localhost:8081
- **Database**: localhost:3306

## 🐳 Docker Services

| Service        | Container          | Port | Description          |
| -------------- | ------------------ | ---- | -------------------- |
| **app**        | laravel-app        | 9000 | PHP-FPM with Laravel |
| **nginx**      | laravel-nginx      | 8080 | Web server           |
| **db**         | laravel-mysql      | 3306 | MySQL database       |
| **phpmyadmin** | laravel-phpmyadmin | 8081 | Database management  |

## 📁 Project Structure

```
laravel_test/
├── app/                    # Laravel application code
├── bootstrap/              # Application bootstrap files
├── config/                 # Configuration files
├── database/               # Database migrations and seeders
├── docker/                 # Docker configuration
│   ├── nginx/             # Nginx configuration
│   └── php/               # PHP configuration
├── public/                 # Web root
├── resources/              # Views, assets, etc.
├── routes/                 # Route definitions
├── storage/                # File storage
├── tests/                  # Test files
├── .env.example           # Environment template
├── .gitignore             # Git ignore rules
├── artisan                # Laravel command line tool
├── composer.json          # PHP dependencies
├── Dockerfile             # PHP container definition
├── docker-compose.yml     # Docker services orchestration
└── README.md              # This file
```

## 🔧 Development Commands

### Docker Commands

```bash
# Start all services
docker-compose up -d

# Stop all services
docker-compose down

# View logs
docker-compose logs -f

# Rebuild containers
docker-compose up -d --build

# Access app container
docker-compose exec app bash

# Access database
docker-compose exec db mysql -u laravel -p laravel_test
```

### Laravel Commands

```bash
# Run inside app container
docker-compose exec app php artisan [command]

# Common Laravel commands
docker-compose exec app php artisan migrate
docker-compose exec app php artisan make:controller ExampleController
docker-compose exec app php artisan make:model Example
docker-compose exec app php artisan route:list
docker-compose exec app php artisan tinker
```

### Composer Commands

```bash
# Install dependencies
docker-compose exec app composer install

# Add new package
docker-compose exec app composer require package/name

# Update dependencies
docker-compose exec app composer update
```

## 🗄️ Database Configuration

The database is pre-configured with:

- **Host**: db (container name)
- **Port**: 3306
- **Database**: laravel_test
- **Username**: laravel
- **Password**: laravel
- **Root Password**: root

## 🔐 Environment Variables

Key environment variables in `.env`:

```env
APP_NAME=Laravel
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel_test
DB_USERNAME=laravel
DB_PASSWORD=laravel
```

## 📝 Adding to GitHub

### 1. Create GitHub Repository

1. Go to GitHub and create a new repository
2. Don't initialize with README (we already have one)

### 2. Push to GitHub

```bash
# Add all files
git add .

# Commit changes
git commit -m "Initial Laravel Docker setup"

# Add remote origin (replace with your repo URL)
git remote add origin https://github.com/yourusername/laravel_test.git

# Push to GitHub
git push -u origin main
```

### 3. Clone on Another Machine

```bash
# Clone the repository
git clone https://github.com/yourusername/laravel_test.git
cd laravel_test

# Copy environment file
copy env.example .env

# Start the environment
docker-compose up -d --build
```

## 🧪 Testing

```bash
# Run Laravel tests
docker-compose exec app php artisan test

# Run specific test
docker-compose exec app php artisan test --filter TestName
```

## 🐛 Troubleshooting

### Common Issues

1. **Port already in use**

   ```bash
   # Check what's using the port
   netstat -ano | findstr :8080

   # Kill the process or change port in docker-compose.yml
   ```

2. **Permission issues**

   ```bash
   # Fix storage permissions
   docker-compose exec app chmod -R 775 storage bootstrap/cache
   ```

3. **Database connection issues**

   ```bash
   # Check if database is running
   docker-compose ps

   # Restart database
   docker-compose restart db
   ```

4. **Container won't start**

   ```bash
   # Check logs
   docker-compose logs app

   # Rebuild containers
   docker-compose down
   docker-compose up -d --build
   ```

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Happy coding! 🎉**

