<?php

$cookieType = $_GET["cookieType"];
$cookieIdx = $_GET["cookieIdx"];
$cookiefile_file = 'cookieprofile';
//$cookiefile_file = 'cookieprofile';
$cookiefile = file_get_contents($cookiefile_file);
$cookiefile_length = strlen($cookiefile);
$cookiefile = substr($cookiefile, 0, $cookiefile_length - 1);

$url_to_test = 'https://www.tiktok.com/@katmccluree?_d=secCgYIASAHKAESMgowaQli8sofL823erJwa8FVW%2F%2FeyvD90UAmEeUvPB9Z64kLOgn863sOLKXR8BhNuKm6GgA%3D&checksum=7d7f8383a9392e1cf215ee0394a78f4dc30d8e8789a86dabdff93a581dac50d6&language=en&sec_uid=MS4wLjABAAAAcnM4pGjFsy5_oXwE9GHg75UmS2RbTtKimCtlcnexCuzSfOuxrXhPmMaHqKQ0Jom-&sec_user_id=MS4wLjABAAAAcnM4pGjFsy5_oXwE9GHg75UmS2RbTtKimCtlcnexCuzSfOuxrXhPmMaHqKQ0Jom-&share_app_id=1233&share_author_id=6749134027759059973&share_link_id=ADD7138A-B98D-481F-AAD6-6E00981F3596&tt_from=copy&u_code=d8m958c50g376l&user_id=6749134027759059973&utm_campaign=client_share&utm_medium=ios&utm_source=copy&source=h5_m&_r=1';
//$url_to_test = 'https://www.tiktok.com/@user512288117/video/6861889565750250758?_d=secCgYIASAHKAESMgoweZ07Et4h4TSOwP7%2FiASTVXuTSU9mA2wlvytjLgKqwKhtIKGHFgKLkhM88sD0XxOHGgA%3D&language=en&preview_pb=0&sec_user_id=MS4wLjABAAAAGRvVgq4jEpmAxTFJr4rUW2LCjxn3scdJt-P1dJph3S4XE8e2g0shCGiX2XdRiAeE&share_item_id=6979405231478033669&share_link_id=7D4D5143-DA1E-4967-8BCF-F9B6D1C51056&source=h5_m&timestamp=1625020871&tt_from=copy&u_code=db0ghjakbcgg9k&user_id=6794228542693016582&utm_campaign=client_share&utm_medium=ios&utm_source=copy&_r=1&lang=en&is_copy_url=0&is_from_webapp=v1&sender_device=pc&sender_web_id=6863317663999034885';
$path = parse_url($url_to_test);
$path = $path['path'] . $path['query'];
$arrSetHeaders = array(
    'authority: www.tiktok.com',
    'method: GET',
    'path: ' . $path,
    'scheme: https',
    'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.9',
    'accept-language: en-GB,en-US;q=0.9,en;q=0.8',
    'cache-control: max-age=0',
    $cookiefile,
    'dnt: 1',
    'referer: ' . $url_to_test,
    'sec-fetch-dest: document',
    'sec-fetch-mode: navigate',
    'sec-fetch-site: none',
    'sec-fetch-user: ?1',
    'upgrade-insecure-requests: 1',
    'user-agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.114 Safari/537.36',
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

if (!IsNullOrEmptyString($like_count_pos)) {
    $must_have_data = 1;
}
if (!IsNullOrEmptyString($follower_count_pos)) {
    $must_have_data = 1;
}

if ($must_have_data) {
    echo "Final Link Works";
} else {
    echo "Final Link Failed";
}

function IsNullOrEmptyString($str)
{
    return (!isset($str) || trim($str) === '');
}
