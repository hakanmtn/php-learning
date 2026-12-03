# 29 Error Handling

The details page needs to handle an invalid exhibit index before rendering an article. [Course lesson](https://master.dev/courses/php/error-handling/)

## Distinguish warnings and exceptions

`catch (Exception $e)` runs when the try block throws a matching exception. Reading an undefined array key normally raises a PHP warning, which this catch does not intercept. If the catch only prints a message, the code after it still runs. Keep article rendering on the path where an exhibit was found.

## See errors during development

`error_reporting(E_ALL)` selects all error levels for reporting. `display_errors` controls whether those diagnostics are displayed. The startup setting is spelled `display_startup_errors` and is configured before PHP starts when debugging startup issues. In production, log diagnostics and show a short error message. [PHP error configuration](https://www.php.net/manual/en/errorfunc.configuration.php)

## Validate the index before reading the array

Four exhibits have indexes 0 through 3. A check using only `$index > count($exhibits)` allows index 4. Validate the query parameter as an integer, reject negative indexes, and use `>=` for the upper bound. The missing parameter still defaults to 0.

~~~php
$index = filter_var($_GET["index"] ?? 0, FILTER_VALIDATE_INT);
if ($index === false || $index < 0 || $index >= count($exhibits)) {
    // Show an error message.
} else {
    $object = $exhibits[$index];
    // Render the article here.
}
~~~

The lesson demonstrates `exit()` as a way to stop the script after an error. When the error and article are rendered in separate branches, the page can include `footer_inc.php` after either branch.
