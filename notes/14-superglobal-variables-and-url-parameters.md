# 14 Superglobal Variables & URL Parameters

[PHP Basics — Superglobal Variables & URL Parameters](https://master.dev/courses/php/superglobal-variables-url-parameters/)

## From the form to the URL

The form's `action` points to `convert.php`. Since the form does not set a `method`, the browser uses GET. A label's `for` matches the control's `id`. The control's `name` becomes the key used in the request.

```html
<form action="convert.php">
    <label for="amount">Amount</label>
    <input id="amount" name="amount">
    <label for="crypto">Cryptocurrency</label>
    <select id="crypto" name="crypto">
        <option>BTC</option>
        <option>ETH</option>
    </select>
    <button type="submit">Convert</button>
</form>
```

Entering `3` and selecting `BTC` produces `convert.php?amount=3&crypto=BTC`. The part after `?` is the query string, and `&` separates the parameters. Typing the same URL directly in the browser sends the same values.

## Read the query string in PHP

PHP populates the `$_GET` superglobal associative array from the query string. In this example the keys are `amount` and `crypto`, and the values arrive as strings.

```php
$amount = $_GET['amount'];
$crypto = $_GET['crypto'];
```

The example renders “You want to convert 3 BTC to USD.” The price lookup and conversion come later. A request without these parameters can produce an undefined array key warning when using the direct reads above. Query parameters can be edited in the browser, so validate the input and use `htmlspecialchars()` when rendering it as HTML text.

[PHP Manual — `$_GET`](https://www.php.net/manual/en/reserved.variables.get.php)
