<?php
    require_once('../api/connection.php');
    require_once __DIR__ . '/envloader.php';
    
    $user_id = $_GET["userid"];
    $img_url = $_GET["img_url"];
    $likes = $_GET["likes"];
    
    class Api
       {
            public $api_url; // API URL
            public $api_key; // Your API key
    
            public function __construct() {
                $this->api_key = EnvLoader::get('API_KEY');
                $this->api_url = EnvLoader::get('API_URL');
            }

           public function order($data) { // add order
               $post = array_merge(array('key' => $this->api_key, 'action' => 'add'), $data);
               return json_decode($this->connect($post));
           }

           public function status($order_id) { // get order status
               return json_decode($this->connect(array(
                   'key' => $this->api_key,
                   'action' => 'status',
                   'order' => $order_id
               )));
           }

           public function multiStatus($order_ids) { // get order status
               return json_decode($this->connect(array(
                   'key' => $this->api_key,
                   'action' => 'status',
                   'orders' => implode(",", (array)$order_ids)
               )));
           }

           public function services() { // get services
               return json_decode($this->connect(array(
                   'key' => $this->api_key,
                   'action' => 'services',
               )));
           }

           public function balance() { // get balance
               return json_decode($this->connect(array(
                   'key' => $this->api_key,
                   'action' => 'balance',
               )));
           }


           private function connect($post) {
               $_post = Array();
               if (is_array($post)) {
                   foreach ($post as $name => $value) {
                       $_post[] = $name.'='.urlencode($value);
                   }
               }

               $ch = curl_init($this->api_url);
               curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
               curl_setopt($ch, CURLOPT_POST, 1);
               curl_setopt($ch, CURLOPT_HEADER, 0);
               curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
               curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
               curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
               if (is_array($post)) {
                   curl_setopt($ch, CURLOPT_POSTFIELDS, join('&', $_post));
               }
               curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)');
               $result = curl_exec($ch);
               if (curl_errno($ch) != 0 && empty($result)) {
                   $result = false;
               }
               curl_close($ch);
               return $result;
           }
       }
 
    

        
        $iap = $_GET["id"];
        //error_reporting(E_ALL);
        $con=$Instagram ;
        // mysql_select_db($database_Instagram , $Instagram );
        
        $check = "SELECT * FROM Receipt_IAB WHERE payload = '$iap'";
        $response = mysql_query($check, $con);
        $chuj = mysql_fetch_row($response);
        if ($chuj) {
            echo 'already added';
        } else {
            echo 'adding';
 
            $api = new Api();
            
            if($likes == 100){
                $likes = 120;
            }else if($likes == 200){
                $likes = 225;
            }else if($likes == 500){
                $likes = 525;
            }else if($likes == 1000){
                $likes = 1050;
            }else if($likes == 2000){
                $likes = 2050;
            }
            
            $profile_link = "https://www.instagram.com/" . $img_url;
            $order = $api->order(array('service' => 8, 'link' => $profile_link, 'quantity' => $likes));
            $order_id = $order->order;
            
            if(empty($order_id)){
                
                $sql_Query_3 = "INSERT INTO Receipt_Missing (platform, service, link, quantity, old_api) VALUES ('INS_Follower', 8,'$profile_link',$likes, 1)";
                $retval_3 = mysql_query($sql_Query_3, $con);
                
            }else{
                
                $pid = $likes." followers_" . $order_id;
                $sql_Query_3 = "INSERT INTO Receipt_IAB (user_id, img_url, product_id, payload, paid, order_id) VALUES ('". $user_id . "','"  .$img_url."','".$pid."', '".$iap."', 1, ".$order_id.")";
                $retval_3 = mysql_query($sql_Query_3, $con);
                
                if($retval_3){
                    /*$ch = curl_init();
                    //$url = "http://$_SERVER[SERVER_NAME]/api/check_missing_orders_ALL.php?version=0";
                    $url = "https://liker.j2sighte.com/api/check_missing_orders_ALL.php?version=0";
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    $contents = curl_exec($ch);
                    curl_close($ch);*/
                    
                    $ch2 = curl_init();
                    //$url2 = "http://$_SERVER[SERVER_NAME]/api/init_likes.php?order_id=$order_id&img_url=$img_url";
                    $url2 = "https://liker.j2sighte.com/api/init_likes.php?order_id=$order_id&img_url=$img_url";
                    curl_setopt($ch2, CURLOPT_URL, $url2);
                    curl_setopt($ch2, CURLOPT_RETURNTRANSFER, 1);
                    $contents = curl_exec($ch2);
                    
                    curl_close($ch2);
                }
                
            }
            
            
            
            
            

            
            
        }

        
			
       

        
        
   
?>
