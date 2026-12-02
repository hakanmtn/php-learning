# 18 include & require

[PHP Basics — include & require](https://master.dev/courses/php/include-require/)

The lesson briefly introduces inheritance with `extends`, parent class access with `parent::`, and interfaces with `implements`. It then moves the `Converter` class into its own file.

## Load the class before creating an object

The form handler is `convert.php`, and `classes/converter.php` defines the class. Load that file before calling `new Converter(...)`. Including a file evaluates the whole file, and any HTML outside PHP tags becomes part of the output.

| Construct | If the file cannot be loaded | If it was already loaded |
| --- | --- | --- |
| `include` | Warns and execution can continue | Evaluates it again |
| `require` | Raises an error and stops unless caught | Evaluates it again |
| `include_once` | Warns and execution can continue | Skips it |
| `require_once` | Raises an error and stops unless caught | Skips it |

The `_once` forms avoid evaluating a shared file twice in the same request, including when two other files load it indirectly. Evaluating a class declaration twice can cause a redeclaration error.

## Apply it to the converter

The form handler depends on the class, so `require_once` is a good fit. `__DIR__` makes the path relative to the location of `convert.php`.

```php
require_once __DIR__ . '/classes/converter.php';

// After reading the selected currency from the form:
$converter = new Converter(currencyCode: $crypto);
```

The class name in the file must match the name used after `new`. This creates the object. Calling the conversion method is a separate step. The submitted example also prints User-Agent twice. Keep the line with `htmlspecialchars()` and apply HTML escaping to form values displayed as text.

The lesson closes by previewing autoloading, which loads class files as they are needed.

[PHP Manual — include](https://www.php.net/manual/en/function.include.php) · [PHP Manual — require](https://www.php.net/manual/en/function.require.php)
