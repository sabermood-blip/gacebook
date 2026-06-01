

<?php
$host="localhost";
$username="root";
$password="";
$dbname="gacebook";

$conn=mysqli_connect($host,$username,$password,$dbname);
if(isset($conn)){
    echo "اتصال ناجح يا عم صابر";
}else{
    echo "فشل الاتصال";
}

?>