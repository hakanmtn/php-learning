# 22 Using PHP in a Client Application

The Frontend Museum starts as a client-side app. The lesson moves the exhibit list into the initial HTML response using PHP. [Course lesson](https://master.dev/courses/php/using-php-in-a-client-application/)

## Compare the page source and the DOM

The starter response contains one `<article>`. JavaScript loads the data and adds cards in the browser, so DevTools Elements shows more articles than View Page Source. With server-side rendering, PHP generates the cards before the browser receives the response.

## Load the exhibit data

Rename `index.html` to `index.php` and use `include "data/data.php";` to load `$exhibits`. That file defines four associative arrays with `title`, `description`, and `image` keys. This step uses the PHP array as the data source.

## Repeat the article

```php
<?php foreach ($exhibits as $object): ?>
    <!-- The article goes here. -->
<?php endforeach; ?>
```

With the colon syntax, the HTML between `foreach` and `endforeach` is emitted once per exhibit. The current article still contains fixed text and a fixed image path, so PHP sends four copies of the same card. The next exercise uses the current exhibit's values in the markup.

The lesson removes the starter script reference. The PHP loop runs on the server and has no dependency on `script.js`.
