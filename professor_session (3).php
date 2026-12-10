//DJOUANI Nour ElHouda   Grp:2
<?php
session_start();


if (!isset($_SESSION["user_id"]) || !isset($_SESSION["username"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit();
}

//BOUCHRIT Noussaiba Grp:2

if ($_SESSION["role"] != "prof") {

    header("Location: student.php");
    exit();

} 
else {
    echo "Access granted! Welcome Professor";
}
?>
