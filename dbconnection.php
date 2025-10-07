<?php

    $conn = new mysqli("localhost", "root", "", "crudPHP");
    if($conn->connect_error){
        echo "Connection Faild ".$conn->connect_error;
    }