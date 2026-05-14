<?php
// check_fsock.php
if (function_exists('fsockopen')) {
    echo "fsockopen is enabled.\n";
} else {
    echo "fsockopen is disabled.\n";
}
if (extension_loaded('openssl')) {
    echo "openssl is loaded.\n";
} else {
    echo "openssl is NOT loaded.\n";
}
?>
