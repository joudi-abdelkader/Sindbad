<?php
define("host","localhost");
define("user","root");
define("password","");
define("db_name","travel_hosting");
$con = mysqli_connect(host, user, password, db_name);
if(!$con){
    die("Connection failed: ". mysqli_connect_error());
}

?>