<?php
header('Access-Control-Allow-Origin: *');
$curl = curl_init();
$arrSetHeaders = array(
    'authority: vm.tiktok.com',
    'host: vm.tiktok.com',
    'method: GET',
    'scheme: https',
    'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.9',
    'accept-language: en-GB,en-US;q=0.9,en;q=0.8',
    'cache-control: max-age=0',
    'dnt: 1',
    'sec-fetch-dest: document',
    'sec-fetch-mode: navigate',
    'sec-fetch-site: same-origin',
    'sec-fetch-user: ?1',
    'upgrade-insecure-requests: 1',
    'user-agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/90.0.4430.212 Safari/537.36',
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $arrSetHeaders);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($curl, CURLOPT_COOKIEFILE, "cookiefile");
curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
curl_setopt($curl, CURLOPT_URL, 'https://vm.tiktok.com/ZMdfD75TR/');
    //curl_setopt($curl, CURLOPT_URL, 'https://vm.tiktok.com/ZMdUc8Uge/');
    //curl_setopt($curl, CURLOPT_URL, 'https://vm.tiktok.com/ZMdyps1AE/');
curl_exec($curl);
$newurl = curl_getinfo($curl, CURLINFO_EFFECTIVE_URL);
echo $newurl;
curl_close($curl);
    
echo "<br>";
    
    $cookiefile_finallink_file = 'cookiefile_finallink';
    $cookiefile_finallink = file_get_contents($cookiefile_finallink_file);
    
    $cookiefile_finallink_length = strlen($cookiefile_finallink);
    $cookiefile_finallink = substr($cookiefile_finallink, 0, $cookiefile_finallink_length - 1);
    
    echo $cookie_forFinalLink;
    
    echo "<br>";
    
    $arrSetHeaders = array(
        'authority: www.tiktok.com',
        'host: www.tiktok.com',
        'method: GET',
        'scheme: https',
        'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.9',
        'accept-language: en-GB,en-US;q=0.9,en;q=0.8',
        'cache-control: max-age=0',
        'dnt: 1',
                           $cookiefile_finallink,
                           'sec-fetch-dest: document',
                           'sec-fetch-mode: navigate',
                           'sec-fetch-site: same-origin',
                           'sec-fetch-user: ?1',
                           'upgrade-insecure-requests: 1',
                           'user-agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/90.0.4430.212 Safari/537.36',
                           
                           
    );
    
    
    echo "<pre>";
    var_dump($arrSetHeaders);
    echo "</pre>";

    echo "<br>";
    echo "<br>";
    
    echo "C1:";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $arrSetHeaders);
    curl_setopt($ch, CURLOPT_URL, $newurl);
    $result = curl_exec($ch);
    curl_close($ch);
    
    $must_have_data = 0;
    $like_count_pos = strpos($result, '"stats":{"diggCount":');
    $follower_count_pos = strpos($result, '"followerCount":');
    echo "C2:";
    if(!IsNullOrEmptyString($like_count_pos)){
        $must_have_data = 1;
    }
    if(!IsNullOrEmptyString($follower_count_pos)){
        $must_have_data = 1;
    }
    echo "C3:";
    echo "<br>";
    if($must_have_data){
        echo "cookie works, everything good";
    }else{
        echo "Something is going wrong";
    }
    
    function IsNullOrEmptyString($str){
        return (!isset($str) || trim($str) === '');
    }
    
?>
