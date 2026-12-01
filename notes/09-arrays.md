# 09 Arrays

[PHP Basics — Arrays](https://master.dev/courses/php/arrays/)

## Creating an array

Both `array()` and `[]` create a PHP array. In a simple list without explicit keys, PHP assigns integer keys starting at zero. In the course's country list, key `2` holds the third country.

```php
$countries = ['Argentina', 'Brazil', 'Canada', 'Denmark'];
echo $countries[2]; // Canada
```

## Associative arrays

A PHP array is an ordered map. Use `=>` to associate an explicit key with a value. A single array can mix string keys and integer keys. The lesson reads the string key `'id'` with `$list['id']` and the integer key `0` with `$list[0]`. Like a Java `Map` lookup, both expressions select by key.

## Counting elements

`count($countries)` returns `4`, the number of array elements. `strlen()` measures a string in bytes. For ASCII text such as `'Canada'`, the byte count matches the character count.

[PHP Manual — Arrays](https://www.php.net/manual/en/language.types.array.php)
