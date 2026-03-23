<?php
$mysqli = new mysqli("localhost","2437533","password","db_2437533");
if ($mysqli -> connect_errno) {
echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
exit();
}
?>
