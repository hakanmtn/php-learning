# 04 PHP Language Features

[PHP Basics — PHP Language Features](https://master.dev/courses/php/php-language-features/)

## What gets deployed

C and Go applications are commonly distributed as executables containing machine code. Java compiles source code to bytecode, often packaged in a JAR. A typical PHP deployment ships the `.php` source files to a server. The PHP runtime compiles each script into opcodes for execution. OPcache can cache those opcodes for reuse.

## PHP features

PHP is open source and runs on Windows, macOS, and Linux. It has database drivers for systems such as MySQL, PostgreSQL, and SQLite. You can write procedural code with functions or organize an application into classes. The standard library provides many built-in functions.

## Sessions and stateless HTTP

HTTP is stateless. A new request does not automatically carry the application state from a previous request. With cookie-based PHP sessions, the browser sends a session ID in a cookie. PHP uses that ID to load the corresponding server-side data into `$_SESSION`. In the lesson, a name entered in a form can be saved in the session and read on a later page without adding a database.

## Where the fundamentals apply

Plain PHP can be used to build a small prototype. The same fundamentals help when maintaining existing web applications, extending a CMS such as WordPress, or working with a framework such as Laravel or Symfony.

[PHP Manual — OPcache](https://www.php.net/manual/en/book.opcache.php) · [PHP Manual — Sessions](https://www.php.net/manual/en/book.session.php)
