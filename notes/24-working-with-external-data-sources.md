# 24 Working with External Data Sources

The lesson keeps the full gallery as `all.php` and starts a new `index.php` for a master-detail flow. The list leads to a separate page for an individual exhibit. [Course lesson](https://master.dev/courses/php/working-with-external-data-sources/)

## Read exhibit data from a local JSON file

`file_get_contents()` reads `data/data.json` as a string. `json_decode()` converts it to PHP values. The previous exercise loaded a PHP file that defined the array directly.

```php
$json = file_get_contents("data/data.json");
$exhibits = json_decode($json, true);
```

By default, the outer JSON list becomes a PHP array and each exhibit object inside it becomes a `stdClass` instance. Those properties use syntax such as `$object->title`. Passing `true` decodes the exhibits as associative arrays, which matches the template's `$object["title"]`, `$object["description"]`, and `$object["image"]` expressions.

## Prepare for SQLite

The empty `DB` class is a starting point for the database connection. The page still reads JSON at this stage. SQLite stores the data in a local database file and runs without a separate database server. The supplied `data.db` contains an `exhibits` table. The next lesson connects to that file and queries the table.
