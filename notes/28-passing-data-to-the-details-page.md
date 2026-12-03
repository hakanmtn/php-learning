# 28 Passing Data to the Details Page

The museum links each exhibit title to a server-rendered details page. [Course lesson](https://master.dev/courses/php/passing-data-to-the-details-page/)

## Keep the shared layout

Both `index.php` and `details.php` include `header_inc.php` first and `footer_inc.php` last. The header opens the document and its `<main>` section. The footer closes `main`, `body`, and `html`.

~~~php
<?php include 'header_inc.php'; ?>
<!-- Page-specific content -->
<?php include 'footer_inc.php'; ?>
~~~

## Send the array index in the link

`DB::execute()` collects all exhibit rows. On the list page, `foreach ($exhibits as $i => $object)` gives each row and its array index. Put that index in the query parameter that the details page reads.

~~~php
<a href="details.php?index=<?= $i ?>"><?= $object["title"] ?></a>
~~~

For the third row, this produces `details.php?index=2`. A URL such as `details.php?title=index=2` sends a parameter named `title`, so the details page would fall back to index 0.

## Read the index and display one exhibit

~~~php
$object = $exhibits[$_GET["index"] ?? 0];
~~~

The details page reads the index through `$_GET` and displays one row. The fallback covers a missing parameter. An out-of-range index still needs handling. This approach depends on both pages using the same row order. A database primary key can identify the same exhibit even when its position in the list changes.
