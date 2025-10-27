<?php
    
    $cookieType = $_GET["cookieType"];
    $cookieIdx = $_GET["cookieIdx"];
    $isProfile = $_GET["isProfile"];
    
    $cookiefile_file = 'cookiefile_finallink';
    if($isProfile == 1){
        $url_to_test = 'https://www.tiktok.com/@racheljcookz?_d=secCgYIASAHKAESMgowvKj6T%2Bf%2Bu%2Fo%2BvrtxKHCDdTRPwGPIIdCnatIYKV09aNnAsbRU7XMC%2BxYmj%2Bj6xJDKGgA%3D&checksum=815660a65ee77474c28698ce043365413e232d2f8f42b28045133dacbc956a70&language=en&sec_uid=MS4wLjABAAAA2dF7YfYoXoyCe9BSwCcUGsq-GwCd2tjOictSKveuQ-16Hj1iSDNa9i_rcK7Kwmv1&sec_user_id=MS4wLjABAAAA2dF7YfYoXoyCe9BSwCcUGsq-GwCd2tjOictSKveuQ-16Hj1iSDNa9i_rcK7Kwmv1&share_app_id=1233&share_author_id=6918923843289629702&share_link_id=B864366C-83C7-483A-BF4A-C094335ADF24&tt_from=copy&u_code=dggdifemed42l9&user_id=6918923843289629702&utm_campaign=client_share&utm_medium=ios&utm_source=copy&source=h5_m&_r=1';
    }else{
        $url_to_test = 'https://www.tiktok.com/@user512288117/video/6861889565750250758?_d=secCgYIASAHKAESMgoweZ07Et4h4TSOwP7%2FiASTVXuTSU9mA2wlvytjLgKqwKhtIKGHFgKLkhM88sD0XxOHGgA%3D&language=en&preview_pb=0&sec_user_id=MS4wLjABAAAAGRvVgq4jEpmAxTFJr4rUW2LCjxn3scdJt-P1dJph3S4XE8e2g0shCGiX2XdRiAeE&share_item_id=6979405231478033669&share_link_id=7D4D5143-DA1E-4967-8BCF-F9B6D1C51056&source=h5_m&timestamp=1625020871&tt_from=copy&u_code=db0ghjakbcgg9k&user_id=6794228542693016582&utm_campaign=client_share&utm_medium=ios&utm_source=copy&_r=1&lang=en&is_copy_url=0&is_from_webapp=v1&sender_device=pc&sender_web_id=6863317663999034885';
    }
   
    
    
    
   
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
                               'cookie: _ga=GA1.2.1995896834.1593957515; store-idc=alisg; store-country-code=jp; s_v_web_id=verify_khy3nxbz_xbJ4IfAK_XcIG_44kf_9KyM_psvwW4gSDkZI; tt_webid_v2=6902305555735627269; tt_webid=6902305555735627269; cookie-consent={%22ga%22:true,%22af%22:true,%22fbp%22:true,%22lip%22:true,%22version%22:%22v2%22}; d_ticket=8e770377ca3696baf4e0946e0e94a5ac66003; xgplayer_device_id=15427980039; xgplayer_user_id=858693257380; _tea_utm_cache_2740={%22utm_source%22:%22copy%22,%22utm_medium%22:%22ios%22,%22utm_campaign%22:%22client_share%22}; _abck=AF8EA46717DF117351F441EE7FE616C6~-1~YAAQt6kmF5wR0KN6AQAANCaqrAbU6RfPZZ34UfyeHRJKnyEzXbaIRmqWHwu8QW9ETJYj0CicY/+d41EyMHWTL5jlUinp6uBomgSOyYMkXwOI0KFMXJaSz/eLyCHXfYMPQocBwoE3090wh0Hl1Wp0LlzXJXX0KLTWDJ9SDmf6oqq5B46GvZSJ5Y96qxkOIo0essxokXSUiEVnOQxhkis8KiIOKaPYhn9/EhhISPYS/F75P3Z+mwgsdYcPm15Rzn7y2Kv7nq2eE9+2+KxjtoPgSswCwY2+ti33bmkZK25auCRYYXX3fM0n7Ac1MuFnAi00K2nJ8xpfRESEtVbMssN44HYU6NKaFdBo/KibqunLmyuNp8hRzsl4L92l6lXzTchKkR6LU3pkS2pOxv5340eBx4mVQJHBwgPyRA==~-1~-1~-1; passport_csrf_token_default=331537b963e5bc34fe57d72ef5adb9bd; passport_csrf_token=331537b963e5bc34fe57d72ef5adb9bd; MONITOR_WEB_ID=verify_khy3nxbz_xbJ4IfAK_XcIG_44kf_9KyM_psvwW4gSDkZI; passport_auth_status=d4efe7c6b0bc762adbd98dd66c3df6f3,aac38a2ac0a837b1276588eccc63b90d; passport_auth_status_ss=d4efe7c6b0bc762adbd98dd66c3df6f3,aac38a2ac0a837b1276588eccc63b90d; sid_guard=142e6f226069705fcf2d7369c9e531c3|1629634481|5184000|Thu,+21-Oct-2021+12:14:41+GMT; uid_tt=d3564482f14921202b71cdc78f3278762c92a7b1dfec1e76c903b859c47f3af7; uid_tt_ss=d3564482f14921202b71cdc78f3278762c92a7b1dfec1e76c903b859c47f3af7; sid_tt=142e6f226069705fcf2d7369c9e531c3; sessionid=142e6f226069705fcf2d7369c9e531c3; sessionid_ss=142e6f226069705fcf2d7369c9e531c3; sid_ucp_v1=1.0.0-KGMzMGUwMjZmYzQ0NjkzOGI4MmNiNjI4OTEyZjk2NzZiMTkyMGVhZWIKIAiGiIPYi7Lo8F4Qsf-IiQYYswsgDDDfz4b3BTgCQPEHEAEaA3NnMSIgMTQyZTZmMjI2MDY5NzA1ZmNmMmQ3MzY5YzllNTMxYzM; ssid_ucp_v1=1.0.0-KGMzMGUwMjZmYzQ0NjkzOGI4MmNiNjI4OTEyZjk2NzZiMTkyMGVhZWIKIAiGiIPYi7Lo8F4Qsf-IiQYYswsgDDDfz4b3BTgCQPEHEAEaA3NnMSIgMTQyZTZmMjI2MDY5NzA1ZmNmMmQ3MzY5YzllNTMxYzM; _tea_utm_cache_1988={%22utm_source%22:%22copy%22,%22utm_medium%22:%22ios%22,%22utm_campaign%22:%22client_share%22}; tt_csrf_token=0riwz55ers6c7cemkfOzBQCu; R6kq3TV7=AEOYnr17AQAAU5roVKjEtuyD5szeTsMuRQ0rC33gfrlRgZWM2QEw9F6Mh467|1|0|9a71366d01c98f89ff50a0dc544b0f093aafc29e; cmpl_token=AgQQAPPdF-RMpY7fTzczMh0_xahzZpNM_4cMYP1flg; __tea_cookie_tokens_1988=%7B%22web_id%22%3A%22%22%2C%22timestamp%22%3A1630977152941%7D; ttwid=1|e_KIJKzt1djwxrzLGWH8-aLgo3ezhu7L6B2QzavaI6o|1630976773|204375230a63087deb0fc1441dcb57bbdb234069101c2f30d7f20d0fb2b4ae37; odin_tt=316c56089f418508aadf18a77e5b8e9b5efab740ae8ee07c495b929b93ce189efa43799b28110765a3e1e41398aa2454a52e7d059933ebaa149133e9b9764af0d89103b71ca34e7f777959a1fa0603d3; msToken=_HJ5WxTodQ9sbb2xYKtyY59mlqGIMQuZrB4Sw4FrRsar_4TzBSEJJcgnet8Q-I-iyW92br9sv0OZYcU-F0fKpn1ImcntNli6qqO45kVHkn48IartIxKgOOLbNwWOax9i84lz-ic=; passport_fe_beating_status=false',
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
        
        //echo $result;
        
        
        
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
