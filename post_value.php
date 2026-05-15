<?php
include "connection.php";
// file_put_contents("log.txt", print_r($_POST, true), FILE_APPEND);
$value1 = $_POST['value1'];
$value2 = $_POST['value2'];
$value3 = $_POST['value3'];
$value4 = $_POST['value4'];
$value5 = $_POST['value5'];
$value6 = $_POST['value6'];
$value7 = $_POST['value7'];
$value8 = $_POST['value8'];
$value9 = $_POST['value9'];
$value10 = $_POST['value10'];

// Set the timezone and get the current timestamp
date_default_timezone_set('Asia/Kolkata');
$timestamp = date("Y-m-d H:i:s");

// Insert the new record into the database
$sql = "INSERT INTO `4630`(value1,value2,value3,value4,value5,value6,value7,value8,value9,value10,reading_time)
        VALUES ('$value1','$value2','$value3','$value4','$value5','$value6','$value7','$value8','$value9','$value10','$timestamp')";
$result = mysqli_query($conn, $sql);

if ($result) {
    echo "New record created successfully";
} else {
    echo "Values Are Not Entered";
}

  $alerts=[];
        if($value4 >= 9 && $value4 <= 14){
            $alerts[]="Abnormal Detected!
                       The Ph in the water is abnormal.
                       Kindly take measure";
        }
        
        if(!empty($alerts)){
         
         // Check last email sent time 
         $sql_check = "SELECT last_sent_time FROM 4630_email_log ORDER BY id DESC LIMIT 1";
         $result_check = mysqli_query($conn, $sql_check);
         $row = mysqli_fetch_assoc($result_check);
         
         // Get current timestamp
         $current_time = time();
         $last_sent_time = isset($row['last_sent_time']) ? strtotime($row['last_sent_time']) : 0;
         
         if(($current_time - $last_sent_time ) >= 300 ){
             
             $message = "<h2>Alert:</h2><ul>";
             foreach ($alerts as $condition) {
             $message .= "<li>$condition</li>";
             }
             $message .= "</ul>";

              include("email.php");
        
              // Update last sent time
              $sql_update_time = "insert into 4630_email_log (last_sent_time) Value ('$timestamp')";
              mysqli_query( $conn,$sql_update_time );
         }
         
        }
        

// Check if the number of rows exceeds 50 and delete the oldest record if necessary
$sql4 = "SELECT * FROM `4630`";
$result4 = mysqli_query($conn, $sql4);

if (mysqli_num_rows($result4) > 50) {
    $sql51 = "DELETE FROM `4630` ORDER BY id ASC LIMIT 1";
    $result51 = mysqli_query($conn, $sql51);
    if ($result51) {
        echo "Deleted Successfully";
    }
}
?>