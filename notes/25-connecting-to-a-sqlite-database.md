# 25 Connecting to a SQLite Database

The Frontend Museum switches its exhibit source from JSON to SQLite. The page passes `SELECT * FROM exhibits` to `DB::execute()` and renders the rows in the existing template. [Course lesson](https://master.dev/courses/php/connecting-to-a-sqlite-database/)

## Open the database file

The lesson uses PHP's `SQLite3` API. PDO provides a shared data-access interface for multiple database drivers. If the class file is in `classes/`, anchor the database path to that file's directory.

```php
$db = new SQLite3(__DIR__ . '/../data/data.db');
```

## Read all rows from the result

`SELECT * FROM exhibits` selects all columns and rows from the exhibits table. `query()` returns a result object on success and can return `false` on failure. Check the result before fetching rows.

Each call to `fetchArray(SQLITE3_ASSOC)` returns one row keyed by column name. It returns `false` when no rows remain. Collect the rows so the template's `foreach` receives a list of exhibits.

```php
$all = [];
while (($row = $result->fetchArray(SQLITE3_ASSOC)) !== false) {
    $all[] = $row;
}
return $all;
```

### What `SQLITE3_ASSOC` changes

`SQLITE3_ASSOC` is a PHP constant that selects the fetch mode. It uses column names as array keys, so a row can look like `['id' => 1, 'title' => 'Life in Ancient Greek']` and its title is available as `$row['title']`. `SQLITE3_NUM` uses numeric indexes, such as `$row[1]` for the same title when `id` and `title` are the first two columns. `SQLITE3_BOTH`, the default, provides both sets of keys. Each mode still fetches one row per call.

For example, the template can still read `$object["title"]`, `$object["description"]`, and `$object["image"]`. Before calling `new DB()`, the page needs to load the class file. Autoloading is covered in the next lesson.

[PHP manual for fetchArray()](https://www.php.net/manual/en/sqlite3result.fetcharray.php)
