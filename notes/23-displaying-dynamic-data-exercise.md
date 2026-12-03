# 23 Displaying Dynamic Data Exercise

The previous lesson produced one article per exhibit. This exercise fills each article with the current exhibit's data. [Course lesson](https://master.dev/courses/php/displaying-dynamic-data-exercise/)

## Inspect the current exhibit

Inside the loop, `$object` holds an associative array with the string keys `title`, `description`, and `image`. Use `var_dump($object)` to inspect the available fields while debugging. Remove the dump when finished. An HTML comment hides the output in the rendered page, but PHP inside it still runs and sends the dump in the response.

## Render the exhibit fields

```php
<h2><?= $object["title"] ?></h2>
<p><?= $object["description"] ?></p>
<img src="gallery/<?= $object["image"] ?>">
```

The `<?= ... ?>` tag is shorthand for `<?php echo ... ?>`. The `image` field holds a filename, so the template prefixes it with `gallery/`.

## Inspect the generated image URL

When the text appeared but the images did not, the lesson inspected the generated markup. A `src` of just `gallery/` showed that PHP evaluated the array access without echoing the filename. With the echo in place, an image value such as `sea-monsters.png` produces `gallery/sea-monsters.png`.
