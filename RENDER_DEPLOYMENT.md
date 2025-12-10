# Render Deployment Guide for Medi-Ecom

## Quick Start Deployment Steps

### 1. Connect GitHub Repository to Render

1. Visit https://render.com
2. Sign in with GitHub account
3. Click "New +" → "Web Service"
4. Select "Deploy existing repository"
5. Choose `Medical-Ecommerce-Platform` repository
6. Click "Connect"

### 2. Configure Web Service

**Service Name:** `medi-ecom`

**Environment:** `PHP`

**Build Command:**
```bash
composer install --no-dev && npm install && npm run build && php artisan key:generate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan migrate --force
```

**Start Command:**
```bash
php artisan serve --host=0.0.0.0 --port=$PORT
```

**Plan:** Free (750 hours/month) or Paid upgrade

### 3. Add Environment Variables

In Render Dashboard → Web Service → Environment:

```
APP_NAME=Medi-Ecom
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-app.onrender.com
APP_KEY=base64:xxxxx (generate locally first)

DB_CONNECTION=mysql
DB_HOST=mysql.render.com (from MySQL service)
DB_PORT=3306
DB_DATABASE=medi_ecom
DB_USERNAME=your_username
DB_PASSWORD=your_password

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_DRIVER=sync
```

### 4. Create MySQL Database on Render

1. Dashboard → "New +" → "MySQL"
2. **Name:** `medi-ecom-db`
3. **Region:** Choose closest region
4. **Plan:** Free tier
5. Click "Create MySQL"
6. Copy credentials and add to Web Service environment

### 5. Generate APP_KEY Locally

Before deploying, generate the key:

```powershell
php artisan key:generate --show
```

Copy the output and paste in Render environment as `APP_KEY`

### 6. Deploy

1. Push changes to GitHub:
```powershell
git add .
git commit -m "Prepare for Render deployment"
git push origin main
```

2. Render automatically detects push
3. Deployment starts automatically
4. Check "Deployments" tab for progress
5. Wait for success message

### 7. Verify Deployment

Once deployed (usually 5-10 minutes):

```
✅ https://medi-ecom.onrender.com
✅ https://medi-ecom.onrender.com/seller/login
✅ https://medi-ecom.onrender.com/buyer/login
✅ Test demo login buttons
```

## Troubleshooting

### 502 Bad Gateway
- Check build logs for errors
- Verify database connection
- Ensure APP_KEY is set
- Check all environment variables

### CSS/JS Not Loading
```bash
# SSH into Render shell and run:
php artisan storage:link
php artisan view:clear
npm run build
```

### Database Connection Error
- Verify DB credentials
- Check MySQL service is running
- Ensure database user has permissions
- Run migrations manually via shell

### Build Fails
- Check Node version compatibility
- Verify Composer packages install locally
- Check npm build succeeds locally
- Review build logs on Render

## Post-Deployment Monitoring

1. **Logs Tab:** Real-time application logs
2. **Metrics Tab:** CPU, memory, requests
3. **Settings Tab:** Configure domains, scaling
4. **Environment Tab:** Manage environment variables

## Custom Domain Setup

1. Dashboard → Custom Domain
2. Add your domain
3. Update DNS records:
   - CNAME: point to Render's domain
   - Or use Render's nameservers

## Continuous Deployment

Render automatically redeploys when you:
- Push to GitHub
- Merge pull requests
- Update branches

Disable in Settings if needed.

## Backup & Database Management

### Backup Database
```bash
# Via Render shell
mysqldump -h$DB_HOST -u$DB_USERNAME -p$DB_PASSWORD $DB_DATABASE > backup.sql
```

### Restore Database
```bash
# Via Render shell
mysql -h$DB_HOST -u$DB_USERNAME -p$DB_PASSWORD $DB_DATABASE < backup.sql
```

## Performance Tips

1. Use `php artisan optimize`
2. Enable view caching
3. Cache routes
4. Use async jobs for long operations
5. Implement database indexing

## Support & Resources

- Render Docs: https://render.com/docs
- Laravel Docs: https://laravel.com/docs
- GitHub Issues: Report deployment issues
- Render Support: support@render.com
