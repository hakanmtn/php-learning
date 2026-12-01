# 08 Strings

[PHP Basics — Strings](https://master.dev/courses/php/strings/)

## Concatenation with the dot operator

Java joins strings with `+`. PHP uses `.` for concatenation. The operator combines two parts into a new string.

```php
$title = 'PHP Fundamentals';
$message = 'Welcome to ' . $title;
```

## Single and double quotes

Inside single quotes, `$title` stays as literal text. Inside double quotes, PHP substitutes its value. This is called interpolation.

```php
echo 'Welcome to $title'; // Welcome to $title
echo "Welcome to $title"; // Welcome to PHP Fundamentals
```

## Multiline strings and heredoc

A heredoc starts with an opening identifier such as `<<<PRETTYJSON` and ends with the same identifier. It supports interpolation like a double-quoted string. JSON written inside the block remains a string. PHP does not parse or validate that JSON at this step.

## Keeping text literal with nowdoc

Put the opening identifier in single quotes to create a nowdoc. In a heredoc opened with `<<<PRETTYJSON`, PHP substitutes the value of `$message2`. In a nowdoc opened with `<<<'PRETTYJSON'`, `$message2` stays as literal text. Both forms use an unquoted closing identifier.

## Interpolation and arithmetic

If `$year` is `2024`, `"$year + 1"` becomes the string `2024 + 1`. Interpolation substitutes the variable’s value. To print `2025`, calculate the sum in PHP first, then insert the result into the string.

[PHP Manual – Strings](https://www.php.net/manual/en/language.types.string.php)
