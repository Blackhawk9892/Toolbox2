<?php
session_start();
?>

<!DOCTYPE html>
<!--
Add Dealer to stock tag program
-->
<html>
    <head>
        <title>Vehicle Entry</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="../stylesheets/main.css" /> 
    </head>
    <body>
        <div>
           
            <?php
          
          require("includes/connection.php");
          require("includes/database_rows.php");
          require("toolbar_sales.php");
          require("includes/functions.php");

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

         $query = "SELECT * ";
                $query .= "FROM company ";
                $query .= "WHERE comp_id   = '{$dealer_id}' ";
                


                $result_set = mysqli_query($con, $query)
                 or die('Query failed: ' . mysqli_error($con));
                $row = mysqli_fetch_array($result_set);

                 $comp_group = $row['comp_group'];

          if(isset($_GET["stock"])){
             $_SESSION["stock"] = $_GET["stock"];
            }

          if(isset($_SESSION["stock"])){
            $stock = $_SESSION["stock"];
            }

            if(isset($_POST['back'])){
               header("Location: show_vehicle.php?stock=$stock");
                        exit; 
            }
              

            echo " <center>  \n";
            echo "          <h1>Vehicle Edit </h1>\n";
            echo "          <h1>Stock Number $stock</h1>\n";
            echo "</center>\n";
            
          

            if (isset($_POST['update'])) {

                $year = $_POST['year'];
                
                $make = strtoupper($_POST['make']);
                $model = strtoupper($_POST['model']);
                $trim = strtoupper($_POST['trim']);
                $_POST['make'] = $make;
                $_POST['model'] = $model;
                $_POST['trim'] = $trim;

                if(empty($_POST['miles'])){
                     $miles = ' ';  
                }else{
                     $miles = $_POST['miles'];
                }

                if(empty($_POST['engine'])){
                     $engine = ' ';  
                }else{
                     $engine = strtoupper($_POST['engine']);
                     $_POST['engine'] = $engine;
                     $engine = replaceApostrophes($engine);
                }

                  if(empty($_POST['drive'])){
                     $drive = ' ';  
                }else{
                     $drive = strtoupper($_POST['drive']);
                     $_POST['drive'] = $drive;
                }

                  if(empty($_POST['body'])){
                     $body = ' ';  
                }else{
                     $body = strtoupper($_POST['body']);
                     $_POST['body'] = $body;
                     $body = replaceApostrophes($body);
                }

                if(empty($_POST['exterior'])){
                     $exterior = ' ';  
                }else{
                     $exterior = strtoupper($_POST['exterior']);
                     $_POST['exterior'] = $exterior;
                     $exterior = replaceApostrophes($exterior);
                }
               
                if(empty($_POST['interior'])){
                        $interior = ' ';
                }else{
                     $interior = strtoupper($_POST['interior']);
                     $_POST['interior'] = $interior;
                     $interior = replaceApostrophes($interior);
                }
              
                if(empty($_POST['option1'])){
                       $option1 = ' ';
                }else{
                        $option1 = strtoupper($_POST['option1']);
                        $_POST['option1'] =   $option1; 
                            $option1 =   replaceApostrophes($option1);                                                                                                                                                                         0;
                }

                if(empty($_POST['option2'])){
                       $option2 = ' ';
                }else{
                        $option2 = strtoupper($_POST['option2']);
                        $_POST['option2'] = $option2;                 
                        $option2 = replaceApostrophes($option2);
                }

                if(empty($_POST['option3'])){
                       $option3 = ' ';
                }else{
                        $option3 = strtoupper($_POST['option3']);
                        $_POST['option3'] = $option3;
                        $option3 = replaceApostrophes($option3);
                }

                if(empty($_POST['option4'])){
                       $option4 = ' ';
                }else{
                        $option4 = strtoupper($_POST['option4']);
                        $_POST['option4'] = $option4;
                        $option4 = replaceApostrophes($option4);
                }

                if(empty($_POST['option5'])){
                       $option5 = ' ';
                }else{
                        $option5 = strtoupper($_POST['option5']);
                        $_POST['option5'] = $option5;
                        $option5 = replaceApostrophes($option5);
                }

                if(empty($_POST['option6'])){
                       $option6 = ' ';
                }else{
                        $option6 = strtoupper($_POST['option6']);
                        $_POST['option6'] = $option6;
                        $option6 = replaceApostrophes($option6);
                }

                if(empty($_POST['option7'])){
                       $option7 = ' ';
                }else{
                        $option7 = strtoupper($_POST['option7']);
                        $_POST['option7'] = $option7;
                        $option7 = replaceApostrophes($option7);
                }

                if(empty($_POST['option8'])){
                       $option8 = ' ';
                }else{
                        $option8 = strtoupper($_POST['option8']);
                        $_POST['option8'] = $option8;
                        $option8 = replaceApostrophes($option8);
                }

                if(empty($_POST['option9'])){
                       $option9 = ' ';
                }else{
                        $option9 = strtoupper($_POST['option9']);
                        $_POST['option9'] = $option9;
                        $option9 = replaceApostrophes($option9);
                }

                if(empty($_POST['option10'])){
                       $option10 = ' ';
                }else{
                        $option10 = strtoupper($_POST['option10']);
                        $_POST['option10'] = $option10;
                        $option10 = replaceApostrophes($option10);
                }
 
                if(empty($_POST['option11'])){
                       $option11 = ' ';
                }else{
                        $option11 = strtoupper($_POST['option11']);
                        $_POST['option11'] = $option11;
                        $option11 = replaceApostrophes($option11);
                }

                if(empty($_POST['option12'])){
                       $option12 = ' ';
                }else{
                        $option12 = strtoupper($_POST['option12']);
                        $_POST['option12'] = $option12;
                        $_POST['option12'] = replaceApostrophes($option12);
                }

                if(empty($_POST['option13'])){
                       $option13 = ' ';
                }else{
                        $option13 = strtoupper($_POST['option13']);
                        $_POST['option13'] = $option13;
                        $option13 = replaceApostrophes($option13);
                }

                if(empty($_POST['option14'])){
                       $option14 = ' ';
                }else{
                        $option14 = strtoupper($_POST['option14']);
                        $_POST['option14'] = $option14;
                        $option14 = replaceApostrophes($option14);
                }

                if(empty($_POST['option15'])){
                       $option15 = ' ';
                }else{
                        $option15 = strtoupper($_POST['option15']);
                        $_POST['option15'] = $option15;
                        $option15 = replaceApostrophes($option15);
                }

                if(empty($_POST['option16'])){
                       $option16 = ' ';
                }else{
                        $option16 = strtoupper($_POST['option16']);
                        $_POST['option16'] = $option16;
                        $option16 = replaceApostrophes($option16);
                }


                if(empty($_POST['option17'])){
                       $option17 = ' ';
                }else{
                        $option17 = strtoupper($_POST['option17']);
                        $_POST['option17'] = $option17;
                        $option17 = replaceApostrophes($option17);
                }

                if(empty($_POST['option18'])){
                       $option18 = ' ';
                }else{
                        $option18 = strtoupper($_POST['option18']);
                        $_POST['option18'] = $option18;
                        $option18 = replaceApostrophes($option18);
                }

                if(empty($_POST['option19'])){
                       $option19 = ' ';
                }else{
                        $option19 = strtoupper($_POST['option19']);
                        $_POST['option19'] = $option19;
                        $_POST['option19'] = replaceApostrophes($option19);
                }

                if(empty($_POST['option20'])){
                       $option20 = ' ';
                }else{
                        $option20 = strtoupper($_POST['option20']);
                        $_POST['option20'] = $option13;
                        $option20 = replaceApostrophes($option20);
                }

                if(empty($_POST['option21'])){
                       $option21 = ' ';
                }else{
                        $option21 = strtoupper($_POST['option21']);
                        $_POST['option21'] = $option21;
                        $option21 = replaceApostrophes($option21);
                }

                if(empty($_POST['option22'])){
                       $option22 = ' ';
                }else{
                        $option22 = strtoupper($_POST['option22']);
                        $_POST['option22'] = $option22;
                        $option22 = replaceApostrophes($option22);
                }

                if(empty($_POST['option23'])){
                       $option23 = ' ';
                }else{
                        $option23 = strtoupper($_POST['option23']);
                        $_POST['option23'] = $option23;
                        $option23 = replaceApostrophes($option23);
                }
 

                if (!empty($errors)) {

                    foreach ($errors as $value) {
                        echo "<div class=\"errors\">$value</div>";
                    }
                } else {
// Update year

                     $stmt = $con->prepare("UPDATE vehicle
                        SET vehicle_year = ?
                        WHERE vehicle_stock_num = ?");

                       $stmt->bind_param("is", $year, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update make


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_make = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $make, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Model


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_model = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $model, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Trim


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_trim = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $trim, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Miles

                     $stmt = $con->prepare("UPDATE vehicle
                        SET vehicle_miles = ?
                        WHERE vehicle_stock_num = ?");

                       $stmt->bind_param("is", $miles, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Engine


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_engine = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $engine, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Drive


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_drive = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $drive, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Body Type


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_body_type = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $body, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Interior


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_interior = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $interior, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Exterior


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_color = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $exterior, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Option 1


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option1 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option1, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Option 2


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option2 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option2, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Option 3


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option3 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option3, $stock);
                       $stmt->execute();
                       $stmt->close();

// Update Option 4


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option4 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option4, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 5


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option5 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option5, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 6


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option6 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option6, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 7


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option7 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option7, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 8


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option8 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option8, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 9


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option9 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option9, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 10


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option10 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option10, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 11


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option11 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option11, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 12


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option12 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option12, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 13


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option13 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option13, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 14


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option14 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option14, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 15


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option15 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option15, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 16


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option16 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option16, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 17


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option17 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option17, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 18


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option18 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option18, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 19


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option19 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option19, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 20


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option20 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option20, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 21


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option21 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option21, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 22


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option22 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option22, $stock);
                       $stmt->execute();
                       $stmt->close();


// Update Option 23


                  $stmt = $con->prepare("UPDATE vehicle
                       SET vehicle_option23 = ?
                       WHERE vehicle_stock_num = ?");

                      $stmt->bind_param("ss", $option23, $stock);
                       $stmt->execute();
                       $stmt->close();












                   
               //  header("Location: show_vehicle.php?stock=$stock");
                      //  exit;
                   
                }
          //  }
            }   
                 $query = "SELECT * ";
                $query .= "FROM vehicle ";
                $query .= "WHERE vehicle_stock_num   = '{$stock}' ";
                


                $result_set = mysqli_query($con, $query)
                 or die('Query failed: ' . mysqli_error($con));
                $row = mysqli_fetch_array($result_set);

                $vehicle_index = $row['vehicle_index'];
                 $_POST['year'] = $row['vehicle_year'];
                 $_POST['make'] = $row['vehicle_make'];
                 $_POST['model'] = $row['vehicle_model'];
                 $_POST['trim'] = $row['vehicle_trim'];
                 $_POST['miles'] = $row['vehicle_miles'];
                 $_POST['engine'] = $row['vehicle_engine'];
                 $_POST['drive'] = $row['vehicle_drive'];
                 $_POST['body'] = $row['vehicle_body_type'];
                 $_POST['interior'] = $row['vehicle_interior'];
                 $_POST['exterior'] = $row['vehicle_color'];
                 $_POST['option1'] = $row['vehicle_option1'];
                 $_POST['option2'] = $row['vehicle_option2'];
                 $_POST['option3'] = $row['vehicle_option3'];
                 $_POST['option4'] = $row['vehicle_option4'];
                 $_POST['option5'] = $row['vehicle_option5'];
                 $_POST['option6'] = $row['vehicle_option6'];
                 $_POST['option7'] = $row['vehicle_option7'];
                 $_POST['option8'] = $row['vehicle_option8'];
                 $_POST['option9'] = $row['vehicle_option9'];
                 $_POST['option10'] = $row['vehicle_option10'];
                 $_POST['option11'] = $row['vehicle_option11'];
                 $_POST['option12'] = $row['vehicle_option12'];
                 $_POST['option13'] = $row['vehicle_option13'];
                 $_POST['option14'] = $row['vehicle_option14'];
                 $_POST['option15'] = $row['vehicle_option15'];
                 $_POST['option16'] = $row['vehicle_option16'];
                 $_POST['option17'] = $row['vehicle_option17'];
                 $_POST['option18'] = $row['vehicle_option18'];
                 $_POST['option19'] = $row['vehicle_option19'];
                 $_POST['option20'] = $row['vehicle_option20'];
                 $_POST['option21'] = $row['vehicle_option21'];
                 $_POST['option22'] = $row['vehicle_option22'];
                 $_POST['option23'] = $row['vehicle_option23'];
                 
 if (isset($_POST['delete'])) {
        $stmt = $con->prepare("DELETE FROM vehicle
                       WHERE vehicle_index = ?");

$stmt->bind_param("i", $vehicle_index);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Vehicle successfully deleted.";
    } else {
        echo "Vehicle record not found.";
    }
} else {
    echo "Error deleting vehicle: " . $stmt->error;
}

$stmt->close();
             }


                $required_fields = array('year', 'make', 'model', 'trim');

                foreach ($required_fields as $fieldname) {

                    if (!isset($_POST[$fieldname]) || empty($_POST[$fieldname])) {
                        $errors[] = 'This field is empty: ' . $fieldname;
                    }
                }

                $query = "SELECT * ";
                $query .= "FROM specifications ";
                $query .= "WHERE spec_year   = '{$year}' ";
                $query .= "AND spec_make   = '{$make}' ";
                $query .= "AND spec_model   = '{$model}' ";
                $query .= "AND spec_trim   = '{$trim}' ";


                $result_set = mysqli_query($con, $query)
                 or die('Query failed: ' . mysqli_error($con));
                $row = mysqli_fetch_array($result_set);
                if (empty($row)) {
                       $errors[] = "Run research_vehicles then start over";
                       $url = "veh_info/vehicle_research.php?" .
                          "year="  . urlencode($year) .
                          "&make=" . urlencode($make) .
                          "&model=" . urlencode($model) .
                          "&trim=" . urlencode($trim);

                       $errors[] = '<a href="' . $url . '" target="_blank">Research Vehicle</a>';
                    
                }


            ?>

            
            <form action="vehicle_edit.php" method="post">

                <center> 
                    <table>
                     
                        
                        <tr><td>Year:</td><td>
                                <input type="number" name="year" size="4" value="<?php if (isset($_POST['year'])) echo $_POST['year'] ?>"	/>

                        <tr><td>Make:</td><td>
                                <input type="text" name="make" size="30" value="<?php if (isset($_POST['make'])) echo $_POST['make'] ?>"	/>

                        <tr><td>Model:</td><td>
                                <input type="text" name="model" size="30" value="<?php if (isset($_POST['model'])) echo $_POST['model'] ?>"	/>

                        <tr><td>Trim:</td><td>
                                <input type="text" name="trim" size="30" value="<?php if (isset($_POST['trim'])) echo $_POST['trim'] ?>"	/>

                         <tr><td>Miles:</td><td>
                                <input type="number" name="miles" size="11" value="<?php if (isset($_POST['miles'])) echo $_POST['miles'] ?>"	/>

                         <tr><td>Engine:</td><td>
                                <input type="text" name="engine" size="60" value="<?php if (isset($_POST['engine'])) echo $_POST['engine'] ?>"	/>

                        <tr><td>Drive Type:</td><td>
                                <input type="text" name="drive" size="30" value="<?php if (isset($_POST['drive'])) echo $_POST['drive'] ?>"	/>

                         <tr><td>Body Type:</td><td>
                                <input type="text" name="body" size="30" value="<?php if (isset($_POST['body'])) echo $_POST['body'] ?>"	/>

                         <tr><td>Exterior:</td><td>
                                <input type="text" name="exterior" size="30" value="<?php if (isset($_POST['exterior'])) echo $_POST['exterior'] ?>"	/>

                        <tr><td>Interior Type / Color:</td><td>
                                <input type="text" name="interior" size="30" value="<?php if (isset($_POST['interior'])) echo $_POST['interior'] ?>"	/>
                        
                        

                        <tr><td>Option 1:</td><td>
                                <input type="text" name="option1" size="30" value="<?php if (isset($_POST['option1'])) echo $_POST['option1'] ?>"	/>  

                        <tr><td>Option 2:</td><td>
                                <input type="text" name="option2" size="30" value="<?php if (isset($_POST['option2'])) echo $_POST['option2'] ?>"	/> 
                                
                        <tr><td>Option 3:</td><td>
                                <input type="text" name="option3" size="30" value="<?php if (isset($_POST['option3'])) echo $_POST['option3'] ?>"	/>  
                                
                        <tr><td>Option 4:</td><td>
                                <input type="text" name="option4" size="30" value="<?php if (isset($_POST['option4'])) echo $_POST['option4'] ?>"	/>  
                                   
                        <tr><td>Option 5:</td><td>
                                <input type="text" name="option5" size="30" value="<?php if (isset($_POST['option5'])) echo $_POST['option5'] ?>"	/> 

                        <tr><td>Option 6:</td><td>
                                <input type="text" name="option6" size="30" value="<?php if (isset($_POST['option6'])) echo $_POST['option6'] ?>"	/> 
                                
                        <tr><td>Option 7:</td><td>
                                <input type="text" name="option7" size="30" value="<?php if (isset($_POST['option7'])) echo $_POST['option7'] ?>"	/>  
                        
                        <tr><td>Option 8:</td><td>
                                <input type="text" name="option8" size="30" value="<?php if (isset($_POST['option8'])) echo $_POST['option8'] ?>"	/>  
                                
                        <tr><td>Option 9:</td><td>
                                <input type="text" name="option9" size="30" value="<?php if (isset($_POST['option9'])) echo $_POST['option9'] ?>"	/>  

                        <tr><td>Option 10:</td><td>
                                <input type="text" name="option10" size="30" value="<?php if (isset($_POST['option10'])) echo $_POST['option10'] ?>"	/> 
                        
                        <tr><td>Option 11:</td><td>
                                <input type="text" name="option11" size="30" value="<?php if (isset($_POST['option11'])) echo $_POST['option11'] ?>"	/> 
                                
                        <tr><td>Option 12:</td><td>
                                <input type="text" name="option12" size="30" value="<?php if (isset($_POST['option12'])) echo $_POST['option12'] ?>"	/>  
                                
                        <tr><td>Option 13:</td><td>
                                <input type="text" name="option13" size="30" value="<?php if (isset($_POST['option13'])) echo $_POST['option13'] ?>"	/>  

                        <tr><td>Option 14:</td><td>
                                <input type="text" name="option14" size="30" value="<?php if (isset($_POST['option14'])) echo $_POST['option14'] ?>"	/>  

                        <tr><td>Option 15:</td><td>
                                <input type="text" name="option15" size="30" value="<?php if (isset($_POST['option15'])) echo $_POST['option15'] ?>"	/>  

                        <tr><td>Option 16:</td><td>
                                <input type="text" name="option16" size="30" value="<?php if (isset($_POST['option16'])) echo $_POST['option16'] ?>"	/>  
                                
                            <tr><td>Option 17:</td><td>
                                <input type="text" name="option17" size="30" value="<?php if (isset($_POST['option17'])) echo $_POST['option17'] ?>"	/> 
                        
                        <tr><td>Option 18:</td><td>
                                <input type="text" name="option18" size="30" value="<?php if (isset($_POST['option18'])) echo $_POST['option18'] ?>"	/> 
                                
                        <tr><td>Option 19:</td><td>
                                <input type="text" name="option19" size="30" value="<?php if (isset($_POST['option19'])) echo $_POST['option19'] ?>"	/>  
                                
                        <tr><td>Option 20:</td><td>
                                <input type="text" name="option20" size="30" value="<?php if (isset($_POST['option20'])) echo $_POST['option20'] ?>"	/>  

                        <tr><td>Option 21:</td><td>
                                <input type="text" name="option21" size="30" value="<?php if (isset($_POST['option21'])) echo $_POST['option21'] ?>"	/>  

                        <tr><td>Option 22:</td><td>
                                <input type="text" name="option22" size="30" value="<?php if (isset($_POST['option22'])) echo $_POST['option22'] ?>"	/>  

                        <tr><td>Option 23:</td><td>
                                <input type="text" name="option23" size="30" value="<?php if (isset($_POST['option23'])) echo $_POST['option23'] ?>"	/>  
                                     
                                
                                 
                                
                                                 
                                



                    </table>    
           
           
                <br />
                <br />			

               
                    <input type="submit" name="update" value="Update"/>
                     <br />
                <br />
                <input type="submit" name="back" value="Back"/>
                     <br />
                <br />

                    <input type="submit" name="delete" value="Delete"/>
                    
                     </center> 
                

        </div>
    </body>
</html>
