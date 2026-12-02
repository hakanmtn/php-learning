# 12 Starting a PHP Development Server

[PHP Basics — Starting a PHP Development Server](https://master.dev/courses/php/starting-a-php-development-server/)

## Start the development server

Open a terminal in the folder containing `index.php` and `about.php`. Use an uppercase `-S`. While the command is running, open `http://localhost:4000/` in your browser. Press `Ctrl+C` in the terminal to stop it. The built-in server is for local development.

```sh
php -S localhost:4000
```

## Serve static HTML and run PHP

A request to `/` looks for an index file such as `index.php` or `index.html`. The lesson starts with a static `index.html`, then renames it to `index.php` and adds an `echo` statement. This excerpt is from the page body.

```php
<h1>Are you PHP?</h1>
<?php echo "Will this work?"; ?>
```

## Inspect the browser response

Running `php test.php` prints output to the terminal. With the development server, the browser sends an HTTP request and receives the generated output. View Page Source shows the resulting HTML and text, including `Will this work?`. The Network tab shows request and response details, including headers.

## Open the About page

Save the second page as `about.php` and open `http://localhost:4000/about.php`. The browser displays the `About` heading. The body below contains static HTML. In this example the URL maps directly to the file. A framework such as Laravel can map URLs through routes.

```html
<h1>About</h1>
<p> </p>
```

[PHP Manual — Built-in web server](https://www.php.net/manual/en/features.commandline.webserver.php)
