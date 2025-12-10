# Complete Render Deployment Guide - Step by Step

## 📋 Overview

This guide will walk you through deploying your Medi-Ecom application to Render.com in approximately 15-20 minutes.

## ✅ Pre-Deployment Checklist

Before you start, ensure:
- [ ] All code is committed to GitHub
- [ ] GitHub repository is public
- [ ] `.env.production` file is created
- [ ] `render.yaml` file exists
- [ ] `build.sh` file exists
- [ ] All configuration files are in place

## 🚀 Step 1: Prepare Your Local Repository

### 1.1 Verify All Files Are Committed

```powershell
cd "c:\Users\LENOVO\OneDrive\Desktop\FYP\medi-ecom"

# Check git status
git status

# Add all changes
git add .

# Commit
git commit -m "Prepare for Render deployment - Add all configuration files"

# Push to GitHub
git push origin main
```

### 1.2 Verify on GitHub

- Visit https://github.com/MRafayAhmed/Medical-Ecommerce-Platform
- Confirm all files are visible:
  - ✅ render.yaml
  - ✅ build.sh
  - ✅ .env.production
  - ✅ Dockerfile
  - ✅ docker-compose.yml
  - ✅ nginx.conf
  - ✅ All view files

## 🌐 Step 2: Create Render Account

1. Visit https://render.com
2. Click "Sign Up"
3. Choose "Sign up with GitHub"
4. Authorize Render to access your GitHub account
5. Verify email address

## 🔧 Step 3: Deploy Web Service

### 3.1 Create New Web Service

1. Dashboard → Click "New +"
2. Select "Web Service"
3. Choose "Build and deploy from a Git repository"
4. Click "Connect GitHub" if not already connected
5. Find and select `Medical-Ecommerce-Platform`

### 3.2 Configure Service Settings

**Service Name:** `medi-ecom`

**Environment:** `PHP`

**Region:** Choose closest region to your users

**Branch:** `main`

**Build Command:**
```bash
composer install --no-dev --optimize-autoloader && npm install && npm run build && php artisan key:generate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache
```

**Start Command:**
```bash
php artisan serve --host=0.0.0.0 --port=$PORT
```

**Plan:** Free tier (750 hours/month) or upgrade if needed

**Instance Count:** 1

### 3.3 Add Environment Variables

Click "Advanced" → "Add Environment Variable" for each:

| Variable | Value | Note |
|----------|-------|------|
| `APP_NAME` | `Medi-Ecom` | Application name |
| `APP_ENV` | `production` | Production environment |
| `APP_DEBUG` | `false` | No debug in production |
| `APP_URL` | `https://medi-ecom.onrender.com` | Will update after deploy |
| `LOG_CHANNEL` | `stack` | Logging channel |
| `CACHE_DRIVER` | `file` | Cache driver |
| `SESSION_DRIVER` | `file` | Session driver |
| `QUEUE_CONNECTION` | `sync` | Queue driver |

**Important:** Leave these empty for now (will fill after database created):
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

### 3.4 Generate APP_KEY

Before proceeding, generate the key locally:

```powershell
# Run locally to get the key
php artisan key:generate --show

# Output will look like: base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxx
# Copy this value
```

Add to Render environment variables:
- **Key:** `APP_KEY`
- **Value:** `base64:xxxxx` (paste from above)

### 3.5 Save and Deploy

1. Click "Create Web Service"
2. Deployment starts automatically
3. Wait for "Deploy live" status (usually 2-3 minutes)

**Note:** It will likely fail due to missing database. That's okay, we'll fix it next.

## 💾 Step 4: Create MySQL Database

### 4.1 Create Database Service

1. Dashboard → Click "New +"
2. Select "MySQL"
3. Configure:
   - **Name:** `medi-ecom-db`
   - **Region:** Same as web service
   - **Database:** `medi_ecom`
   - **Plan:** Free tier

4. Click "Create MySQL"
5. Wait for it to finish (takes 2-3 minutes)

### 4.2 Copy Database Credentials

Once created, click on the database and copy:
- **Host:** `mysql.render.com` (or provided host)
- **Port:** `3306`
- **Database:** `medi_ecom`
- **Username:** `admin` (or provided username)
- **Password:** Copy the password

## ⚙️ Step 5: Link Database to Web Service

### 5.1 Add Database Credentials to Web Service

1. Go back to your Web Service (`medi-ecom`)
2. Click "Environment"
3. Add these variables:

| Variable | Value |
|----------|-------|
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | Copied from database credentials |
| `DB_PORT` | `3306` |
| `DB_DATABASE` | `medi_ecom` |
| `DB_USERNAME` | Copied from database credentials |
| `DB_PASSWORD` | Copied from database credentials |

### 5.2 Redeploy Service

1. Go to "Deployments" tab
2. Click "Manual Deploy"
3. Select "Deploy latest commit"
4. Wait for deployment to complete

## 🔍 Step 6: Verify Deployment

### 6.1 Check Service Status

- [ ] Web service shows "Live" (green)
- [ ] Database shows "Available" (green)
- [ ] Both in same region

### 6.2 Check Deployment Logs

1. Click on web service
2. Go to "Logs" tab
3. Look for "Build successful" and "Running migrations"
4. No errors should appear

### 6.3 Test the Application

1. Copy the service URL (e.g., `https://medi-ecom.onrender.com`)
2. Visit in browser
3. You should see a Laravel page

## 🧪 Step 7: Run Migrations

### 7.1 Access Render Shell

1. Web Service → "Shell" tab
2. You'll get a terminal in the container

### 7.2 Run Migrations

```bash
php artisan migrate
```

Output should show:
```
Migrating: 2024_01_01_000000_create_users_table
Migrated: 2024_01_01_000000_create_users_table
...
```

### 7.3 Seed Database (Optional)

```bash
php artisan db:seed
```

## ✨ Step 8: Test Your Application

### 8.1 Test URLs

Open these in your browser:

1. **Main App**
   ```
   https://medi-ecom.onrender.com
   ```

2. **Seller Login**
   ```
   https://medi-ecom.onrender.com/seller/login
   ```

3. **Buyer Login**
   ```
   https://medi-ecom.onrender.com/buyer/login
   ```

4. **Admin Login**
   ```
   https://medi-ecom.onrender.com/admin/login
   ```

### 8.2 Test Demo Login Buttons

- [ ] Click "Demo Login" button on seller page
- [ ] Should redirect to seller dashboard
- [ ] Verify all elements load
- [ ] Check search bar is visible
- [ ] Verify CSS/JS files loaded

### 8.3 Check Browser Console

- [ ] F12 to open developer tools
- [ ] Go to "Console" tab
- [ ] Should have NO errors
- [ ] Check "Network" tab - all files loaded

### 8.4 Test Responsiveness

- [ ] Desktop view (1920px) - works
- [ ] Tablet view (768px) - works
- [ ] Mobile view (375px) - works

## 🎨 Step 9: Configure Custom Domain (Optional)

### 9.1 Add Custom Domain

1. Web Service → Settings
2. Scroll to "Custom Domain"
3. Enter your domain (e.g., `medi-ecom.com`)
4. Click "Add Domain"

### 9.2 Update DNS Records

Option A - Use Render Nameservers:
```
ns1.render.com
ns2.render.com
ns3.render.com
ns4.render.com
```

Option B - Use CNAME (if using existing registrar):
```
CNAME: your-domain.com → medi-ecom.onrender.com
```

### 9.3 Wait for SSL Certificate

- Render automatically provisions SSL
- Wait 5-10 minutes for certificate
- Domain should work with HTTPS

## 📊 Step 10: Enable Monitoring

### 10.1 Monitor Logs

1. Web Service → Logs
2. Watch in real-time for errors
3. Check after each deployment

### 10.2 Check Metrics

1. Web Service → Metrics
2. Monitor:
   - Memory usage
   - CPU usage
   - Request count
   - Response times

### 10.3 Setup Alerts (Optional - Paid feature)

1. Settings → Alerts
2. Create alerts for:
   - Memory threshold
   - CPU threshold
   - Deployment failures

## 🔄 Step 11: Auto-Deploy Configuration

### 11.1 Enable Auto-Deploy

1. Web Service → Settings
2. Scroll to "Auto-Deploy"
3. Choose "Yes"
4. Select branch: `main`

Now, every push to GitHub will automatically deploy!

### 11.2 Test Auto-Deploy

1. Make small change locally
   ```powershell
   # Make a change to any file
   git add .
   git commit -m "Test auto-deploy"
   git push origin main
   ```

2. Watch deployments
   - Should start automatically
   - Should complete in 5-10 minutes

## ✅ Success Verification Checklist

- [ ] Web service is "Live" (green)
- [ ] Database is "Available" (green)
- [ ] Application loads at main URL
- [ ] All dashboard pages accessible
- [ ] CSS and JavaScript loaded
- [ ] Search bar functional
- [ ] Demo login buttons work
- [ ] No console errors
- [ ] Responsive design working
- [ ] SSL certificate active (green lock)

## 🐛 Troubleshooting

### Problem: 502 Bad Gateway

**Solution:**
```bash
# In Render shell
php artisan cache:clear
php artisan config:clear
php artisan optimize
```

### Problem: Database Connection Error

**Solution:**
- Verify DB credentials in environment
- Test connection: `php artisan tinker`
- Run migrations again

### Problem: Assets (CSS/JS) Not Loading

**Solution:**
```bash
# In Render shell
php artisan storage:link
npm run build
```

### Problem: Migrations Failed

**Solution:**
```bash
# In Render shell
php artisan migrate:status
php artisan migrate:reset
php artisan migrate
```

### Problem: Too Many Requests

**Solution:**
- Upgrade to paid plan
- Implement caching
- Optimize queries

## 📈 Performance Optimization

After deployment, implement:

```powershell
# In Render shell

# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize

# Clear any existing caches
php artisan cache:clear
php artisan view:clear
```

## 📞 Support & Resources

- **Render Docs:** https://render.com/docs
- **Laravel Docs:** https://laravel.com/docs
- **GitHub Help:** https://docs.github.com
- **Community:** Stack Overflow, Laravel Discord

## 🎉 Congratulations!

Your Medi-Ecom application is now live on Render!

### Next Steps:
1. ✅ Share URL with team
2. ✅ Test on real devices
3. ✅ Monitor performance
4. ✅ Plan scaling if needed
5. ✅ Setup automated backups
6. ✅ Configure email notifications

---

**Deployment Date:** December 10, 2025  
**Status:** ✅ Production Ready  
**Estimated Time:** 15-20 minutes
