# Ohjay Media Portfolio - Deployment Guide

This project is built with **React (TanStack Router + Tailwind CSS)** and a **Lightweight Native PHP Backend** that handles **RFC 7233 Byte-Range Video Streaming (`HTTP 206 Partial Content`)**, dynamic portfolio management, video uploads, and client inquiries.

---

## 📁 Project Deployment Architecture

When you deploy, your server's web root (`public_html` or `/var/www/html`) will have this structure:

```
public_html/ (or web root)
├── index.html                # Compiled frontend single-page application (from dist/)
├── assets/                   # Compiled CSS, JS, and optimized images (from dist/assets/)
├── favicon.png
├── logo.png
├── .htaccess                 # Apache rewrite rules (SPA routing, API routing, byte-ranges)
├── api/                      # PHP Backend API endpoints
│   ├── config.php
│   ├── VideoStream.php       # HTTP 206 Byte-Range streaming engine
│   ├── stream.php            # /api/stream.php
│   ├── reels.php             # /api/reels.php
│   ├── auth.php              # /api/auth.php
│   ├── upload.php            # /api/upload.php
│   ├── admin.php             # /api/admin.php
│   └── contact.php           # /api/contact.php
├── admin/                    # Studio Admin CMS
│   ├── index.php             # Accessible at /admin
│   └── admin.css
├── data/                     # JSON data files (reels, inquiries, auth)
│   ├── reels.json
│   └── messages.json
└── storage/                  # Uploaded video and poster storage
    ├── videos/
    └── posters/
```

---

## 🚀 How to Deploy

### Option A: Shared Hosting / cPanel (Most Common)

1. **Build the frontend:**
   ```bash
   npm run build
   ```
2. **Copy production files to your cPanel `public_html` directory:**
   - Upload everything inside the `dist/` folder directly to `public_html/`.
   - Upload the `api/`, `admin/`, `data/`, and `storage/` folders to `public_html/`.
   - Upload `.htaccess` to `public_html/`.
3. **Set Permissions:**
   - In cPanel File Manager, ensure `data/` and `storage/` (and their subfolders) have permissions set to `755` (or `775`) so PHP can save uploads.
4. **Access the Admin Portal:**
   - Navigate to `https://yourdomain.com/admin`
   - Default login: **`admin`** / **`OhjayMedia2026!`**
   - Click **🔑 Password** inside the dashboard to set your private password.

---

### Option B: VPS / Dedicated Server with Apache

1. **Build frontend:**
   ```bash
   npm run build
   ```
2. **Copy files to web root:**
   ```bash
   cp -r dist/* /var/www/html/
   cp -r api admin data storage /var/www/html/
   cp .htaccess /var/www/html/
   ```
3. **Ensure Apache `mod_rewrite` and `mod_headers` are enabled:**
   ```bash
   sudo a2enmod rewrite headers expires
   sudo systemctl restart apache2
   ```
4. **Set permissions for web server user (`www-data`):**
   ```bash
   sudo chown -R www-data:www-data /var/www/html/data /var/www/html/storage
   sudo chmod -R 775 /var/www/html/data /var/www/html/storage
   ```

---

### Option C: VPS with Nginx + PHP-FPM

1. Use the provided `nginx.conf.sample` file.
2. Point your Nginx `root` directive to your deployment directory.
3. Reload Nginx:
   ```bash
   sudo nginx -t && sudo systemctl reload nginx
   ```

---

## 💻 Local Development Workflow

Run both the PHP backend and Vite frontend simultaneously with a single command:

```bash
npm run dev
```

This will automatically launch:
- **`[PHP]` Backend:** `http://127.0.0.1:8000` (API & Video Streaming)
- **`[VITE]` Frontend:** `http://localhost:5173` (React Website with hot reload)

Open your browser:
- **Public Portfolio:** `http://localhost:5173`
- **Studio Admin Portal:** `http://localhost:5173/admin` (Sign in with `admin` / `OhjayMedia2026!`)

*(When you press `Ctrl + C`, both servers will shut down together cleanly).*

---

## 🎬 Video Upload Tips

- **Supported Formats:** `.mp4` (H.264 / AAC recommended for universal browser playback), `.webm`, `.mov`.
- **Recommended Aspect Ratio:** `9:16` (Vertical / Reel format) with resolution 1080x1920 or 720x1280.
- **Maximum File Size:** Configured for up to 500 MB per video.
