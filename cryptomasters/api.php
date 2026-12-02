<?php

include ("classes.php");

//Export a JSON to the client
header('Content-Type: application/json');
//header('Content-Type: image/png'); //this is for images, but we are not using it here
header('Access-Control-Allow-Origin: *'); //allow all origins to access this API

// we don't need the if statement below, because we are using the null coalescing operator (??) to set the default value of $code to "BTC" if it is not set in the GET request.
//if(!isset($_GET["code"])) {
//    $code = "BTC";
//    } else {
//    $code = $_GET["code"];
//    }

$code = $_GET["code"] ?? "BTC"; //if code is not set, default to BTC

$converter = new CrytoConverter(currencyCode: $code);

//$converter = getConverter();

$rateInUSD = $converter?->convert(); //if $converter is not null, call convert() method, otherwise return null
echo "{ \"rate\" : $rateInUSD }";
