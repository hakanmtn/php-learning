<?php

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST ['title'] ?? '');
    $description = trim($_POST ['description'] ??'');
    
    if($title ===''|| $description === '') {
        echo '<p>Please enter a title and a description.</p>';
    } else {
        require_once __DIR__ .'/db.php';

        $db = new DB();

        if($db->createTicket($title, $description)) {
            header('Location: index.php', true,303);
            exit;
        };

        echo "<p>Could not save the ticket.</p>";
    }
}

?>


<form method="POST" action="create.php">
    <label for="title">The problem</label>
    <input id="title" name = "title">
    <label for="description">Description </label>
    <textarea id="description" name="description"></textarea>
    <button type="submit">Create ticket</button>
</form>


