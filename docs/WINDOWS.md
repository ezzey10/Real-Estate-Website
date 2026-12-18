# Run with Apache on Windows

Use XAMPP with PHP 8.1 or newer.

Keep the folder at `C:\Projects\warri`. Apache should expose only the public folder. If your MySQL login differs from the defaults, copy `config/local.example.php` to `config/local.php` and edit the copy. Start MySQL in the XAMPP Control Panel and run `C:\xampp\php\php.exe tools\setup.php` once from the project folder.

1. Add `127.0.0.1 warri.test` to `C:\Windows\System32\drivers\etc\hosts` using an administrator editor.
2. In `C:\xampp\apache\conf\httpd.conf`, enable the rewrite module and the include for `conf/extra/httpd-vhosts.conf` if needed.
3. Append the entry below to that virtual hosts file. Keep your existing sites. If this is the first site, keep a default localhost entry for htdocs first.
4. Restart Apache and open http://warri.test/about. A refresh should show the same page.

```apache
<VirtualHost *:80>
    ServerName warri.test
    DocumentRoot "C:/Projects/warri/public"
    <Directory "C:/Projects/warri/public">
        AllowOverride FileInfo
        Require local
    </Directory>
</VirtualHost>
```

If Home works but About gives a 404, check that the rewrite module is enabled and public/.htaccess was copied. If the login form reports that the service is unavailable, start MySQL and check config/local.php.
