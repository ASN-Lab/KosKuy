# KosKuy Production Deployment Guide (Wasmer Edge)

## Prerequisites
- Wasmer CLI installed (`curl https://get.wasmer.io -sSfL | sh`)
- Wasmer account created (`wasmer.io/signup`)
- MySQL database ready (Wasmer-provided or external: TiDB Cloud, PlanetScale, AWS RDS)
- Custom domain with DNS access

---

## 1. Prepare Production Environment Variables

Copy `.env.production` and fill real values:

```bash
cp .env.production .env.wasmer
```

**Critical Variables:**
```env
APP_KEY=base64:...  # Generate: php artisan key:generate --show
APP_URL=https://yourdomain.com
DB_HOST=your-db-host.wasmer.io
DB_DATABASE=koskuy_production
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password
REVERB_HOST=yourdomain.com
MAIL_HOST=smtp.yourprovider.com
MAIL_USERNAME=your_smtp_user
MAIL_PASSWORD=your_smtp_pass
```

---

## 2. Build Assets (Already Done)

Assets sudah di-build via `npm run build`. Check `public/build/manifest.json` ada.

---

## 3. Clean Development Files

**Already cleaned:**
- ✅ `node_modules` removed
- ✅ `vendor` reinstalled with `--no-dev`
- ✅ Logs cleared
- ✅ Cache cleared

---

## 4. Create Production ZIP

```bash
zip -r koskuy-prod.zip . \
  -x ".git/*" \
  -x ".env" \
  -x ".env.example" \
  -x "node_modules/*" \
  -x "storage/logs/*.log" \
  -x "storage/framework/cache/*" \
  -x "storage/framework/sessions/*" \
  -x "storage/framework/views/*" \
  -x "bootstrap/cache/*.php" \
  -x ".phpunit.result.cache" \
  -x "tests/*" \
  -x "docs/*" \
  -x "*.md" \
  -x ".vscode/*" \
  -x ".idea/*"
```

**Included files:**
- `app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `scripts/`, `storage/`, `vendor/`
- `artisan`, `composer.json`, `composer.lock`, `wasmer.toml`, `vite.config.js`, `phpunit.xml`
- `deploy/app.yaml`, `.env.production` (template reference)

---

## 5. Login to Wasmer

```bash
wasmer login
```

Follow browser prompt to authenticate.

---

## 6. Set Secrets (Before Deploy)

```bash
# App secrets
wasmer app secrets create APP_KEY "base64:YOUR_GENERATED_KEY_HERE"
wasmer app secrets create APP_URL "https://yourdomain.com"

# Database
wasmer app secrets create DB_HOST "your-db-host.wasmer.io"
wasmer app secrets create DB_DATABASE "koskuy_production"
wasmer app secrets create DB_USERNAME "your_db_user"
wasmer app secrets create DB_PASSWORD "your_secure_password"

# Reverb (WebSocket)
wasmer app secrets create REVERB_APP_ID "your_reverb_id"
wasmer app secrets create REVERB_APP_KEY "your_reverb_key"
wasmer app secrets create REVERB_APP_SECRET "your_reverb_secret"
wasmer app secrets create REVERB_HOST "yourdomain.com"

# Mail
wasmer app secrets create MAIL_HOST "smtp.yourprovider.com"
wasmer app secrets create MAIL_USERNAME "your_smtp_user"
wasmer app secrets create MAIL_PASSWORD "your_smtp_password"
```

---

## 7. Deploy via Wasmer Dashboard (ZIP Upload)

1. Go to [Wasmer Dashboard](https://wasmer.io/apps)
2. Click **"New App"** → **"Upload ZIP"**
3. Upload `koskuy-prod.zip`
4. Select region: `US-East`, `EU-West`, or `Asia-Pacific` (closest to users)
5. Set app name: `koskuy`
6. Click **Deploy**

**Wait for deployment (~2-5 minutes).**

---

## 8. Post-Deployment: Run Migrations

After first deploy, run database setup:

```bash
wasmer ssh koskuy
php artisan migrate --force
php artisan db:seed --force --class=CategorySeeder
php artisan storage:link
exit
```

Or via Wasmer CLI (if `ssh` unavailable):
```bash
wasmer app exec koskuy -- php artisan migrate --force
```

---

## 9. Configure Custom Domain

1. In Wasmer dashboard: **Apps** → **koskuy** → **Domains**
2. Add domain: `yourdomain.com` and `www.yourdomain.com`
3. Copy provided DNS records (usually CNAME or A records)
4. Update DNS at your registrar:
   ```
   Type: CNAME
   Name: @ (or www)
   Value: koskuy.wasmer.app (example)
   TTL: 3600
   ```
5. Wait DNS propagation (~10-60 minutes)

---

## 10. Verify Deployment

```bash
# Health check
curl https://yourdomain.com/api/v1/categories

# Expected: JSON list of categories

# Web dashboard
curl -I https://yourdomain.com
# Expected: 200 OK
```

---

## 11. Monitor Logs

```bash
wasmer app logs koskuy --follow
```

Or via dashboard: **Apps** → **koskuy** → **Logs**

---

## 12. Troubleshooting

### Issue: 500 Internal Server Error
**Solution:** Check `.env` variables set correctly. Run `wasmer app secrets list` to verify.

### Issue: Database Connection Failed
**Solutions:**
- Verify DB host, user, password in secrets
- Whitelist Wasmer IPs in database firewall (check provider docs)
- Test connection: `wasmer ssh koskuy` → `php artisan tinker` → `DB::connection()->getPdo();`

### Issue: Assets Not Loading (404 on /build/*)
**Solution:** Verify `npm run build` ran before ZIP. Check `public/build/manifest.json` exists in ZIP.

### Issue: WebSocket (Reverb) Not Connecting
**Solutions:**
- Ensure `REVERB_SCHEME=https` and `REVERB_PORT=443` in production
- Check Wasmer allows WebSocket connections (default: enabled)
- Test: Browser DevTools → Network tab → WS filter → should see `wss://yourdomain.com` connection

### Issue: Permissions Error (storage/logs)
**Solution:** SSH into app and run:
```bash
chmod -R 775 storage bootstrap/cache
```

---

## 13. Redeploy (Updates)

1. Make code changes locally
2. Run `composer install --no-dev --optimize-autoloader` (if composer.lock changed)
3. Run `npm run build` (if assets changed)
4. Create new ZIP: `zip -r koskuy-prod-v2.zip ...` (same exclusions)
5. Upload via dashboard: **Apps** → **koskuy** → **Settings** → **Upload New Version**
6. Deployment auto-restarts app

---

## 14. Database Backups

**Automated:** Configure via database provider (TiDB Cloud, PlanetScale).

**Manual:**
```bash
wasmer ssh koskuy
mysqldump -h $DB_HOST -u $DB_USERNAME -p$DB_PASSWORD $DB_DATABASE > backup.sql
exit
```

---

## 15. Rollback

If deployment fails:
1. Go to **Apps** → **koskuy** → **Deployments**
2. Select previous working version
3. Click **Rollback**

---

## Important Notes

- **NO** `.env` file in ZIP (use secrets instead)
- **Storage:** Wasmer Edge filesystem is ephemeral. Use S3/Cloudflare R2 for user uploads in production.
- **Queue Worker:** Currently using `database` driver (sync). For production scale, use Redis + dedicated queue worker.
- **Reverb (WebSocket):** Works on Wasmer if app supports long-lived connections. Monitor connection stability.

---

## Commands Quick Reference

```bash
# Generate APP_KEY
php artisan key:generate --show

# Check secrets
wasmer app secrets list koskuy

# Update secret
wasmer app secrets update APP_KEY "new_value" koskuy

# SSH into app
wasmer ssh koskuy

# View logs
wasmer app logs koskuy --follow

# App status
wasmer app info koskuy
```

---

**Deployment Checklist:**
- [ ] `.env.production` filled with real values
- [ ] `APP_KEY` generated
- [ ] Database accessible from Wasmer
- [ ] Secrets set via `wasmer app secrets create`
- [ ] ZIP created (excludes `.git`, `node_modules`, `.env`)
- [ ] ZIP uploaded via dashboard
- [ ] Migrations ran (`php artisan migrate --force`)
- [ ] Custom domain DNS configured
- [ ] Health check passes (`curl https://yourdomain.com`)
- [ ] WebSocket connection tested (chat feature)

---

**Support:**
- Wasmer Docs: https://docs.wasmer.io/edge
- KosKuy Issues: https://github.com/ASN-Lab/KosKuy/issues
