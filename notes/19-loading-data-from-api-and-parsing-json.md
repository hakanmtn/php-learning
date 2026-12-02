# 19 Loading Data from API & Parsing JSON

The Crypto Masters form now uses a CEX.IO ticker response to convert a cryptocurrency amount to USD. [Course lesson](https://master.dev/courses/php/loading-data-from-api-parsing-json/)

## From the form to the converter

`convert.php` includes `classes.php`, which loads `classes/converter.php` using `require_once`. The form sends `amount` and `crypto` via POST. The constructor stores the cryptocurrency code, and `convert()` receives the amount. The class name below matches the lesson practice file.

```php
$converter = new CrytoConverter(currencyCode: $crypto);
$result = $converter->convert(value: $amount);
```

## Load the ticker response

The converter builds the ticker URL with the selected cryptocurrency code. `file_get_contents($url)` reads the response body as a string and returns `false` on failure. Use `$json === false` to check specifically for that return value.

```php
$code = $this->currencyCode;
$url = "https://cex.io/api/ticker/$code/USD";
$json = file_get_contents($url);
```

## Decode JSON and calculate the result

After a successful fetch, `json_decode($json)` converts a JSON object to a PHP `stdClass` object by default. In the ticker response, `$data->last` is the last traded price in USD. Multiply it by the amount to get the USD result. If you call `json_decode($json, true)`, read the field as `$data['last']` instead.

```php
$data = json_decode($json);
$last = $data->last ?? null;
return is_numeric($last) ? (float) $last * $value : false;
```

## Handle a failed conversion

The practice method declares `float|bool` and uses `false` for failure. In `convert.php`, check `$result === false` before printing the USD result. A successful conversion can return zero. The final `echo $json` and `return 0.0` in the practice method are unreachable because both earlier branches return.

`CrytoConverter` extends `Conventor`. If it later declares `implements CanConvert`, its return type must match the interface contract. The current `CanConvert::convert()` declares `float`, which does not allow `false`.

[PHP manual for file_get_contents](https://www.php.net/manual/en/function.file-get-contents.php) · [PHP manual for json_decode](https://www.php.net/manual/en/function.json-decode.php)
