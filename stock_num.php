<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="stylesheets/main.css" /> 
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <title>Customer Interduction</title>
  <style>
            body  {
                background-image: url("photos/black backround");
                height: 900px;
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
                position: relative;
            }
            <style>
.center {
  margin: auto;
 width: 10%;
  border: 1px solid #73AD21;

}
        </style>
</head>
<body>

<?php
 require("includes/connection.php");
 require("includes/database_rows.php");

$_SESSION['video'] = "home";

//require("includes/database_rows.php");

if(empty($_COOKIE["userId"]) or (!isset($_COOKIE["userId"]))){
  $_SESSION['message'] = "Not a valid employee";

 header("Location: index.php");
  exit;
}







if(isset($_COOKIE["userId"])){
  $userId = $_COOKIE["userId"];
 
$emp_arry = Employee($userId);
$first = $emp_arry[0];
$last = $emp_arry[1];      
$position = $emp_arry[2];
$emp_id = $emp_arry[3];
$dealer_id = $emp_arry[4];
$name = $first . ' ' . $last;
}

if (isset($_POST['submit'])) {

         if(empty($_POST['stock'])){
           $errors[] = "Stock Number is empty";
         }else{       
          $_SESSION['stock'] = strtoupper($_POST['stock']);
         }

         if(isset($_SESSION['stock'])){
          $stock = $_SESSION['stock'];
         }else{
          $errors[] = "Stock Number is empty";
         }


 if (!empty($errors)) {

                    foreach ($errors as $value) {
                        echo "<div class=\"errors\">$value</div>";
                    }
                } else {
                 
    $query = "SELECT * ";
    $query .= "FROM vehicle ";
    $query .= "WHERE vehicle_stock_num   = '{$stock}' ";

echo $query;
    $result_set = mysqli_query($con, $query)
            or die('Query failed: ' . mysqli_error($con));

    $row = mysqli_fetch_array($result_set);
 
    
    if(isset($row['vehicle_index'])){

       header("Location: show_vehicle.php?stock=$stock");
          exit;
    }else{
        header("Location: vehicle_entry.php?stock=$stock");
          exit;
    }


   
  }
}
 
        $rows[] = "\n<table width='100%'><tr><td width = 10px>Stock Number</td></table></div>\n";
$checkModle = '';

        $query = "SELECT * ";
        $query .= "FROM vehicle ";
        $query .= "WHERE vehicle_company = '{$dealer_id}' ";
            
        $query .= "ORDER BY vehicle_make, vehicle_model";


        $result_set = mysqli_query($con, $query)
                or die('Query failed: ' . mysql_error());

        while ($row = mysqli_fetch_array($result_set)) { // start while

            $vehicle_index = $row['vehicle_index'];      
            $vehicle_stock_num = $row['vehicle_stock_num'];
            $vehicle_year = $row['vehicle_year'];
            $vehicle_make = $row['vehicle_make'];
            $vehicle_model = $row['vehicle_model'];
            $vehicle_trim = $row['vehicle_trim'];
            $vehicle = $vehicle_year . ' ' . $vehicle_make . ' ' . $vehicle_model . ' ' . $vehicle_trim ;

           $bid_satus = 'Offer';
           $rows[] = "\n<div id=\"$bid_satus\"><a href=show_vehicle.php?stock=$vehicle_stock_num><table width='100%'><tr><td width = 300px>$vehicle_stock_num</td> <td>$vehicle</td></tr></table></a> </div>";
       }
      

require("toolbar_sales.php");
  ?>

     <form action="stock_num.php" method="post">

<center>
                  <h2>Enter Stock Number</h2> 
                    <table>
                     
                        
                        
                       
                                <input type="text" name="stock" size="30" value="<?php if (isset($_POST['stock'])) echo $_POST['stock'] ?>"	/>

                                
                <br />
                <br />			

               
                    <input type="submit" name="submit" value="Submit"/>

</center>


      <div id="content">
                <?php
              


                $result = count($rows);
                $count = 0;

                while ($count < $result) {
                    $load = $rows[$count];
                    echo $load;

                    $count++;
                }
                ?>


        </div>
