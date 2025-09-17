<?php
    function send_image($z, $x, $y, $debug, $show_png) {
        $imagePath = "tiles/$z/$x/$y/tile.png";

        if (file_exists($imagePath)) {
            if ($show_png == true) {
                echo file_get_contents($imagePath);
            }
        } else {
            if ($debug == true) {
                echo "Could not find: $imagePath";
            }
        }
    }
?>
