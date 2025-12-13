# Copilot Instructions for BankSampah

**Bank Sampah Migunani Asri Madani** - A PHP/MySQL waste bank management system with role-based dashboards for admins and users (nasabah).

## Architecture Overview

### MVC Pattern (Loose Implementation)
- **Models** (`models/`): PHP functions that directly interact with database using MySQLi prepared statements
- **Controllers** (`controller/`): Session/POST handling, business logic, role-based routing
- **Views** (`views/`): HTML templates with embedded PHP, mostly admin dashboards
- **Entry Points**: `index.php` (public landing), `login.php`/`register.php` (auth), then routed to dashboards

Key principle: **Data flows from DB → Models → Controllers → Views**, models use `$conn` passed from `config/database.php`.

### Data Entities
- **Admin**: Single superuser (username/password hash with bcrypt `$2y$10$`)
- **Users** (Nasabah): Individual waste bank members with account balance
- **Jenis_sampah**: Waste types with categories (organik/anorganik/elektronik/logam) and per-kg pricing
- **Setoran**: User deposits (weight → calculated total via pricing)
- **Penarikan**: User withdrawals (balance deductions)
- **Berita**: News articles with images, displayed on public landing page

### Database Connection
- **Single global connection**: `config/database.php` creates `$conn` (MySQLi)
- **Pattern**: All models/controllers `include '../config/database.php'` first, use `$conn->prepare()` with bind_param
- **Hardcoded credentials**: `localhost`/`root`/empty password/`db_banksampah`

## Critical Developer Workflows

### Local Setup
```bash
# Requires: PHP 8.2+, Apache/Nginx, MySQL/MariaDB
# Use Laragon (Windows), XAMPP, or Docker
git clone https://github.com/rhmatzeka/BankSampah.git
# Import db_banksampah.sql to database
# Access: http://localhost/BankSampah (or configured path)
```

### Docker Deployment
Uses `Dockerfile` with PHP 8.2-Apache. PDO + MySQLi extensions enabled, Apache rewrite enabled.

### Common Tasks
- **New DB migrations**: Add SQL to `db_banksampah.sql`, recreate database
- **Role-based access**: Check `$_SESSION['role']` ('admin' or 'user'); views redirect to `login.php?error=...` if unauthorized
- **File uploads**: Berita images stored in `assets/images/`, models reference filenames only (no path validation visible)

## Project-Specific Conventions

### Naming & Code Style
- **PHP functions**: Snake_case in models (`getSetoranById`, `getAllSetoran`, `insertSetoran`)
- **Database columns**: Snake_case (`id_user`, `nama_jenis`, `harga_per_kg`)
- **Session vars**: `$_SESSION['user_id']`, `$_SESSION['role']`, `$_SESSION['is_logged_in']`
- **HTML IDs**: Kebab-case (`hamburger-menu-admin`, `menu-overlay`)

### Auth & Security Patterns
- **Login flow**: 
  1. POST to `loginController.php` with username/password
  2. Query both `admin` and `users` tables
  3. Use `password_verify()` on stored hash
  4. Set `$_SESSION` variables, redirect to role-specific dashboard
- **Password hashing**: `password_hash()` used on register/admin creation (see `registerController.php`)
- **Prepared statements**: Always used for DB queries (see `models/loginModels.php`)
- **Escaping output**: `htmlspecialchars()` used in view tables

### View Includes Pattern
- Admin views: Include `../includes/header.php` (nav with links to Kelola pages)
- Public/Nasabah views: Include `../includes/headerNasabah.php`
- Footer: `../includes/footer.php`
- Reusable CSS: `assets/css/admin-forms.css`, `header.css`, `nasabah.css`, `login.css`

### Database Query Conventions
- **Models return data as**: `fetch_assoc()` (single row) or `fetch_all(MYSQLI_ASSOC)` (array)
- **Complex queries**: Use JOIN for related entities (e.g., setoran joins users + jenis_sampah)
- **Error handling**: Minimal; rely on MySQLi exceptions or check `$result->num_rows > 0`

## Integration Points & Dependencies

### External Libraries
- **Feather Icons**: CDN via `<script src="https://unpkg.com/feather-icons"></script>` + `feather.replace()`
- **Google Fonts**: Poppins font-family

### Intercomponent Communication
1. **Controllers to Models**: Pass `$conn` + `$_POST`/`$_GET` data as associative array
2. **Views to Controllers**: Via form POST or URL query strings with `header()` redirects
3. **Cross-role workflow**: Admin confirms setoran/penarikan → updates `status` column → affects user balance

### Image Handling
- Berita images: Stored in `assets/images/berita/` (relative paths stored in DB)
- Profile images: `assets/images/Profil/` (referenced in user management views)
- No image upload validation visible; assume client-side only

## What NOT to Do
- Don't create additional routing frameworks (no Laravel/Symfony); stick to procedural controller flow
- Don't modify `database.php` credentials (use environment config if multi-env needed)
- Don't bypass prepared statements with string concatenation
- Don't add JavaScript dependencies beyond Feather Icons (keep lightweight)
- Don't store images with full paths; use relative paths in DB

## Key Files by Responsibility
| File | Purpose |
|------|---------|
| `config/database.php` | Global MySQLi connection |
| `controller/loginController.php` | Dual-role auth + session setup |
| `models/*.php` | CRUD functions for each entity |
| `views/dashboardAdmin.php` | Admin overview + setoran table |
| `views/dashboardNasabah.php` | User account/transaction dashboard |
| `assets/css/admin-forms.css` | Shared admin UI styling |
| `db_banksampah.sql` | Schema + seed data |
