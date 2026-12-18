# Run Warri on Kali with XAMPP

These commands assume XAMPP is in `/opt/lampp`, Apache uses port 80 and runs as `daemon`, and the rewrite module is enabled. If you already use Apache virtual hosts, keep your current default site and add only the Warri section of [warri.conf](../config/warri.conf) to your existing hosts file.

## Put Warri beside htdocs

Open a terminal in the extracted Warri folder, where you see `README.md`. For a first installation, copy the folder with its hidden files. Skip the copy if the project is already in `/opt/lampp/warri`.

```sh
sudo mkdir /opt/lampp/warri
sudo chown "$USER" /opt/lampp/warri
cp -a . /opt/lampp/warri/
```

Use the installed folder for your edits. Give Apache access to the upload directory so profile pictures can be saved.

```sh
cd /opt/lampp/warri
sudo install -d -m 700 -o daemon -g daemon storage/uploads
```

## Connect Apache

The first command copies the prepared settings. The next two add the configuration and local address once. Apache serves only the public folder.

```sh
sudo install -m 644 config/warri.conf /opt/lampp/etc/extra/warri.conf
grep -Fqx 'Include etc/extra/warri.conf' /opt/lampp/etc/httpd.conf || echo 'Include etc/extra/warri.conf' | sudo tee -a /opt/lampp/etc/httpd.conf
grep -qw 'warri.test' /etc/hosts || echo '127.0.0.1 warri.test' | sudo tee -a /etc/hosts
sudo /opt/lampp/bin/httpd -t
```

When Apache reports `Syntax OK`, start the services.

```sh
sudo /opt/lampp/lampp restartapache
sudo /opt/lampp/lampp startmysql
```

Open [About](http://warri.test/about). Your other local projects still use localhost.

## Create accounts

If you changed XAMPP's MySQL credentials, copy `config/local.example.php` to `config/local.php` and edit the copy first. Run this command as your own user.

```sh
/opt/lampp/bin/php tools/setup.php
```

Enter the first administrator's name, email, Nigerian phone number and password. Choose a separate sample password when prompted. Both passwords are visible as you type. Setup creates the database and adds missing accounts. Running it again keeps existing passwords.

Open [Sign in](http://warri.test/login). Use `demo1@example.invalid` with your sample password for the chat preview. See [other sample accounts](../README.md#choose-a-sample-account).
