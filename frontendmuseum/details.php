<?php include "header_inc.php" ?>

   
        <?php
            //Request All Errors to be reported
            ini_set("display_errors", 1);
            ini_set("display_startup_errors",1);
            error_reporting(E_ALL);


            include ("classes.php");
        // here we are reading the data from a database instead of a JSON file or a PHP array
            $db = new DB();

            try{
            $exhibits = $db->execute("SELECT * FROM Exhibits");
            $index = $_GET["index"] ?? 0;
            if($index >= count($exhibits)){
                 echo "<h4>ERROR</h4>";
                 exit();  
            }
            $object = $exhibits[$_GET["index"] ?? 0];
            }catch(Exception $e)
            {   echo "<h4>ERROR</h4>";  }
            ?>
            <article>
              
                <h2><?php echo $object["title"]; ?></h2>
                <p><?php echo $object["description"]; ?></p>
                <img src="gallery/<?php echo $object["image"]; ?>"
                        fetchpriority="high" decoding="sync">
            </article>
        
  <?php include "footer_inc.php" ?>