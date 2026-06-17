<?php
if (isset($_GET['nameandfamily'])   &&  !empty($_GET['nameandfamily'])   &&
isset($_GET['mellicode'])   &&  !empty($_GET['mellicode'])   &&
isset($_GET['username'])   &&  !empty($_GET['username'])){
$nameandfamily = $_GET['nameandfamily'];
$mellicode = $_GET['mellicode'];
$username =$_GET['username'];
}else
    exit("برخی از فیلد ها خالی است");
?>
<div  dir="ltr" style="text-align:left;">

    </div>

 

   <?php
$t= mysqli_connect("localhost", "root","","testmysql");
if(mysqli_connect_errno())
    exit("خطا".mysqli_connect_errno());

?>
<?php
$query="INSERT INTO table1(nameandfamily,mellicode,username) VALUES
('$nameandfamily','$mellicode','$username')";
if (mysqli_query($t,$query)===true)
   
    echo("<p_style='color:green;'><b>".$nameandfamily.
    "عضویت شما تایید شد"."</b></p>");
    else
        echo("<p style='color:red;'><b>عضویت شما تایید نشد</b></p>");

























     ?>