# Quick Commands Reference - Medi-Ecom

## 🔧 Local Development Commands

### Setup
```powershell
# Clone repository
git clone https://github.com/MRafayAhmed/Medical-Ecommerce-Platform.git
cd medi-ecom

# Install dependencies
composer install
npm install

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Build frontend assets
npm run build
```

### Development Server
```powershell
# Start development server (http://localhost:8000)
php artisan serve

# Watch for asset changes
npm run dev

# In separate terminal for both together:
# Terminal 1: php artisan serve
# Terminal 2: npm run dev
```

### Database
```powershell
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Seed database
php artisan db:seed

# Fresh migration (warning: loses data)
php artisan migrate:fresh

# Check migration status
php artisan migrate:status
```

### Cache & Optimization
```powershell
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### Testing
```powershell
# Run all tests
php artisan test

# Run specific test
php artisan test tests/Feature/SellerLoginTest.php

# Run with coverage
php artisan test --coverage
```

## 🐳 Docker Commands

### Setup with Docker
```bash
# Build and start services
docker-compose up -d

# Stop services
docker-compose down

# View logs
docker-compose logs -f app

# SSH into container
docker-compose exec app bash
```

### Inside Docker Container
```bash
# Run migrations
docker-compose exec app php artisan migrate

# Generate key
docker-compose exec app php artisan key:generate

# Clear cache
docker-compose exec app php artisan cache:clear

# Build assets
docker-compose exec app npm run build
```

## 🚀 GitHub & Deployment

### Push to GitHub
```powershell
# Add all files
git add .

# Commit changes
git commit -m "Your commit message"

# Push to main branch
git push origin main

# Check status
git status

# View commits
git log --oneline
```

### Generate APP_KEY for Render
```powershell
# Generate the key (do this locally first)
php artisan key:generate --show

# Copy the output and add to Render environment as APP_KEY
```

### Prepare for Deployment
```powershell
# Update dependencies
composer update
npm update

# Build assets for production
npm run build

# Verify no build errors
npm run build --report

# Test locally before pushing
php artisan serve

# Then push to GitHub
git push origin main
```

## 📊 Useful Laravel Commands

### Artisan Commands
```powershell
# List all available commands
php artisan list

# Make a new controller
php artisan make:controller SellerController

# Make a new model
php artisan make:model Seller

# Make a migration
php artisan make:migration create_sellers_table

# Make a seeder
php artisan make:seeder SellerSeeder

# Clear application cache
php artisan cache:clear

# Optimize application
php artisan optimize

# Show application info
php artisan about

# Tinker (interactive shell)
php artisan tinker
```

## 🔍 Debugging

### Laravel Logs
```powershell
# View logs in real-time
tail -f storage/logs/laravel.log

# Windows equivalent
Get-Content storage/logs/laravel.log -Tail 50 -Wait
```

### Common Issues & Fixes
```powershell
# Port already in use
php artisan serve --port=8001

# Permission issues
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Database connection error
# Check .env file credentials

# Assets not loading
php artisan storage:link

# View cache issues
php artisan view:clear

# All cache issues
php artisan optimize:clear
```

## 📦 Npm Commands

### Frontend Build
```bash
# Development build with watch
npm run dev

# Production build (optimized)
npm run build

# Preview production build
npm run preview

# Update dependencies
npm update

# Install new package
npm install package-name

# Remove package
npm remove package-name
```

## 🔐 Security Commands

### Generate Secure Keys
```powershell
# Laravel app key
php artisan key:generate

# Generate with show option (to copy)
php artisan key:generate --show

# For JWT (if using)
php artisan jwt:secret
```

## 📱 Testing URLs

### Local URLs
```
Seller Dashboard: http://localhost:8000/seller/login
Buyer Dashboard: http://localhost:8000/buyer/login
Admin Dashboard: http://localhost:8000/admin/login
Seller Orders: http://localhost:8000/seller/orders
Seller Inventory: http://localhost:8000/seller/inventory
```

### Production URLs (After Render Deploy)
```
Main: https://medi-ecom.onrender.com
Seller: https://medi-ecom.onrender.com/seller/login
Buyer: https://medi-ecom.onrender.com/buyer/login
Admin: https://medi-ecom.onrender.com/admin/login
```

## 📝 File Locations

```
├── Backend
│   ├── app/Http/Controllers/ → Controllers
│   ├── app/Models/ → Database models
│   ├── database/migrations/ → Database schemas
│   └── routes/web.php → All routes
│
├── Frontend
│   ├── resources/views/ → Blade templates
│   ├── resources/css/ → Stylesheets
│   ├── resources/js/ → JavaScript
│   └── public/images/ → Static images
│
├── Configuration
│   ├── .env → Environment variables
│   ├── render.yaml → Render config
│   ├── Dockerfile → Docker config
│   └── nginx.conf → Nginx config
│
└── Documentation
    ├── README.md → Project info
    ├── RENDER_DEPLOYMENT.md → Deployment guide
    └── DEPLOYMENT_CHECKLIST.md → Pre-deploy checklist
```

## 💡 Pro Tips

1. **Always test locally before pushing**
   ```powershell
   npm run build
   php artisan serve
   ```

2. **Keep dependencies updated**
   ```powershell
   composer update --dry-run
   npm update --save
   ```

3. **Use .env.example for tracking**
   - Never commit .env file
   - Keep .env.example updated with new variables

4. **Cache everything in production**
   ```powershell
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. **Monitor Render logs regularly**
   - Check error logs after deployment
   - Watch for memory/CPU spikes

## 🆘 Need Help?

- **Laravel Issues:** https://laravel.com/docs
- **Render Support:** https://render.com/support
- **GitHub Issues:** Open issue on repository
- **Email:** rafaa2524@gmail.com

---

**Version:** 1.0  
**Updated:** December 10, 2025  
**Status:** Ready for Production
