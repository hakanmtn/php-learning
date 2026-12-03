# 27 Header, Footer, & Details

The museum starts separating the exhibit list from the details page. Both pages share the same HTML shell. [Course lesson](https://master.dev/courses/php/header-footer-details/)

## Split the shared layout

Move the document opening, head, and opening main tag into `header_inc.php`. Move the closing main, body, and html tags into `footer_inc.php`. Include both files around each page's own markup.

```php
<?php include 'header_inc.php'; ?>
<!-- Page-specific content goes here. -->
<?php include 'footer_inc.php'; ?>
```

## Separate the list from a single result

The list uses a `<ul>` around the loop, with one `<li>` per exhibit title. A single `fetchArray()` call reads one database row, so the lesson names that operation `executeOne()`. The list needs a method that collects all rows. The details page is created as a separate page here. The next lesson passes the selected exhibit ID to it.

## Resolve the SQLite path

In the lesson, the local server runs from the project directory and `./data/data.db` opens the database. A relative path in an included PHP file is resolved in the context in which the code runs. Use `__DIR__` to build a path relative to the file containing the expression.
