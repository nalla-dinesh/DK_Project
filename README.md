# SHHIMMERSIP AQUA — Dynamic Website & Admin Panel (CodeIgniter 4 MVC)

**Brand:** SHHIMMERSIP AQUA (*Love For Purity*) — **Vishwapream Foods pvt ltd**  
**Framework:** CodeIgniter **4.7.7** (strict **Model–View–Controller only**, no HMVC/Service layers, no Composer required — official `system/ThirdParty` bundled)  
**Frontend:** HTML5, Bootstrap 5.3.3, jQuery 3.7.1, Bootstrap Icons 1.11.3 (all local/offline-ready)  
**Database:** MySQL 8.0+ / MariaDB 10.4+ (InnoDB, `utf8mb4_unicode_ci`) — plus CI4 Migrations & Seeder

---

## 1. Requirements
- **PHP `>= 8.2`** (XAMPP 8.2+ or Laragon 6+ or PHP 8.2/8.3/8.4)
- Required PHP extensions enabled in `php.ini`:
  - `intl` *(important: often commented out by default in XAMPP — uncomment `extension=intl`!)*
  - `mbstring`
  - `mysqli`
  - `fileinfo`
  - `gd`
- MySQL / MariaDB (included with XAMPP)
- Apache with `mod_rewrite` enabled (or `php spark serve`)

---

## 2. Quick Setup on XAMPP (Windows / macOS / Linux)

1. **Extract** the `shhimmersip-ci4` folder into `C:\xampp\htdocs\shhimmersip-ci4\`.
2. **Enable `intl` in PHP** (one-time XAMPP check):
   - Open XAMPP Control Panel → Apache → **Config** → `PHP (php.ini)`.
   - Search for `;extension=intl` and remove the leading `;` so it reads `extension=intl`.
   - Save and restart Apache.
3. **Create & Import the Database** (pick Option A or B):
   - **Option A — phpMyAdmin (easiest):**
     1. Start **Apache** and **MySQL** in XAMPP.
     2. Open `http://localhost/phpmyadmin`.
     3. Click **Import** → select `database/shhimmersip.sql` → click **Go**.  
        *(It automatically creates `shhimmersip_db`, all 11 tables, foreign keys, and initial demo data.)*
   - **Option B — CI4 Migrations & Seeder:**
     ```bash
     # First create an empty database named "shhimmersip_db" in phpMyAdmin
     cd C:\xampp\htdocs\shhimmersip-ci4
     php spark migrate
     php spark db:seed InitialSeeder
     ```
4. **Configure `.env`:**
   - The ZIP includes a ready-to-use `.env` copied from `.env.example` (`root`, blank password, database `shhimmersip_db`).
   - If your MySQL has a password, open `.env` and update `database.default.password`.
5. **Open in Browser:**
   - **Via XAMPP Apache:** `http://localhost/shhimmersip-ci4/public/`
   - **Or via Spark built-in server:**
     ```bash
     cd C:\xampp\htdocs\shhimmersip-ci4
     php spark serve
     ```
     Then open `http://localhost:8080/`
6. **Admin Panel Login:**
   - Open `/admin/login` (e.g. `http://localhost/shhimmersip-ci4/public/admin/login` or `http://localhost:8080/admin/login`).
   - *(Note: The public footer intentionally does NOT link to `/admin/login` for security.)*
   - **Email:** `admin@shhimmersip.com`
   - **Password:** `Admin@1234`
   - **Immediately change the password** after logging in via **Admin → Change Password** (`/admin/password`).

---

## 3. Feature-to-MVC Architecture Map

| # | Brief Requirement | Model(s) | Controller(s) | Views |
|---|---|---|---|---|
| 1 | Website basic details, logo, social media, **multiple branches**, description, **WhatsApp floating button** (with Home-only toggle) | `SettingModel`, `BranchModel` | `Admin\SettingController`, `Admin\BranchController`, `HomeController` | `admin/settings.php`, `admin/branch_form.php`, `layouts/frontend.php`, `frontend/contact.php` |
| 2A | **Image Gallery** CRUD + category filter + lightbox | `GalleryImageModel` | `Admin\ImageGalleryController`, `GalleryController` | `admin/gallery/images_index.php`, `image_form.php`, `frontend/gallery_images.php` |
| 2B | **Video Gallery** CRUD with **YouTube embed** (safe 11-char ID parser) | `GalleryVideoModel` | `Admin\VideoGalleryController`, `GalleryController` | `admin/gallery/videos_index.php`, `video_form.php`, `frontend/gallery_videos.php` |
| 3 | **About Us** page modification | `AboutModel` | `Admin\AboutController`, `HomeController` | `admin/about.php`, `frontend/about.php`, `frontend/home.php` |
| 4 | **Home Page Slider** management | `SliderModel` | `Admin\SliderController`, `HomeController` | `admin/sliders/{index,form}.php`, `frontend/home.php` |
| 5 | **Products** CRUD with **image gallery**, **video gallery**, specs, **PDF attachment** | `ProductModel`, `ProductImageModel`, `ProductVideoModel` | `Admin\ProductController`, `ProductController` | `admin/products/{index,form}.php`, `frontend/products.php`, `frontend/product_detail.php` |
| + | **Auth & Enquiries Inbox** (bonus) | `AdminModel`, `EnquiryModel` | `Admin\AuthController`, `Admin\DashboardController`, `Admin\EnquiryController` | `admin/login.php`, `admin/dashboard.php`, `admin/password.php`, `admin/enquiries.php` |

---

## 4. Security Highlights
- **Authentication:** `password_hash()` (bcrypt) + `password_verify()`, `session()->regenerate(true)` on login/logout/password change, login rate throttling, `AdminAuthFilter` on all `/admin/*` routes with `Cache-Control: no-store`.
- **CSRF & Routing:** Global CSRF (`session` protection, `csrf_token`), `invalidchars` filter, `$autoRoute = false`, all delete/logout/toggle actions are **POST-only**.
- **Output Escaping & URL Safety:** `esc()` across all views, `safe_internal_or_http_url()` blocks `javascript:`/`data:`/`//` links, strict 11-char YouTube ID extraction rendered via `youtube-nocookie.com/embed/{id}`.
- **Upload Hardening:** Server-side extension allowlist + `finfo` MIME check + `getimagesize()` (for images) + `%PDF-` magic-byte check (for PDFs) + randomized filenames (`bin2hex(random_bytes(12))`) + `public/uploads/.htaccess` disabling PHP/script execution and directory indexing + safe `unlink()` cleanup on update/delete.
- **Database:** Parameterized Query Builder / CI4 Models, InnoDB foreign keys (`ON DELETE CASCADE` for product media, `ON DELETE SET NULL` for enquiries), `DBDebug` disabled automatically in production.

---

## 5. Production Deployment Checklist (cPanel / VPS)
1. Upload the project files so the domain's **DocumentRoot points directly to `/public`** (recommended).  
   *(Only if shared hosting forces `public_html` as root, rename `.htaccess.cpanel.example` → `.htaccess`.)*
2. Copy `.env.production.example` → `.env`, set `CI_ENVIRONMENT = production`, set explicit `app.baseURL = 'https://yourdomain.com/'`, enter live MySQL credentials, and run `php spark key:generate`.
3. Import `database/shhimmersip.sql` (without the `CREATE DATABASE` line if cPanel prefixes DB names) or run `php spark migrate && php spark db:seed InitialSeeder`.
4. Ensure `writable/` and `public/uploads/` are writable by the web server (`755` folders / `644` files).
5. Uncomment `'secureheaders'` in `app/Config/Filters.php` and `X-Frame-Options` in `public/.htaccess` to prevent clickjacking.
6. Log in to `/admin/login`, **change the default admin password**, and replace any sample/placeholder content (social URLs, phone/email/FSSAI/mineral specs, sample YouTube ID `M7lc1UVf-VE`, sample PDF brochures, and verify whether `200 ml` vs `250 ml` and `2 L` SKU should stay active).
