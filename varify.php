
  <?php  
if (isset($_POST['bdate'])){
    $bdate = $_POST['bdate'];
    $age = (date("Y-m-d") - $bdate);
    
    //print_r($age);exit;



}  //if age if 17 or younger error msg
if ($age >= 21) {
    // echo "Must 21 or older.";
    header("location:http://krkdb.com/index.php");
   
    
}
else{ //if age is 120 or greather error msg
   
   
      header("location:http://krkdb.com/index.html");
    }





?>
