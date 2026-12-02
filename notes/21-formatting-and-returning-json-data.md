# 21 Formatting & Returning JSON Data

The Crypto Masters endpoint sends the USD rate to its client as JSON. [Course lesson](https://master.dev/courses/php/formatting-returning-json-data/)

## Inspect the response body

The lesson calls the endpoint with JavaScript's fetch(). On separate requests, response.text() shows the raw body and response.json() parses it. The original response fails to parse because the key uses single quotes. JSON requires double quotes around object keys. In a double-quoted PHP string, \" produces a literal double quote while PHP still interpolates the variable.

~~~php
echo "{ \"rate\" : $rateInUSD }";
~~~

## Send the response headers

~~~php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
~~~

Content-Type tells the client which format to expect. Check it under Network → Response Headers in browser DevTools. Call header() before sending any body output, including text or whitespace from an included PHP file. [PHP manual](https://www.php.net/manual/en/function.header.php)

The CORS header lets browser code from other origins read this response when the request does not include credentials. An origin is the combination of scheme, host, and port. The wildcard suits the public response shown in the lesson. [MDN](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Access-Control-Allow-Origin)

## Encode the rate

The manual string works when the converter returns a number. Interpolating false or null leaves the value blank and produces invalid JSON. Encoding the PHP array preserves numbers, false, and null as JSON values.

~~~php
echo json_encode(['rate' => $rateInUSD]);
~~~

[PHP manual for json_encode()](https://www.php.net/manual/en/function.json-encode.php)
