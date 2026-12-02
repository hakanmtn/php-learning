# 15 Post Parameters

[PHP Basics — Post Parameters](https://master.dev/courses/php/post-parameters/)

## Send the form with POST

A GET form appends its fields to the URL as a query string. A POST form sends the same fields in the request body. The browser's address bar shows `convert.php`, while DevTools → Network shows the submitted values under Payload.

```html
<form action="convert.php" method="POST">
```

The lesson switches to POST to demonstrate a second way to submit and read the same form. GET would also suit a converter that only displays a result. Its URL can be shared with the values intact. POST keeps form fields out of the URL and is appropriate for actions such as creating a record. POST alone does not encrypt the values.

## Read the form data in convert.php

PHP exposes the submitted fields in `$_POST`. If the handler still reads `$_GET`, it looks in the query string instead. Visiting `convert.php` directly from the address bar sends a GET request without the form data, so the example displays its fallback message.

```php
if (isset($_POST['amount']) && isset($_POST['crypto'])) {
    $amount = $_POST['amount'];
    $crypto = $_POST['crypto'];
}
```

`isset()` checks that the keys exist and their values are non-null. An empty string still passes. Validate that the amount is numeric and the currency is BTC or ETH before using the values. Use `htmlspecialchars()` when rendering user input as HTML text.

[PHP Manual — `$_POST`](https://www.php.net/manual/en/reserved.variables.post.php)
