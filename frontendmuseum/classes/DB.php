<?php
// SQLite
// Databases in HP: 1) custom providers, 2)PDO (PHP Data Objects)
// PDO is an abstract layer that allows you to use different databases without changing your code. It is a database access layer that provides a uniform method of access to multiple databases. It does not provide a database abstraction but it does provide a data-access abstraction.
// PDO is enabled by default in PHP 5.1 and later. It is a database access layer that provides a uniform method of access to multiple databases. It does not provide a database abstraction but it does provide a data-access abstraction.


class DB {

    function execute($query){
        $db = new SQLite3('./data/data.db');
        $result = $db->query($query);

        if($result){
            $all = [];
            while($row = $result->fetchArray(SQLITE3_ASSOC)){
                array_push($all, $row);

            };
        
        }
        return $all;
    }
}
