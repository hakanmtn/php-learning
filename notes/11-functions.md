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
