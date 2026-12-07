<?php
session_start();
/////////////////////////////////////Vehicle Requirements//////////////////////////////////////////////////////////////////////////

echo '<h2 style="color:Tomato;" >Vehicle Requirements</h2>';

 echo $_SESSION['vehicleType'] . '<br>';
echo $_SESSION['milesAnswer'] . '<br>';
echo $_SESSION['paymentAnswer'] . '<br>';
echo $_SESSION['priceAnswer'] . '<br>';
 echo '<h3>' . $_SESSION['points'] . '<br><h3>';

///////////////////////////////////Preferred Colors////////////////////////////////////////////////////////////////////////////

echo '<h2 style="color:Tomato;" >Preferred Colors</h2>';

echo $_SESSION['likePoints1'] . '<br>';
echo $_SESSION['like1'] . '<br>';
echo $_SESSION['dislikePoints1'] . '<br>';
echo $_SESSION['dislike1'] . '<br>';
echo $_SESSION['allColorsPreferred1'] . '<br>';
echo '<h3>' . $_SESSION['points1'] . '<br><h3>';



////////////////////////////////Avoid Colors////////////////////////////////////////////////////////////////////////////////////

echo '<h2 style="color:Tomato;" >Avoid Colors</h2>';

echo $_SESSION['likePoints2'] . '<br>';
echo $_SESSION['like2'] . '<br>';
echo $_SESSION['dislikePoints2'] . '<br>';
echo $_SESSION['dislike2'] . '<br>';
echo  $_SESSION['allColorsAvoid2'] . '<br>';
echo '<h3>' . $_SESSION['points2'] . '<br><h3>';


////////////////////////////////Equipment////////////////////////////////////////////////////////////////////////////////////

echo '<h2 style="color:Tomato;" >Equipment</h2>';

echo '<h4>' . $_SESSION['equipmentRight'] . '</h4>';

echo '<h4>' . $_SESSION['equipmentWrong'] . '</h4>';

echo '<h4>' . $_SESSION['equipmentAll'] . '</h4>';

echo '<h3>' . $_SESSION['equipmentPoints'] . '<br><h3>';

////////////////////////////////////Names//////////////////////////////////////////////////////////////////////////////

echo '<h2 style="color:Tomato;" >Name</h2>';

echo '<h4>' . $_SESSION['male'] . '</h4>';

echo '<h4>' . $_SESSION['female'] . '</h4>';

echo '<h3>' .  $_SESSION['nameTotal'] . '<h3>';

//echo '<h3>' .  $_SESSION['totalPoints'] . '<h3>';



//////////////////////////All Points///////////////////////////////////////////////////////////////////////////////////

//echo '<h3>' . $_SESSION['allPoins'] . '<h3>';


///////////////////////////////////////////////Go to home page////////////////////////////////////////////////////////

echo "<form action=\"home.php\" method=\"post\">";

?>


<h1><input   type="submit" name="Home Page" value="Home Page"/></h1>
