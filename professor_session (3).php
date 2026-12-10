//DJOUANI Nour ElHouda
<?php
session_start();


if (!isset($_SESSION["user_id"]) || !isset($_SESSION["username"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit();
}
//BOUCHRIT Noussaiba 
if ($_SESSION["role"] != "prof") {

    header("Location: student.php");
    exit();

} 
else {
    echo "Access granted! Welcome Professor";
}
?>
