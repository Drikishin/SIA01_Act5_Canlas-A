<?php
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, "https://api.restful-api.dev/objects");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);


$response = curl_exec($curl);


if (curl_errno($curl)) {
    echo "Error: " . curl_error($curl);
} else {
    $data = json_decode($response, true);
   
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}
curl_close($curl);
?>
