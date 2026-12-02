# 13 Creating a Form

[PHP Basics — Creating a Form](https://master.dev/courses/php/creating-a-form/)

## Build the Crypto Masters form

The page is the first step of a server-side crypto converter. It asks for an amount and lets the user choose BTC or ETH. Open it with the local PHP development server from the previous lesson.

Match each label's `for` attribute to its control's `id`. A control also needs a `name` for its value to be included in the form submission. The excerpt below shows the label associations covered in this lesson.

```html
<form>
    <label for="amount">Amount</label>
    <input id="amount">
    <label for="crypto">Cryptocurrency</label>
    <select id="crypto">
        <option>BTC</option>
        <option>ETH</option>
    </select>
    <button type="submit">Convert</button>
</form>
```

## What the ticker API provides

The CEX.IO ticker endpoint provides market data in JSON for a pair such as BTC/USD. Its `last` field is the most recent trade price. The converter will multiply the amount entered by the price per unit to estimate the USD value.

```php
$crypto = "BTC";
$api = "https://cex.io/api/ticker/$crypto/USD";
```

The double-quoted string substitutes the value of `$crypto`, so `$api` holds the URL for BTC/USD. Assigning the URL does not send an HTTP request. Reading the submitted form values and fetching the price are later steps.

[CEX.IO API reference](https://docs.cex.io/)
