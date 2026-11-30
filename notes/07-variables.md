# 07 Variables

[PHP Basics — Variables](https://master.dev/courses/php/variables/)

## Variable tanımlama

PHP’de variable adı $ ile başlar. İlk assignment ile variable’ı oluşturursun ve önceden type yazman gerekmez. Derste bir string, bir integer ve bir boolean kullanılıyor. Assignment ve `echo` gibi statement’ları ; ile bitir. Kapanış tag’i `?>`, hemen önündeki son statement’ı sonlandırabilir.

## Case sensitivity

`$name` ve `$Name` iki ayrı variable. Yalnızca `$name` tanımlıysa `$Name`’i okumak undefined variable warning’i verir. Buna karşılık true, false ve null için büyük veya küçük harf aynı anlama gelir.

## Dynamic typing ve echo

Aynı variable önce string, sonra integer tutabilir. Java’da String olarak tanımladığın bir variable’a int atayamazsın. PHP’de `echo` kendi başına yeni satır eklemez. Ayrı satır istiyorsan double quotes içinde `\n` yazabilirsin. Bu CLI örneği bir class veya main method olmadan yukarıdan aşağıya çalışır.

```php
<?php
$name = 'Max';
echo $name;
echo "\n";
$name = 4;
echo $name;
```

## Variable variables

`$$name` ifadesinde PHP, `$name`’in içindeki string’i başka bir variable’ın adı olarak kullanır. Bu örnekte `$name`’in değeri 'course' olduğu için assignment `$course`’a yapılır.

```php
<?php
$name = 'course';
$$name = 'PHP Fundamentals';
echo $course;
```
