<?php
echo 'cainfo: ' . ini_get('curl.cainfo') . "<br>";
echo 'cafile: ' . ini_get('openssl.cafile') . "<br>";
echo 'File exists: ' . (file_exists(ini_get('openssl.cafile')) ? 'Yes' : 'No') . "<br>";
?>
