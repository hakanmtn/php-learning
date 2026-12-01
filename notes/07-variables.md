# 07 Variables

[PHP Basics — Variables](https://master.dev/courses/php/variables/)

## Declaring variables

PHP variable names start with `$`. Assign a value to create a variable. You can do this without declaring its type first. The lesson uses a string, an integer, and a boolean. End statements such as assignments and `echo` with a semicolon. A closing `?>` tag can also terminate the statement immediately before it.

## Case sensitivity

`$name` and `$Name` are different variables. If you define only `$name`, reading `$Name` produces an undefined variable warning. The values `true`, `false`, and `null` are case-insensitive.

## Dynamic typing and echo

The same PHP variable can hold a string and later an integer. In Java, a variable declared as `String` cannot be assigned an `int`. PHP’s `echo` does not add a newline automatically. Use `\n` inside double quotes to start a new line. This CLI example runs from top to bottom without a class or a main method.

```php
<?php
$name = 'Max';
echo $name;
echo "\n";
$name = 4;
echo $name;
```

## Variable variables

In `$$name`, PHP uses the string stored in `$name` as the name of another variable. Here, `$name` holds `'course'`, so the assignment sets `$course`.

```php
<?php
$name = 'course';
$$name = 'PHP Fundamentals';
echo $course;
```
