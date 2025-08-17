
# Laravel Authentication 

This project is a simple authentication system built with Laravel. It provides the following features:

- **Login:** Users can log in with their email and password.
- **Register:** New users can create an account.
- **Forgot Password:** Users can request a password reset link via email.
- **Reset Password:** Users can reset their password using the link sent to their email.
- **Edit Profile:** Authenticated users can update their name, email, and password.
- **Email Verification:** Users must verify their email address before accessing protected pages.

---

## Getting Started

1. **Clone the repository:**
   ```sh
   git clone https://github.com/henry2547/myapp.git
   cd myapp
````

2. **Install dependencies:**

   ```sh
   composer install
   npm install && npm run dev
   ```

3. **Set up environment:**
   Copy the example environment file and configure your database, mail (SMTP), and app URL.

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

   Edit `.env`:

   ```env
   APP_NAME="Laravel Auth Demo"
   APP_ENV=local
   APP_KEY=base64:...
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=myapp
   DB_USERNAME=root
   DB_PASSWORD=

   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=your_gmail@gmail.com
   MAIL_PASSWORD=your_app_password
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS="your_gmail@gmail.com"
   MAIL_FROM_NAME="${APP_NAME}"
   ```

4. **Run migrations:**

   ```sh
   php artisan migrate
   ```

5. **Start the development server:**

   ```sh
   php artisan serve
   ```

   👉 Your app will be available at: [http://127.0.0.1:8000](http://127.0.0.1:8000)

6. **(Optional) Share app online with ngrok:**

   ```sh
   ngrok http 8000
   ```

   Update `.env` `APP_URL` with your ngrok link to make email links work.

---

## Features Implemented ✅

* User Registration with validation
* Login & Logout functionality
* Email Verification (with Gmail SMTP)
* Forgot Password & Reset Password
* Edit Profile (update name, email, password)
* Protected routes for authenticated users

---

## Coming Soon 🚀

* Admin Dashboard
* Two-Factor Authentication (2FA)
* Social Login (Google, GitHub, Facebook)
* User Roles & Permissions (Admin, User)
* Profile Picture Uploads
* Activity Logs
* Dark Mode

Stay tuned for updates! 🎉

---

## Contributing 🤝

Fork the repo, add features, and open a pull request.

## License 📜

MIT License

````
