<?php
    error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);  

    include "settings.php";
    include "send.php";
    include "vars.php";
    include "create_folders.php";
    include "download.php";

    $coordinates = get_coordinates($debug);

    create_tiles_folder($debug);
    create_folders($coordinates[0], $coordinates[1], $coordinates[2], $debug);

    download(get_server_url($server_urls, $debug), $server_urls, $coordinates[0], $coordinates[1], $coordinates[2], $debug);

    send_image($coordinates[0], $coordinates[1], $coordinates[2], $debug, $show_png);
?>
