<?php
$servername = 'localhost';
$username = 'root';
$passwrod = '';
$dbname = 'workfile';
try {
	$conn = new mysqli($servername,$username,$passwrod,$dbname);
	$conn->set_charset("utf8");
	echo "yse connecting";
} catch (mysqli_sql_exception $e) {
	die ("onet connected");
}
?>