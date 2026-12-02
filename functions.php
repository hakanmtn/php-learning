<?php

function printHello() {
    echo "Hello, World!";
}

printHello();
echo "\n------\n";

function calculateTax($price, $tax){
    return $price * $tax;
}

echo calculateTax(100, 0.18);

echo "\n------\n";
//bool, int, float, string, array, object, callable, iterable
function calculateTax2(float $price, float $tax, string $currency = "USD") {
    return "$currency " . ($price * $tax);
}

echo calculateTax(100, 0.18);
echo "\n------\n";
echo calculateTax2(price: 100, tax: 0.18, currency: "USD");
echo "\n------\n";
//you can also use named arguments in any order
//we don't use the dollar sign ($) when using named arguments
echo calculateTax2(tax: 0.18, price: 100, currency: "USD");

//naming guidelines for functions
//1. Use descriptive names that clearly indicate the purpose of the function.
//2. Use verbs to indicate actions performed by the function.
//3. Use camelCase or snake_case for function names, depending on the coding style of the project.
//4. Avoid using abbreviations or acronyms unless they are widely recognized and understood.
//5. kebab-case is not recommended for function names in PHP, as it can lead to confusion with class names and constants.