# 20 Handling Null Values & Safe Function Calls

The new `api.php` endpoint reuses the converter to return the USD rate for one unit of a cryptocurrency. [Course lesson](https://master.dev/courses/php/handling-null-values-safe-function-calls/)

## Read the currency code from the URL

The endpoint chooses `code` as its query parameter name. A request to `/api.php?code=ETH` gives PHP the key `code` and the value `ETH` in the `$_GET` superglobal. The earlier form used a POST field called `crypto`.

```php
$code = $_GET['code'] ?? 'BTC';
```

| Request | Value assigned to `$code` |
| --- | --- |
| `/api.php?code=ETH` | `'ETH'` |
| `/api.php` | `'BTC'` |
| `/api.php?code=` | `''` |

The null coalescing operator uses the fallback when the key is missing or its value is `null`. It keeps an empty string. The equivalent check uses `isset($_GET['code'])`. [PHP manual](https://www.php.net/manual/en/language.operators.comparison.php)

## Request the rate for one unit

Load the converter through `classes.php` and pass `$code` to the constructor. The lesson gives the `$value` parameter of `convert()` a default of `1`, so calling it without an argument returns the rate for one unit when the conversion succeeds.

```php
$converter = new CrytoConverter(currencyCode: $code);
$rateInUSD = $converter->convert();
```

## Call a method on a nullable converter

The lesson uses `getConverter()` as a hypothetical example of a function that may return a converter or `null`. That function would need a definition, and the sample call does not pass `$code`.

```php
$rateInUSD = $converter?->convert();
```

If `$converter` is `null`, the nullsafe operator skips the method call and the expression evaluates to `null`. If a converter object exists, the expression evaluates to whatever `convert()` returns. [PHP manual](https://www.php.net/manual/en/language.oop5.basic.php#language.oop5.basic.nullsafe)

The draft response uses a single-quoted key. JSON requires double quotes around object keys. The next lesson covers formatting and returning a JSON response.
