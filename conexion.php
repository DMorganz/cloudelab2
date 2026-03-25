<?php
function conexion() {
    $host = "host=dpg-d723d6dm5p6s73ckeeqg-a.oregon-postgres.render.com";
    $port = "port=5432";
    $dbname = "dbname=test_tc5w";
    $user = "user=test_tc5w_user";
    $password = "password=b8EntcXTJ3W0x2eChYmUj5QOnwEbGBps";

    $db = pg_connect($connStr);

    return $db;
}
?>