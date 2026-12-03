<?php include "header_inc.php" ?>
<ul id = "master">   
        <?php
            include ("classes.php");
        // here we are reading the data from a database instead of a JSON file or a PHP array
            $db = new DB();

            
            $exhibits = $db->execute("SELECT * FROM Exhibits");

            foreach ($exhibits as $i =>$object): 
            
            ?>
         <li><a href="details.php?index=<?php echo $i ?>">
            <?php echo $object["title"] ?>
         </a> </li>
        
    <?php endforeach; ?>
    </ul>
<?php include "footer_inc.php" ?>
