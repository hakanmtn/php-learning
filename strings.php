<?php

$title = 'PHP Fundamentals';

$message = 'Welcome to ' . $title;
$year = 2025;

echo $message;
echo "\n";

$message2 = "Welcome to $title + $year";

echo $message2;
echo "\n";


$json = <<<JSON
{
    "title": "PHP Fundamentals",
    "message": "Welcome to PHP Fundamentals",
    "test" : "This is a test $title"
}
JSON;

echo $json;