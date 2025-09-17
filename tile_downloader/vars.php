<?php
    include "settings.php";

    function get_coordinates($debug) {
        // Check for entered coordinates 
        if (isset($_GET["z"]) && isset($_GET["x"]) && isset($_GET["y"])) {
            $z = $_GET["z"];
            $x = $_GET["x"];
            $y = $_GET["y"];
            
            if ($debug == true) {
                echo "Z: $z <br>";
                echo "X: $x <br>";
                echo "Y: $y <br>";
            }

            return [$z, $x, $y];
        } else {
            if ($debug == true) {
                echo "coordinates not set <br>";
            }
        }
    }

    function get_download_var($debug) {
        // Check for entered coordinates 
        if (isset($_GET["download"])) {
            return $_GET["download"];
        } else {
            if ($debug == true) {
                echo "download not set <br>";
            }
        }
    }
?>
