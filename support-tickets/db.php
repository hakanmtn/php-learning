<?php

class DB{

    public function execute($query){
        $db = new SQLite3(__DIR__ . "/data/tickets.db");

        $result= $db->query($query);

        return $result;
    }

    public function findTicketById(int $id)
    {
        $db = new SQLite3(__DIR__ . "/data/tickets.db");
        $statement = $db->prepare("SELECT id, title, description, status FROM tickets WHERE id = :id");
        $statement->bindValue(":id", $id, SQLITE3_INTEGER);

        return $statement->execute()->fetchArray(SQLITE3_ASSOC);
    }

    public function createTicket(string $title, string $description): bool
    {
            $db = new SQLite3(__DIR__ . "/data/tickets.db");
            $statement = $db->prepare(
                "INSERT INTO tickets (title,description) VALUES (:title, :description)"

            );

            if($statement === false){
                return false;
            }

            $statement->bindValue(':title', $title, SQLITE3_TEXT);
            $statement->bindValue(':description', $description, SQLITE3_TEXT);

            return $statement->execute() !== false;


    }

}