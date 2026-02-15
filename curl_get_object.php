<?php
$curl = curl_init();


curl_setopt($curl, CURLOPT_URL, "https://api.restful-api.dev/objects/1");


curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);


$response = curl_exec($curl);


if (curl_errno($curl)) {
    echo "Error: " . curl_error($curl);
} else {
    $data = json_decode($response, true);
   
    echo "<pre>";
    print_r($data);
    echo "</pre>";
   
    if ($data && isset($data['id'])) {
        echo "<h3>Single Object Details:</h3>";
        echo "ID: " . htmlspecialchars($data['id']) . "<br>";
        echo "Name: " . htmlspecialchars($data['name'] ?? 'N/A') . "<br>";
        if (isset($data['data'])) {
            echo "Data: <pre>" . htmlspecialchars(json_encode($data['data'], JSON_PRETTY_PRINT)) . "</pre>";
        }
        echo "Created At: " . htmlspecialchars($data['createdAt'] ?? 'N/A') . "<br>";
    }
}


curl_close($curl);
?>
