<?php

require_once __DIR__ . "/db.php";

$db = new DB();
$result = $db->execute('SELECT id, title, status FROM tickets ORDER BY id'); ?>
<p><a href="create.php">New Ticket</a> </p>

<ul>
    <?php
    while (($ticket = $result->fetchArray(SQLITE3_ASSOC)) !== false) { ?>

        <li>
            <a href="details.php?id=<?= $ticket['id'] ?>"> 
                  <?= htmlspecialchars($ticket['title']) ?> 
            </a> 
            (<?= htmlspecialchars($ticket['status']) ?>)
    
        </li>

    <?php } ?>

</ul>