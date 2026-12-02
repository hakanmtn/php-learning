# 10 Loops

[PHP Basics — Loops](https://master.dev/courses/php/loops/)

## while and do...while

A `while` loop checks its condition before each iteration. If the first check is false, its body never runs. A `do...while` loop runs the body before checking the condition, so it always runs at least once.

## for with an index

The examples below use this list:

```php
$countries = ["Turkey", "Germany", "USA", "France", "Italy"];
```

The country list uses integer keys starting at zero. Use `count($countries)` as the upper bound. The loop looks like a Java `for` loop, with `$i` written with a dollar sign in all three parts.

```php
for ($i = 0; $i < count($countries); $i++) {
    echo $countries[$i] . "\n";
}
```

## foreach with values and keys

PHP puts the array before `as`. Use `$countries as $country` to read values, or `$countries as $i => $country` to read both keys and values. With the course's list, the key is the index. `echo` does not add a newline, so the example includes `\n`.

```php
foreach ($countries as $i => $country) {
    echo "$i: $country\n";
}
```

## foreach in HTML

When mixing PHP with HTML, `foreach (...):` opens the loop and `endforeach;` closes it. Each iteration renders a list item with the country's index and name. The version below includes the closing `</article>` and `</li>` tags.

```php
<ul>
<?php foreach ($countries as $i => $country): ?>
    <li>
        <article>
            <h2><?php echo $i ?> : <?php echo $country; ?></h2>
        </article>
    </li>
<?php endforeach; ?>
</ul>
```
