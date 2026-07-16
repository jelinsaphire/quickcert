@echo off
.\php8\php.exe -d extension_dir=ext -d extension=pdo_mysql -S localhost:8000
