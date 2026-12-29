# SHAMS application source

This folder contains the PHP application source and shared presentation files.

## Local setup

1. Install XAMPP and start Apache and MySQL.
2. Create/import the `shamsstore` database using the project's SQL schema and sample-data scripts.
3. Configure database credentials in a local `db.php` file. Use the safe template in this repository and environment variables where possible.
4. Place this folder under your XAMPP `htdocs` directory and open `products.php`.

Do not commit passwords, database dumps containing personal data, or local environment files.
