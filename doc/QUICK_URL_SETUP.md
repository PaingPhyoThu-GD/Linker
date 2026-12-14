# Quick URL Setup Guide

## 1. Change Reset Link in `forgot-password.php`
```php
// Find this line in sendResetEmail function
$resetLink = $protocol . $domain . "/aaa/linker_v01.9.2(recover)/public/reset-password.html?token=" . urlencode($token);
```

## 2. Change Redirects in `reset-password.html`
```javascript
// Change these lines
window.location.href = '/aaa/linker_v01.9.2(recover)/public/forgot-password.html';
```

## 3. Change Redirects in `forgot-password.html`
```javascript
// Change this line
window.location.href = '/aaa/linker_v01.9.2(recover)/public/login.html';
```

## Quick Fix Steps:
1. Open `forgot-password.php`
2. Find `sendResetEmail` function
3. Change the reset link path
4. Open `reset-password.html`
5. Change all redirect paths
6. Open `forgot-password.html`
7. Change all redirect paths

Remember: Replace `/aaa/linker_v01.9.2(recover)` with your actual project folder name! 