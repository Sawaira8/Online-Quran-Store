<?php

$conn = mysqli_connect("localhost","root","","quran_store");

if($conn){
    echo "Database Connected Successfully";
}else{
    echo mysqli_connect_error();
}

?>