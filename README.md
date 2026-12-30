# Shukla Marble Art — Lead Generation Website

Modern PHP + MySQL lead-generation storefront for [Shukla Marble Art](https://shuklamarbleart.com/).  
Looks like ecommerce, but **Buy Now** opens **WhatsApp** (no payment gateway).

## Features

- Home, Products, Category, Product detail, About, Contact, Search
- WhatsApp + Call CTAs on every product and floating buttons site-wide
- Product enquiry form → saves in admin + opens WhatsApp with full details
- Admin panel: products, categories, enquiries, site settings
- Seeded with **49 products** scraped from the live site (prices + images)

## Requirements

- MAMP (Apache + PHP 8+ + MySQL)
- PHP extensions: PDO MySQL, mbstring, fileinfo

## Setup

1. Place project at `/Applications/MAMP/htdocs/shukla`
2. Start **Apache** and **MySQL** in MAMP
3. Import database:

```bash
/Applications/MAMP/Library/bin/mysql80/bin/mysql -u root -proot -h 127.0.0.1 -P 8889 < /Applications/MAMP/htdocs/shukla/database/schema.sql
```

4. Confirm DB settings in `config/config.php` (default MAMP: port `8889`, user `root`, pass `root`)
5. Open:
   - Website: `http://localhost:8888/shukla/`
   - Admin: `http://localhost:8888/shukla/admin/`

## Admin Login

- Email: `admin@shuklamarbleart.com`
- Password: `admin123`

Change password after first login (update via DB or extend admin users later).

## WhatsApp / Call

Managed from **Admin → Settings**:

- `phone` → Call buttons
- `whatsapp` → digits with country code, e.g. `919413437108`

## Folder Structure

```
shukla/
  admin/           Admin panel
  assets/          CSS, JS, images
  config/          App + DB config
  database/        schema.sql seed
  includes/        Shared PHP helpers/layout
  uploads/products Product images
  *.php            Frontend pages
```

## Notes

- Enquiry rows are stored in `enquiries` and also redirected to WhatsApp.
- Upload new product images from Admin → Products → Add/Edit.



Live demo: https://shuklamarble.art/
