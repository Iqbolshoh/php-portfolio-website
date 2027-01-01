# 💼 PHP Portfolio Website

A small portfolio site in plain PHP, with no database and no build step. Projects live in one JSON file, and a password-protected admin panel lets you add, edit and delete them. The public pages are in Uzbek (new Latin alphabet) and styled with Tailwind CSS (CDN) and Font Awesome.

## ✨ Features

- **Home page**: hero, stats, technology cards and the 3 newest projects
- **Projects list** (`project.php`): every project as a card, newest year first
- **Project detail page** (`project-detail.php?id=N`): image, description, optional long text, tags, year, link to the live site and 3 other projects. An unknown id returns a real 404 page.
- **Admin project manager** (`admin/`): log in, then list, create, edit and delete projects
- **JSON storage**: `data/projects.json` is written atomically (temp file + rename)
- **Image fallback**: a project without an image (or with a broken one) shows its Font Awesome icon on a Tailwind gradient
- Responsive layout with a mobile menu

## 🔐 Security

- The admin password is stored only as a `password_hash()` hash, in git-ignored `config.php` or in the `PORTFOLIO_ADMIN_PASSWORD_HASH` environment variable. **No default password is shipped**: until you set one, nobody can log in.
- Login is blocked for 15 minutes after 5 failed attempts from the same IP. The session ID is regenerated on login, and the cookie is `HttpOnly` + `SameSite=Strict` (+ `Secure` over HTTPS).
- Every state-changing action (login, save, delete, logout) is a POST checked against a CSRF token.
- All project fields are HTML-escaped on output. Links and image URLs must be `http(s)://`, so `javascript:` URLs are rejected.
- Admin pages send `X-Frame-Options: DENY`, `nosniff` and `Cache-Control: no-store`. PHP errors are not shown to visitors unless `PORTFOLIO_DEBUG=1`.
- `.htaccess` files deny web access to `includes/`, `bin/` and `config.php` on Apache. On nginx, add the equivalent `deny` rules.

## 🛠️ Tech stack

| Part | Used |
| --- | --- |
| Backend | PHP 8 (tested on 8.5; no framework, no Composer packages) |
| Storage | `data/projects.json` |
| Styling | Tailwind CSS Play CDN, Font Awesome 6, `assets/style.css` |

## 🚀 Getting started

```bash
git clone https://github.com/Iqbolshoh/php-portfolio-website.git
cd php-portfolio-website

# set the admin password (prompts, input hidden) -> writes config.php, user "admin"
php bin/hash-password.php --write

php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000> for the site and <http://127.0.0.1:8000/admin/> for the admin panel.

The web server user needs write access to `data/` (for `projects.json` and the login throttle file).

### Configuration

| Setting | `config.php` key | Environment variable | Default |
| --- | --- | --- | --- |
| Admin username | `admin_user` | `PORTFOLIO_ADMIN_USER` | `admin` |
| Admin password hash | `admin_password_hash` | `PORTFOLIO_ADMIN_PASSWORD_HASH` | empty (login disabled) |
| Show PHP errors | – | `PORTFOLIO_DEBUG=1` | off |

Environment variables take priority over `config.php`. `config.example.php` shows the file format.

## 🗂️ Project data

Each entry in `data/projects.json`:

```json
{
  "id": 7,
  "title": "Restoran bron tizimi",
  "description": "Short text shown on the card",
  "details": "Optional long text for the detail page (blank line = new paragraph)",
  "icon": "fas fa-utensils",
  "gradient": "from-red-400 to-rose-600",
  "image": "https://images.unsplash.com/...",
  "tags": ["Laravel", "Vue.js"],
  "year": 2025,
  "link": "https://example.com"
}
```

The admin form validates every field, so you don't need to edit the file by hand. The 10 sample projects ship with demo links and Unsplash images.

## 📁 Structure

```
├── index.php              # home page
├── project.php            # projects list
├── project-detail.php     # one project (?id=N)
├── admin/                 # login, list, edit, delete, logout
├── components/            # head, header, footer, project card
├── includes/app.php       # helpers: escaping, JSON storage, session, CSRF, auth
├── bin/hash-password.php  # CLI: create the admin password hash
├── data/projects.json     # project data
├── assets/style.css
└── docs/screenshots/
```

## 📸 Screenshots

| Home | Projects | Project detail |
| --- | --- | --- |
| ![Home](docs/screenshots/home-desktop.webp) | ![Projects](docs/screenshots/projects-desktop.webp) | ![Project detail](docs/screenshots/project-detail-desktop.webp) |

| Admin login | Admin projects | Admin edit |
| --- | --- | --- |
| ![Admin login](docs/screenshots/admin-login-desktop.webp) | ![Admin projects](docs/screenshots/admin-projects-desktop.webp) | ![Admin edit](docs/screenshots/admin-edit-desktop.webp) |

**Mobile**

| Home | Projects | Project detail | Admin projects |
| --- | --- | --- | --- |
| ![Home mobile](docs/screenshots/home-mobile.webp) | ![Projects mobile](docs/screenshots/projects-mobile.webp) | ![Project detail mobile](docs/screenshots/project-detail-mobile.webp) | ![Admin mobile](docs/screenshots/admin-projects-mobile.webp) |

## 📜 License

[MIT](LICENSE) © 2026 Iqbolshoh Ilhomjonov

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
