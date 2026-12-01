# 06 PHP Tags

[PHP Basics — PHP Tags](https://master.dev/courses/php/php-tags/)

## Run a PHP file from the terminal

Create `test.php` and run the following command from the directory containing the file:

```sh
php test.php
```

PHP runs the file directly from the CLI and writes its output to the terminal.

## Text outside tags and code inside tags

Text and HTML outside a PHP block pass through to the output. PHP executes code inside `<?php ... ?>`. The lesson demonstrates both forms with a greeting: plain `Hello World` outside the tags and `echo` inside them.

```php
<?php echo "Hello World"; ?>
```

`echo` is a language construct that writes output. It does not need parentheses.

## Closing tags

In a file that contains only PHP code, start with `<?php` and omit the final `?>`. This avoids sending stray whitespace after the closing tag. When you need to switch back to HTML in the same file, close the PHP block with `?>`.

[PHP Manual — PHP tags](https://www.php.net/manual/en/language.basic-syntax.phptags.php) · [PHP Manual — echo](https://www.php.net/manual/en/function.echo.php)
