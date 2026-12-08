 <?php

echo "PHP Version: " . PHP_VERSION . "<br><br>";

echo "MySQLi: ";
echo extension_loaded('mysqli') 
    ? "Installed" : "Not Installed";

echo "<br>";

echo "MySQL Native Driver: ";
echo extension_loaded('mysqlnd') 
    ? "Installed" : "Not Installed";

echo "<br>";

echo "get_result(): ";
echo method_exists('mysqli_stmt', 'get_result') 
    ? "Available" : "Not Available";

echo "<br>";

echo "str_contains(): ";
echo function_exists('str_contains') 
    ? "Available" : "Not Available";

?>