<?php

require_once __DIR__ ."/db.php";

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if($id === false || $id < 1) {
    echo 'Invalid ticket ID.';
    exit;
}

$db = new DB();
$ticket = $db->findTicketById($id);

if($ticket === false) {
    http_response_code(404);
    echo 'Ticket not found.';
    exit;
} ?>

<h1><?= htmlspecialchars($ticket['title']) ?></h1>
<p><?= htmlspecialchars($ticket['description']) ?> </p>
<p>Status: <?= htmlspecialchars($ticket['status'])?></p>

<a href="index.php">Back to ticket</a>





