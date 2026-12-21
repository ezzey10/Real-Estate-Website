# Running locally

Use PHP 8.2 for the same version used in testing. Choose one way to run this copy.

## XAMPP

Put the project in `htdocs/jubba`, start Apache and visit [Jubba](http://localhost/jubba/). If you downloaded the project, check for an extra folder inside `jubba`. The file you want is `htdocs/jubba/index.php`. Apache needs URL rewriting and permission to use the included `.htaccess`.

## PHP on Kali

From the project folder run

```sh
php -S localhost:8000 -t public router.php
```

Open [Jubba](http://localhost:8000/). Leave the terminal open while you work.

## If something goes wrong

A 503 means PHP had trouble reading or saving data. Check the PHP error log. PHP needs to read `storage/data` and create and update `storage/local` and `storage/uploads`. Apache and your terminal may run as different users. If you switch between them, check permissions first.

An old database login will not carry over. Use the [demo accounts](../README.md). Your old database is left alone.

To start fresh, stop the server and move `storage/local` and `storage/uploads` together to a private backup outside the project. Restart the server. This starts all accounts again from the shared examples, including reviews and messages.
