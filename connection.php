<?php

    $database= new mysqli("localhost","root","","puskesmas",3306 );
    if ($database->connect_error){
        die("Connection failed:  ".$database->connect_error);
    }

?>