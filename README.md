## Coffee Web App (PHP + MySQL)

Simple coffee shop web app with user registration/login, coffee catalog, and Docker-ready deployment for Coolify.

### Features
- User auth: register, login, logout (password hashing)
- Coffee catalog list (seeded)
- Auto DB migrations on first run
- PHP 8 + PDO MySQL
- Dockerfile for php:apache

### Environment Variables (Coolify)
Copy these into your service env, and set secrets appropriately.

```
APP_ENV=production
DB_DATABASE=default
DB_HOST=fcogkw00cs8sgc08k8ock0ss
DB_PASSWORD=CHANGE_ME
DB_PORT=3306
DB_USERNAME=root
```

### Local Development
Create a `.env` file at the project root (or set system envs) matching the above variables.

Run with PHP built-in server:

```
php -S 0.0.0.0:8080 -t public
```

### Deploy on Coolify
1. Create a new application and link this repo.
2. Use the Dockerfile in the root. Expose port 80.
3. Add environment variables as above.
4. Deploy.

### Default Routes
- `/` Coffee list
- `/login` Login page
- `/register` Register page
- `/logout` Logout and redirect home


