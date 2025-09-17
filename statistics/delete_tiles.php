
<?php
function delete_all_tiles($directory) {
    return is_file($directory) ?
                @unlink($directory) :
                array_map(__FUNCTION__, glob($directory.'/*')) == @rmdir($directory);
}

function create_tiles_folder($directory) {
    mkdir($directory, 0777, true);
}
?>
