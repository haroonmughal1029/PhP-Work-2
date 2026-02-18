<?php
    session_start();
    error_reporting(~E_WARNING);
    $connection = mysqli_connect(
        "localhost", // server/host name
        "root", // dbms admin username
        "",  // dbms admin password
        "mughal_highschool" // datababase name
    );

    if($connection) {
        $_SESSION["db_info"] = [
            "status" => true,
            "message"=> "Database connected"
        ];
    } else {
        $_SESSION["db_info"] = [
            "status" => false,
            "message"=> "ERROR: Database isn't connected"
        ];
    }
    return $connection;
?>