# Railway Deployment - Environment Variables

Anda perlu menambahkan environment variables berikut di Railway Dashboard:

## Required Environment Variables

### Application
```
APP_NAME=ERPSAAS
APP_ENV=production
APP_KEY=base64:YOUR_KEY_WILL_BE_AUTO_GENERATED
APP_DEBUG=false
APP_URL=https://your-app.railway.app
```

### Database (Railway MySQL Plugin)
Jika menggunakan Railway MySQL addon, variables ini otomatis di-set:
```
DB_CONNECTION=mysql
DB_HOST=${{MYSQL_HOST}}
DB_PORT=${{MYSQL_PORT}}
DB_DATABASE=${{MYSQL_DATABASE}}
DB_USERNAME=${{MYSQL_USER}}
DB_PASSWORD=${{MYSQL_PASSWORD}}
```

Atau gunakan database eksternal:
```
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=erpsaas
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

### Session & Cache
```
SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### Other Settings
```
LOG_CHANNEL=stack
LOG_LEVEL=error
FILESYSTEM_DISK=local
MAIL_MAILER=log
```

## Setup Steps di Railway

1. **Tambah MySQL Database** (opsional, bisa pakai database eksternal)
   - Klik "New" → "Database" → "Add MySQL"
   - Railway akan auto-generate `MYSQL_*` variables

2. **Set Environment Variables**
   - Pergi ke Settings → Variables
   - Tambahkan semua variables di atas
   - **PENTING**: `APP_KEY` akan di-generate otomatis saat deployment pertama

3. **Deploy**
   - Push code ke GitHub
   - Railway akan auto-deploy
   - Check logs untuk memastikan migration berjalan

4. **Verify Deployment**
   - Buka URL yang di-generate Railway
   - Pastikan aplikasi running tanpa error 500

## Troubleshooting

### Error 500 masih muncul?
1. Check Railway logs: `railway logs`
2. Pastikan database connection berhasil
3. Verify `APP_KEY` sudah di-generate
4. Check storage permissions

### Database Migration Failed?
```bash
railway run php artisan migrate --force
```

### Clear Cache Manual
```bash
railway run php artisan config:clear
railway run php artisan cache:clear
railway run php artisan view:clear
```
