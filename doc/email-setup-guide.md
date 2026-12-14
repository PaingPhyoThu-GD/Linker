# Email Configuration Guide for Job Portal Project

## Prerequisites
- XAMPP installed
- Gmail account
- Google 2-Step Verification enabled

## Step 1: Enable 2-Step Verification in Google Account
1. Go to [Google Account Security](https://myaccount.google.com/security)
2. Click on "2-Step Verification" under "Signing in to Google"
3. Follow the steps to enable 2-Step Verification
4. **Important**: You must complete this step to get App Passwords

## Step 2: Generate Gmail App Password
1. Go to [Google Account Security](https://myaccount.google.com/security)
2. Scroll to "App passwords" (under 2-Step Verification)
3. Click on "App passwords"
4. Select "Mail" from the "Select app" dropdown
5. Select "Windows Computer" from "Select device"
6. Click "Generate"
7. Google will show a 16-character password
8. **Copy this password** - you'll need it for the next steps

## Step 3: Configure PHP Mail Settings
1. Open `php.ini` file:
   - Go to `C:\xampp\php\php.ini`
   - Or click "Config" button next to Apache in XAMPP Control Panel and select "PHP (php.ini)"

2. Find the `[mail function]` section and replace it with:
```ini
[mail function]
SMTP=smtp.gmail.com
smtp_port=587
sendmail_from=your_gmail@gmail.com
sendmail_path="C:\xampp\sendmail\sendmail.exe -t"
mail.add_x_header=On
```

3. Replace `your_gmail@gmail.com` with your actual Gmail address

## Step 4: Configure Sendmail
1. Go to `C:\xampp\sendmail\`
2. Create or edit `sendmail.ini` file
3. Replace entire contents with:
```ini
[sendmail]
smtp_server=smtp.gmail.com
smtp_port=587
error_logfile=error.log
debug_logfile=debug.log
auth_username=your_gmail@gmail.com
auth_password=your_16_character_app_password
force_sender=your_gmail@gmail.com
hostname=localhost
```

4. Replace:
   - `your_gmail@gmail.com` with your Gmail address
   - `your_16_character_app_password` with the App Password from Step 2
   - **Important**: Remove any spaces from the App Password when pasting

## Step 5: Test Configuration
1. Restart Apache in XAMPP Control Panel
2. Go to `http://localhost/letdebug/backend/test-email.php`
3. You should see:
   - "Test email sent successfully!" message
   - Current mail configuration
   - Sendmail.ini status
   - Any error messages if something went wrong

## Common Issues and Solutions

### 1. Email Not Sending
- Check if Apache is running
- Verify all paths in sendmail_path are correct
- Make sure App Password is correct (no spaces)
- Check XAMPP's error logs at `C:\xampp\sendmail\error.log`

### 2. "Failed to connect to mailserver" Error
- Verify smtp_port is 587
- Check if your firewall is blocking the connection
- Verify Gmail App Password is correct
- Try port 465 if 587 doesn't work

### 3. Authentication Failed
- Double-check your Gmail address spelling
- Regenerate App Password and try again
- Make sure 2-Step Verification is still enabled

### 4. File Permission Issues
- Make sure sendmail.exe has execute permissions
- Check if sendmail.ini is readable

## Testing the Project's Email Features
1. Password Reset:
   - Go to login page
   - Click "Forgot Password"
   - Enter your email
   - Check both inbox and spam folder for reset link

2. Debug Mode:
   - In development, reset links will be shown on the page
   - In production, links will only be sent via email

## Security Notes
- Never commit sendmail.ini with real passwords to version control
- Keep your App Password secure
- Regularly update your App Password
- Monitor email logs for unusual activity

## Additional Resources
- [Gmail App Passwords Documentation](https://support.google.com/accounts/answer/185833)
- [XAMPP Mail Configuration Guide](https://www.geeksforgeeks.org/how-to-configure-xampp-to-send-mail-from-localhost-using-php/)
- [PHP mail() Function Documentation](https://www.php.net/manual/en/function.mail.php) 