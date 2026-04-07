# Deployment Guide

## Railway (recommended for demo)

### 1. Push to GitHub
```bash
git init
git add .
git commit -m "Initial commit"
gh repo create reservations-saas --public --push
```

### 2. Deploy on Railway
1. Go to [railway.app](https://railway.app)
2. "New Project" → "Deploy from GitHub repo"
3. Select your repo
4. Railway auto-detects the Dockerfile
5. Add environment variables:
   - `APP_KEY` = run `php artisan key:generate --show` locally and paste
   - `APP_URL` = your Railway URL (shown after first deploy)
6. Deploy

### 3. Access
- Widget: `https://YOUR_APP.up.railway.app/book/bella-italia`
- Owner login: `https://YOUR_APP.up.railway.app/login`
- Admin panel: `https://YOUR_APP.up.railway.app/admin`

### Test accounts
| Role | Email | Password |
|---|---|---|
| Owner | test@example.com | password |
| Admin | admin@example.com | password |
| Staff | janek@wisniewski.pl | janek1234 |

---

## Render (alternative)

### 1. Create render.yaml
Already included. Push to GitHub and connect Render.

### 2. Environment
Same variables as Railway.

---

## Local with Docker

```bash
docker build -t restaurantbook .
docker run -p 8000:8000 -e APP_KEY=base64:YOUR_KEY restaurantbook
```

---

## Notes
- Demo uses SQLite (file-based, no external DB needed)
- Emails go to `storage/logs/laravel.log` (log driver)
- Queue runs synchronously (sync driver)
- For production: use MySQL, Redis, Mailgun, queue worker
