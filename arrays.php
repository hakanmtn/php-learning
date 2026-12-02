<?php

$title = 'PHP Fundamentals';
$list = array("id" =>4 ,0, 2, 3, "limit" => 5, 6, 7, 8, 9);
$countries = ["Turkey", "Germany", "USA", "France", "Italy"];

echo count($list);
echo "\n";
echo strlen($title);
echo "\n";

echo $list["id"];
echo $countries[2];


echo "\n---------------\n";

for($i=0; $i < count($countries); $i++){
    echo $countries[$i];
    echo "\n";
}

echo "--------------------\n";
foreach($countries as $i => $country){ ?>
<li>
    <article>
        <h2> <?php echo $i ?> : <?php echo $country; ?></h2>

    
 <?php
}

echo "--------------------\n";
foreach($countries as $i => $country): ?>
<li>
    <article>
        <h2> <?php echo $i ?> : <?php echo $country; ?></h2>

    
 <?php
endforeach;

