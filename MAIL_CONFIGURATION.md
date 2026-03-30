# Email Configuration Guide

## Current Status
Your application is currently set to use the **'log'** mail driver, which means emails are being written to the log file instead of being sent.

## To Actually Send Emails

### Option 1: Configure SMTP (Recommended for Production)

Add these settings to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

**For Gmail:**
1. Enable 2-Step Verification
2. Generate an App Password: https://myaccount.google.com/apppasswords
3. Use the app password (not your regular password) in `MAIL_PASSWORD`

**For Other Email Providers:**
- **Outlook/Hotmail**: `smtp-mail.outlook.com`, port 587
- **Yahoo**: `smtp.mail.yahoo.com`, port 587
- **Custom SMTP**: Use your provider's SMTP settings

### Option 2: Use Mailtrap (For Testing)

1. Sign up at https://mailtrap.io
2. Get your SMTP credentials
3. Update `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
```

### Option 3: Check Log File (Current Setup)

If you want to see what emails are being sent (without actually sending them), check:
- `storage/logs/laravel.log` - Look for email content

## After Configuration

1. **Set up the queue system** (required for sending emails to multiple users):
   ```bash
   php artisan queue:table
   php artisan migrate
   ```

2. **Start the queue worker** (this processes emails in the background):
   ```bash
   php artisan queue:work
   ```
   
   **Important:** Keep this command running! Emails won't be sent unless the queue worker is running.
   
   **For production:** Use a process manager like Supervisor to keep the queue worker running automatically.

3. Clear config cache:
   ```bash
   php artisan config:clear
   ```

4. Test by creating a job posting with the "Send email notification" checkbox checked

5. Check your email inbox (or Mailtrap inbox if using Mailtrap)

## Queue Worker Setup

Since emails are now queued (to prevent timeout errors), you **must** run the queue worker:

```bash
php artisan queue:work
```

This will process emails in the background. Without this, emails will be queued but never sent.

**To run in background (Windows):**
```powershell
Start-Process powershell -ArgumentList "-NoExit", "-Command", "php artisan queue:work"
```

**To run in background (Linux/Mac):**
```bash
php artisan queue:work > /dev/null 2>&1 &
```

## Troubleshooting

- **No emails received**: Check spam folder
- **Connection errors**: Verify SMTP credentials and firewall settings
- **Authentication failed**: Make sure you're using app passwords for Gmail
- **Check logs**: `storage/logs/laravel.log` for detailed error messages

