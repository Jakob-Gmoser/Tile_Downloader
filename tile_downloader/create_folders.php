<?php
    function create_tiles_folder($debug) {
        $directory = "tiles";

        if (!file_exists($directory)) {
            // Created directory
            if (mkdir($directory, 0777, true)) {
                if ($debug == true) {
                    echo "Created tiles directory <br>";
                }
            } else {
                if ($debug == true) {
                    echo "It's not possible to create the tiles folder <br>";
                }
            }
        } else {
            if ($debug == true) {
                echo "The tiles folder allready exists <br>";
            }
        }
    }

    function create_folders($z, $x, $y, $debug) {
        $directory = "tiles/$z/$x/$y";

        if (!file_exists($directory)) {
            // Created directory
            if (mkdir($directory, 0777, true)) {
                if ($debug == true) {
                    echo "Created tile folders <br>";
                }
            } else {
                if ($debug == true) {
                    echo "It's not possible to create this tile folder <br>";
                }
            }
        } else {
            if ($debug == true) {
                echo "This tile allready exists <br>";
            }
        }
    }

    function check_if_file_is_corrupt($z, $x, $y, $debug) {
        $file = "tiles/$z/$x/$y/tile.png";
        
        try {
            if (getimagesize($file) !== false) {
                if ($debug == true) {
                    echo "png file is not corrupt <br>";
                }

                $corrupt = false;
            } else {
                if ($debug == true) {
                    echo "png file is corrupt <br>";
                }

                $corrupt = true;
            }
        } catch (Exception $e) {
            if ($debug == true) {
                echo "png file is corrupt <br>";
            }

            $corrupt = true;
        }

        return $corrupt;
    }

    function check_if_tile_exists($z, $x, $y) {
        $file = "tiles/$z/$x/$y/tile.png";

        return file_exists($file);
    }
?>
