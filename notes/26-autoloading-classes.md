# 26 Autoloading Classes

The museum registers an autoloader in `classes.php`. The loader maps a class name to its PHP file when the class is first needed. [Course lesson](https://master.dev/courses/php/autoloading-classes/)

## Register an anonymous function

```php
spl_autoload_register(function ($class_name) {
    include_once "classes/" . $class_name . ".php";
});
```

The anonymous function receives the requested class name. The dot operator joins `classes/`, the class name, and `.php` into one path. For `DB`, the result is `classes/DB.php`. The file needs to define `class DB`. Use matching filename capitalization so the lookup also works on case-sensitive filesystems.

## Load the registration before using DB

In `index.php`:

```php
require_once 'classes.php';
$db = new DB();
```

If `DB` is undefined at `new DB()`, PHP runs the registered callback. After the callback loads the class file, PHP can create the instance. An already defined class can be instantiated immediately. The SQLite connection and query still happen in `DB::execute()` in the previous lesson's implementation. [PHP manual](https://www.php.net/manual/en/language.oop5.autoload.php)
