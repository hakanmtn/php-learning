# 08 Strings

[PHP Basics — Strings](https://master.dev/courses/php/strings/)

## Concatenation için nokta operatörü

Java’da string’leri `+` ile birleştirirsin. PHP’de concatenation için `.` kullanırsın. Operatör, iki parçadan yeni bir string üretir.

```php
$title = 'PHP Fundamentals';
$message = 'Welcome to ' . $title;
```

## Single quotes ve double quotes

Single quotes içindeki `$title` olduğu gibi kalır. Double quotes kullanınca PHP, `$title` yerine variable’ın değerini koyar. Buna interpolation denir.

```php
echo 'Welcome to $title'; // Welcome to $title
echo "Welcome to $title"; // Welcome to PHP Fundamentals
```

## Multiline strings ve heredoc

Heredoc, `<<<PRETTYJSON` gibi bir opening identifier ile başlar ve aynı identifier ile kapanır. Double quotes gibi interpolation yapar. İçine JSON yazarsan sonuç bir string olur. PHP bu adımda JSON’u parse etmez veya doğrulamaz.

## Nowdoc ile metni olduğu gibi tutma

Opening identifier’ı single quotes ile yazarsan nowdoc elde edersin. `<<<PRETTYJSON` içindeki `$message2` değeriyle değiştirilir. `<<<'PRETTYJSON'` içinde ise `$message2` metin olarak kalır. Closing identifier her iki biçimde de tırnaksız yazılır.

## Interpolation hesaplama yapmaz

`$year` değeri 2024 ise `"$year + 1"` metni 2024 + 1 olur. Interpolation yalnızca `$year`’ı değeriyle değiştirir. 2025 yazdırmak için toplamı önce PHP kodunda hesaplayıp sonucu string’e yerleştirirsin.

[PHP Manual – Strings](https://www.php.net/manual/en/language.types.string.php)
