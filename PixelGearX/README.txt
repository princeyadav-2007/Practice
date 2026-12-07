PIXELGEARX STARTER PROJECT
==========================

SETUP (XAMPP)
1. Extract the PixelGearX folder into C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open http://localhost/phpmyadmin/
4. Import database/pixelgearx.sql (it creates the pixelgearx database).
5. Check config/db.php. Default XAMPP settings are host=localhost, user=root, blank password.
6. Open http://localhost/PixelGearX/

PROJECT NOTES
- This is a starter scaffold, not a production-ready online store.
- Homepage styling and responsive navigation are included.
- Cart counter is currently a visual demo; it is not connected to a real cart.
- Login, registration, admin and checkout are placeholders and must be implemented securely.
- Do not accept real payments or deploy publicly until authentication, authorization,
  CSRF protection, validation, inventory checks, payment verification and HTTPS are implemented.
- Replace demo product text/emojis with your actual product images and database records.
- Back up your existing PixelGearX project and database before merging this scaffold.
