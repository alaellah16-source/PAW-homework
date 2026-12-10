<?php    
//-------------------- Full Name :Chennit Lina Grp:2-----------------------------
// Q1:connect to the database
$conn = mysqli_connect("localhost", "root", "", "attendance");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Q2: extract the username and the password 
$username = $_POST['username'];
$password = $_POST['password'];

//Q3: search for the corresponding user in the database
$query = "SELECT * FROM user_account WHERE username='$username'";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
    $user = mysqli_fetch_assoc($result);

//---------------------- Full Name : Bousbia Ala Ellah  Grp:2----------------------------
//Q4 :verify the password

    if(password_verify($password, $user['password'])) {

//Q5
    session_start();
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    
//Q6
    if ($user['role'] == 'student') {
    header("Location: student.php");
    }
    elseif ($user['role'] == 'prof') {
    header("Location: professor.php");
    }
    elseif($user['role'] == 'admin') {
    header("Location: admin.php");
    }

    exit();
    
    }else{
        echo "Password is incorrect";
    }

}else{
    echo "User not found";
}


