<?php
    
    $cookieType = $_GET["cookieType"];
    $cookieIdx = $_GET["cookieIdx"];
    
    $url_to_test = 'https://www.tiktok.com/@user512288117/video/6861889565750250758?_d=secCgYIASAHKAESMgoweZ07Et4h4TSOwP7%2FiASTVXuTSU9mA2wlvytjLgKqwKhtIKGHFgKLkhM88sD0XxOHGgA%3D&language=en&preview_pb=0&sec_user_id=MS4wLjABAAAAGRvVgq4jEpmAxTFJr4rUW2LCjxn3scdJt-P1dJph3S4XE8e2g0shCGiX2XdRiAeE&share_item_id=6979405231478033669&share_link_id=7D4D5143-DA1E-4967-8BCF-F9B6D1C51056&source=h5_m&timestamp=1625020871&tt_from=copy&u_code=db0ghjakbcgg9k&user_id=6794228542693016582&utm_campaign=client_share&utm_medium=ios&utm_source=copy&_r=1&lang=en&is_copy_url=0&is_from_webapp=v1&sender_device=pc&sender_web_id=6863317663999034885';
    $cookiefile_file = 'cookiefile_finallink';
   
    
    
    

        $cookiefile = file_get_contents($cookiefile_file);
        
        $cookiefile_length = strlen($cookiefile);
        $cookiefile = substr($cookiefile, 0, $cookiefile_length - 1);
        

        
        $arrSetHeaders = array(
            'authority: www.tiktok.com',
            'host: www.tiktok.com',
            'method: GET',
            'scheme: https',
            'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.9',
            'accept-language: en-GB,en-US;q=0.9,en;q=0.8',
            'cache-control: max-age=0',
            'dnt: 1',
                               $cookiefile,
                               'sec-fetch-dest: document',
                               'sec-fetch-mode: navigate',
                               'sec-fetch-site: same-origin',
                               'sec-fetch-user: ?1',
                               'upgrade-insecure-requests: 1',
                               'user-agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/90.0.4430.212 Safari/537.36',
                               
                               
        );
        
        echo "<pre>";
        print_r($arrSetHeaders);
        echo "</pre>";
       // return;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $arrSetHeaders);
        curl_setopt($ch, CURLOPT_URL, $url_to_test);
        $result = curl_exec($ch);
        curl_close($ch);
        
        
        
        $must_have_data = 0;
        $like_count_pos = strpos($result, '"stats":{"diggCount":');
        $follower_count_pos = strpos($result, '"followerCount":');
        
        if(!IsNullOrEmptyString($like_count_pos)){
            $must_have_data = 1;
        }
        if(!IsNullOrEmptyString($follower_count_pos)){
            $must_have_data = 1;
        }
        
        if($must_have_data){
            echo "cookiefile_finallink WORKS";
        }else{
            echo "cookiefile_finallink FAILED";
        }
        
    
    
    
    function IsNullOrEmptyString($str){
        return (!isset($str) || trim($str) === '');
    }
    
    
?>
