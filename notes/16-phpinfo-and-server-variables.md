# 16 phpinfo & Server Variables

[PHP Basics — phpinfo & Server Variables](https://master.dev/courses/php/phpinfo-server-variables/)

| Superglobal | What it contains | Example |
| --- | --- | --- |
| `$_COOKIE` | Cookies sent by the browser with the current request | A saved theme preference |
| `$_SESSION` | Server-side session data available across requests after starting or resuming a session | A signed-in user's ID |
| `$_FILES` | Metadata for uploaded files, including temporary paths and upload error codes | A file submitted through an upload form |
| `$_SERVER` | Information about the current request and execution environment | `REQUEST_METHOD`, the server port, or the `User-Agent` header |

With cookie-based sessions, the browser typically sends a session ID. PHP uses it to find the stored session data.

## Inspect the PHP environment

Create a local `info.php` file and open `http://localhost:4000/info.php` with the development server running. The output shows the PHP version, loaded extensions, and configuration.

```php
<?php
phpinfo();
```

## Inspect request data

`var_dump($_SERVER)` shows the array's keys, values, and types. To display just the client-supplied User-Agent, read `HTTP_USER_AGENT`. The example uses a fallback for a missing header and escapes it before displaying it as HTML text.

```php
$browserUA = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
echo '<p>Your browser is: ' . htmlspecialchars($browserUA) . '</p>';
```

Keep full diagnostic output local. It can expose environment and request details if served publicly.

[PHP Manual — Superglobals](https://www.php.net/manual/en/language.variables.superglobals.php) · [PHP Manual — phpinfo](https://www.php.net/manual/en/function.phpinfo.php)
