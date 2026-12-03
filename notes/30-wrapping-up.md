# 30 Wrapping Up

The course covered PHP syntax and the request-to-response flow behind server-side applications. [Course lesson](https://master.dev/courses/php/wrapping-up/)

## Language and request basics

Work with variables, strings, arrays, loops, and functions. Use classes, constructors, properties, and methods to organize code. Read query parameters with `$_GET`, form data with `$_POST`, and request or server information with `$_SERVER`.

## Crypto Masters

The form sends an amount and a currency code. A converter fetches ticker JSON from an external API and reads the rate. A separate `api.php` endpoint sends a JSON response with the appropriate content type.

## Frontend Museum

The exhibit list moves from a PHP array to a JSON file and then to SQLite. PHP generates the list and details markup on the server. A query parameter selects the exhibit, and shared header and footer includes provide the layout. Validate the index before reading the selected row.

## Debugging and next topics

Use `var_dump()` to inspect values and `spl_autoload_register()` to load classes as needed. Breakpoint debugging requires editor and runtime setup. The instructor mentions traits, namespaces, and references as topics for further study, and Laravel and CodeIgniter as frameworks to explore after the fundamentals.
