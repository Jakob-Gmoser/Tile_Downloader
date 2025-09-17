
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

function get_data() {
    $conn = get_connection("tile_downloader");

    $sql = "SELECT 
                source,
                SUM(CASE WHEN downloaded = 1 THEN 1 ELSE 0 END) AS downloaded,
                SUM(CASE WHEN from_memory = 1 THEN 1 ELSE 0 END) AS from_memory,
                SUM(CASE WHEN failed = 1 THEN 1 ELSE 0 END) AS failed
            FROM 
                downloader
            GROUP BY 
                source;";
    $result = mysqli_query($conn, $sql);

    $data = array();
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    mysqli_close($conn);

    return json_encode($data);
}

$data = get_data();

function reset_database() {
    $conn = get_connection("tile_downloader");

    $sql = "DELETE FROM downloader";

    mysqli_query($conn, $sql);
}

include "delete_tiles.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $directory = "../tile_downloader/tiles";

    delete_all_tiles($directory);
    create_tiles_folder($directory);

    reset_database();
} 
?>
