<?php
function get_connection($dbname){
    $servername = "localhost";
    $username = "root";
    $password = "";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    return $conn;
}

function set_data($downloaded, $failed, $source, $debug) {
    try {
        $conn = get_connection("tile_downloader");

        $downloaded = var_export($downloaded, true);
        $failed = var_export($failed, true);
        
        $sql = "INSERT INTO downloader(downloaded, from_memory, source, failed) VALUES ($downloaded, !$downloaded, '$source', $failed)";

        mysqli_query($conn, $sql);
    } catch (Exception $e) {
        if ($debug) {
            echo $e;
        }
    }
}
?>
