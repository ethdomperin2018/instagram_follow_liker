<?php
    
    require_once('connection.php');

    $con=$Instagram ;
    
    $sql_insert = "SELECT user_id FROM Receipt_IAB WHERE timeReg >= '2021-06-07 18:33:51' AND user_id > 0 LIMIT 2";
    $retval_insert = mysql_query($sql_insert, $con);
    
    if($retval_insert){
        while($row_check = mysql_fetch_array($retval_insert)){
            $user_id = $row_check['user_id'];
         
            echo $user_id . "<br>";
            
            $sql = "INSERT INTO User_INS_NoAPI (user_id) VALUES ($user_id)";
            $retval_insert = mysql_query($sql, $con);
        }
    }
?>
