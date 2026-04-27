<?php 
// DB credentials.
// DB credentials.
define('DB_HOST','localhost'); // ✅ FIXED
define('DB_USER','u112640626_tms');
define('DB_PASS','N%NtGFyimt9DfXX');
define('DB_NAME','u112640626_tms');
// Establish database connection.
try
{
$dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME,DB_USER, DB_PASS,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
}
catch (PDOException $e)
{
exit("Error: " . $e->getMessage());
}
?>