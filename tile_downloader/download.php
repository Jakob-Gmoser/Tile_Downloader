<?php
    include "database.php";

    function download($server_url, $server_urls, $z, $x, $y, $debug) {
        // Before we are downloading the tile, we are checking if it  exists
        if (!check_if_tile_exists($z, $x, $y) || check_if_file_is_corrupt($z, $x, $y, $debug)) {
            // Get the url to the tile server
            $url = "$server_url/$z/$x/$y.png";
            $options = [
                'http' => [
                    'header' => "User-Agent: MyCustomUserAgent/1.0\r\n"
                ]
            ];  
            $context = stream_context_create($options);
            
            // Check if the request was successfull
            try {
                if (file_put_contents("tiles/$z/$x/$y/tile.png",  file_get_contents($url, false, $context)))
                {   
                    if ($debug == true) {
                        echo "File downloaded successfully <br>";
                    }
                    
                    if (check_if_file_is_corrupt($z, $x, $y, $debug)) {
                        if ($debug == true) {
                            echo "Downloading again. <br>";
                        }

                        //download(get_server_url($server_urls, $debug), $server_urls, $z, $x, $y, $debug);
                    }

                    set_data(true, false, $server_url, $debug);
                } else
                {   
                    if ($debug == true) {
                        echo "File downloading failed. <br>";
                    }

                    set_data(false, true, $server_url, $debug);

                    //download(get_server_url($server_urls, $debug), $server_urls, $z, $x, $y, $debug);
                }
            } catch (Exception $e) {
                if ($debug == true) {
                    echo $e;
                    echo "File downloading failed. <br>";

                    set_data(false, true, $server_url, $debug);
                    
                    //download(get_server_url($server_urls, $debug), $server_urls, $z, $x, $y, $debug);
                }
            }
        } else {
            if ($debug == true) {
                echo "No need to download this tile <br>";
            }

            set_data(false, false, $server_url, $debug);
        }
    }

    function get_server_url($server_urls, $debug) {
        $server_url = $server_urls[rand(0, count($server_urls) - 1)];

        if ($debug == true) {
            echo "We use this url $server_url <br>";
        }
        
        return $server_url;
    }
?>
