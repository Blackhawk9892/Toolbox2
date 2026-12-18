<?php
$_SESSION['page'] = 'select_employee.php';
?>


<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>
    <head>
        <title>Select Employee For Authorization</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="stylesheets/main.css" /> 
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


    </head>


    <body>


        <?php
        require_once("includes/constants.php");
        require("includes/connection.php");
        require("includes/database_rows.php");
       // require("includes/pull_downs.php");
        require("toolbar_sales.php");

      echo "<center><h1>Complete Vehicle Information</h1></center>";

        require("includes/security.php");

        if(isset($_POST["back"])){
            
        }

         if(isset($_GET["index"])){
             $index = $_GET["index"];
               mysqli_query($con, "UPDATE not_complete SET nc_completed = 'yes'
                                         WHERE nc_index = '$index' ");
              unset($_GET["index"]);
            }

        $save_field_2 = '';

        if(isset($_COOKIE["userId"])){
            $userId = $_COOKIE["userId"];
        
         

        $emp_arry = Employee($userId);
        $first = $emp_arry[0];
        $last = $emp_arry[1];      
        $position = $emp_arry[2];
        $emp_id = $emp_arry[3];
        $dealer_id = $emp_arry[4];
    }
        if (isset($_SESSION['massage'])) {
            $mess = $_SESSION['massage'];
            echo "<center><h2>$mess</h2></center>";
            unset($_SESSION['massage']);
    }


        $bid_satus = 'sold';
         $rows[] = "\n<table width='100%'><tr><td width = 100px>Stock Number1</td><td width = 100px>Date and Time</td><td>Dealer</td></tr></table></div>\n";

    
        

       
$compl = 'no';

  $bid_satus = 'sold';
         $rows[] = "\n<table width='100%'><tr><td width = 100px>Stock Number</td></table></div>\n";
        
        $query = "SELECT * ";
        $query .= "FROM not_complete "; 
        $query .= "WHERE nc_completed   = '{$compl}' ";       
        $query .= "ORDER BY nc_dealer_id, nc_date";


        $result_set = mysqli_query($con, $query)
                or die('Query failed: ' . mysql_error());

        while ($row = mysqli_fetch_array($result_set)) { // start while

            $nc_index = $row['nc_index'];      
            $nc_stock_num = $row['nc_stock_num'];
            $nc_completed = $row['nc_completed'];
            $nc_dealer_id = $row['nc_dealer_id'];
            $nc_date = $row['nc_date'];
           

         /*  if($emp_position == 'Sales'){
            $bid_satus = 'offer';
           }else{
            $bid_satus = 'photos';
           }*/

             $bid_satus = 'photos';
          //  $rows[] = "\n<div id=\"$bid_satus\"><a href=complete.php?index=$nc_index><table><tr><td width = 100px>$nc_stock_num</td> <td>$nc_date</td></tr></table></a> </div>";
         $rows[] = "\n<div id=\"$bid_satus\"><table width='100%'><tr><td width = 20px> $nc_stock_num</td></table></div>\n";
            $bid_satus = 'offer';
            $rows[] = "\n<div id=\"$bid_satus\"><a href=complete.php?index=$nc_index><table><tr><td width = 100px>$nc_stock_num</td> <td width = 100px>$nc_date</td> <td>$nc_dealer_id</td></tr></table></a> </div>";
           
       }
   
        ?>	
        
 
        
            <form action="complete.php" method="post">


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

    </form>											
</body>
</html>
