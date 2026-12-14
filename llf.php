<?php

$file = "/etc/passwd";

echo "File exists: ";
var_dump(file_exists($file));

echo "Is readable: ";
var_dump(is_readable($file));

echo "PHP user: ";
var_dump(get_current_user());

echo "File content:\n";
var_dump(file_get_contents($file));

?>
