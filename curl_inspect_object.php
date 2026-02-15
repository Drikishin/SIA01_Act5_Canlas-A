<?php
$curl = curl_init();


curl_setopt($curl, CURLOPT_URL, "https://api.restful-api.dev/objects");


curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);


curl_setopt($curl, CURLOPT_HEADER, true);


$response = curl_exec($curl);


if (curl_errno($curl)) {
    echo "Error: " . curl_error($curl);
} else {
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
   
    echo "<pre>";
    echo "HTTP Status Code: " . $http_code . "\n\n";
    echo htmlspecialchars($response);
    echo "</pre>";
}


curl_close($curl);
?>
