MatchMaking App - PHP + MySQL (phpMyAdmin)
==========================================
This is a complete demo matchmaking web application built with PHP and MySQL.
It's designed to be easy to run locally (XAMPP/WAMP/LAMP) and includes user
registration, login, profile creation/editing, browsing profiles, and a simple
match-finding algorithm based on preferences and shared interests.

Files:
- config.php             : Database connection
- database.sql           : SQL to create DB and sample data
- index.php              : Home / Landing page
- register.php           : Registration form
- register_handler.php   : Registration backend
- login.php              : Login form
- login_handler.php      : Login backend
- logout.php             : Logout
- create_profile.php     : Create / Edit profile form
- save_profile.php       : Save profile handler
- profiles.php           : Browse all profiles
- matches.php            : Show calculated matches for logged-in user
- view_profile.php       : View a single profile
- assets/style.css       : Styling
- uploads/               : Uploaded profile pictures (create this folder and set writable)
- README.md              : This file

Setup instructions:
1. Install XAMPP/WAMP/LAMP and start Apache + MySQL.
2. Place this folder inside your web server root (e.g., htdocs for XAMPP):
   /path/to/htdocs/matchmaking_app
3. Open phpMyAdmin and import `database.sql` or run it using MySQL client.
4. Edit config.php if your MySQL username/password differ.
5. Ensure folder `uploads/` exists and is writable (chmod 755/775).
6. Open in browser: http://localhost/matchmaking_app/index.php
