# Mukiza E-Shopping (XAMPP)

Full-stack fashion e-commerce app built with:
- PHP (plain PHP with PDO)
- MySQL
- HTML5 + CSS3 + Bootstrap 5
- JavaScript (fetch API)

## Features
- Roles: admin, seller, customer
- Auth: register/login/logout (email/password)
- Seller: create/edit/delete products, upload image + optional document, set location
- Customer: browse products, view details, download files, place orders, leave reviews
- Admin: view users/products and delete users/products
- Responsive black/white minimal UI

## Setup (XAMPP)
1. Copy folder into htdocs:
   - c:/xampp/htdocs/mukiza-e-shopping
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open phpMyAdmin and import:
   - db/schema.sql
4. Visit:
   - http://localhost/mukiza-e-shopping/

## Default Admin
- Email: admin@mukiza.com
- Password: Admin@123

## Notes
- DB credentials are in config/database.php (default XAMPP root/no password).
- Uploaded files are saved in uploads/products and uploads/docs.
- If admin login fails, reset the default admin account from terminal:
   - `C:\xampp\php\php.exe tools\reset_admin_password.php`
   - Optional custom password: `C:\xampp\php\php.exe tools\reset_admin_password.php "NewStrongPass123!"`
