<?php
class Conventor {}

interface CanConvert {
    public function convert(float $value): float;
}

class CrytoConverter extends Conventor {
    //properties
    //properties can include OPTIONAL data types and default values
    //properties can be public, private or protected
    public string $currencyCode;

    //function __construct(public string $currencyCode) {} 
    //it works too, you don't need to declare the property before the constructor, 
    // but it is a good practice to do so.
    function __construct(string $currencyCode) {
        $this->currencyCode = $currencyCode;
    }

    //methods
    public function convert(float $value = 1): float | bool{
        $code = $this->currencyCode;
        $url = "https://cex.io/api/ticker/$code/USD";
        $json = file_get_contents($url);
        if($json) {
            $data = json_decode($json);
            $last = $data->last;
            //var_dump($data);
            //echo $data->last;
            return $last * $value;
        }else {
            echo "Error fetching data from API.";
            return false;
        }
    }
}

$c = new CrytoConverter(currencyCode: "BTC"); //only "BTC" works too