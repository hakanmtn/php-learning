# 05 Installation & Setup

[PHP Basics — Installation & Setup](https://master.dev/courses/php/installation-setup/)

## Editor and runtime

Use an editor or IDE such as VS Code or PhpStorm to write `.php` files. The PHP runtime executes them. If you come from Java, think of the distinction between IntelliJ IDEA and the JDK.

## The LAMP stack

LAMP stands for Linux, Apache, MySQL, and PHP. Linux is the operating system, Apache is the web server, MySQL stores data, and PHP runs application code. The first terminal check only needs PHP.

## Installation options

- **macOS:** If Homebrew is installed, run `brew install php`.
- **Linux:** Use the package manager for your distribution.
- **Windows:** The lesson presents XAMPP, which bundles PHP with Apache, MariaDB, and Perl.
- **Docker:** The lesson also mentions running PHP in a container.

## Verify the installation

```sh
php -v
```

If the terminal prints a PHP version, it can find and run the PHP executable. If the command is unrecognized, check that PHP is installed and that the directory containing the executable is on your `PATH`.

[PHP Downloads](https://www.php.net/downloads.php) · [Homebrew PHP](https://formulae.brew.sh/formula/php)
