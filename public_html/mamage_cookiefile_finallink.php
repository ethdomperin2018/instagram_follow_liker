<?php

    $cookie_seems_expire = 1;
    $recent_cookie_idx = 0;
    $total_cookie = 2;
    
    $next_cookie_idx += 1;
    if($next_cookie_idx > $total_cookie){
        $next_cookie_idx = 0;
    }
    
    if($cookie_seems_expire){
        
        $cookie_file_name = "cookiefile_finallink_0" . $next_cookie_idx;
        $cookie_file_content = file_get_contents($cookie_file_name);
        
        echo $cookie_file_content;
        echo "<br>";echo "<br>";
      
        //echo file_put_contents("tempCheckText", '$cookie_file_content');
        
        file_put_contents("tempCheckText", $cookie_file_content) or print_r(error_get_last());;
    }
    
?>
