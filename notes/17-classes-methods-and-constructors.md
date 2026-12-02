# 17 Classes, Methods, & Constructors

[PHP Basics — Classes, Methods, & Constructors](https://master.dev/courses/php/classes-methods-constructors/)

## Properties and visibility

`CryptoConverter` defines a class. Each instance has its own `currencyCode` property, declared as a `string`. A `public` property is accessible from outside the class, a `protected` property is accessible within the class and its subclasses, and a `private` property is accessible only within its declaring class.

## Methods and return types

Declare methods with the `function` keyword. In `public function convert(float $value): float`, the first `float` is the parameter type and the second is the return type. Creating the object runs the constructor. Calling the unfinished `convert()` with a valid argument raises a `TypeError` because its body does not return a value.

## Constructors and object access

`new CryptoConverter(...)` calls `__construct()`. In `$this->currencyCode = $currencyCode`, the left side is a property on the current object and the right side is the constructor parameter. Use `->` to access instance properties and methods. Both `new CryptoConverter("BTC")` and the named argument in the example pass the same value.

```php
class CryptoConverter {
    public string $currencyCode;

    public function __construct(string $currencyCode) {
        $this->currencyCode = $currencyCode;
    }
}

$c = new CryptoConverter(currencyCode: "BTC");
```

## Constructor property promotion

Since PHP 8.0, a constructor parameter with visibility can also declare and initialize a property. Replace the explicit property and constructor above with this constructor inside the class:

```php
public function __construct(public string $currencyCode) {}
```

[PHP Manual — Constructors and Destructors](https://www.php.net/manual/en/language.oop5.decon.php)
