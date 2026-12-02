# 11 Functions

[PHP Basics — Functions](https://master.dev/courses/php/functions/)

## Declaring and calling functions

Use the `function` keyword followed by the function name. The name has no `$` prefix. `printHello()` writes output with `echo`. `calculateTax()` uses `return` to hand the result back to its caller.

```php
function printHello() {
    echo 'Hello World';
}

printHello();
```

## Parameters, types, and default values

Write the type declaration before the parameter name. In the example, `$price` and `$tax` accept `float` values. PHP can coerce compatible scalar values by default. If it cannot convert a value to the required type, it raises a `TypeError`. The default tax rate is `0.05`, or 5%.

```php
function calculateTax(float $price, float $tax = 0.05) {
    return $price * $tax;
}

calculateTax(3000, 0.10); // 300
calculateTax(3000);       // 150
```

## Positional and named arguments

Positional arguments match the parameter order. Named arguments can appear in either order. Use the parameter names without `$` when calling the function.

```php
calculateTax(tax: 0.10, price: 3000); // 300
```

## Mixing positional and named arguments

Put positional arguments first. The lesson then adds `$taxName` as a third, optional parameter. With that parameter in the signature, `calculateTax(3000, taxName: 'State Tax')` supplies the label and leaves `$tax` at its default of 5%.

## Practice example

`calculateTax(100, 0.18)` returns the number `18`. The typed version below performs the same calculation and returns the formatted string `"USD 18"`. The caller prints that string with `echo`.

```php
function calculateTax2(float $price, float $tax, string $currency = "USD") {
    return "$currency " . ($price * $tax);
}

echo calculateTax2(tax: 0.18, price: 100, currency: "USD"); // USD 18
```

Calling `calculateTax2(100, 0.18)` also returns `"USD 18"` because `$currency` defaults to `"USD"`. Both `$price` and `$tax` are required.

Choose a descriptive function name, such as `calculateTax`, and follow the project's naming style. Both camelCase and snake_case are valid. PHP function names cannot contain the hyphens used in kebab-case.
