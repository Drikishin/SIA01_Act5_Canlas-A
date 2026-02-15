<?php
$curl = curl_init();


curl_setopt($curl, CURLOPT_URL, "https://api.restful-api.dev/objects/1");


curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");


curl_setopt($curl, CURLOPT_HTTPHEADER, array(
    "Content-Type: application/json"
));


$data = array(
    "name" => "Updated Object Name",
    "data" => array(
        "color" => "new color",
        "description" => "Updated description"
    )
);


$json_data = json_encode($data);


curl_setopt($curl, CURLOPT_POSTFIELDS, $json_data);


curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);


$response = curl_exec($curl);


if (curl_errno($curl)) {
    echo "Error: " . curl_error($curl);
} else {
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
   
    echo "<h2>PUT Object Response</h2>";
    echo "<p><strong>HTTP Status Code:</strong> " . $http_code . "</p>";
   
    if ($http_code == 200 || $http_code == 201) {
        echo "<p style='color: green;'><strong>✓ Success:</strong> Object successfully updated!</p>";
    } else {
        echo "<p style='color: red;'><strong>✗ Error:</strong> Update failed with status code " . $http_code . "</p>";
    }
   
    if (!empty($response)) {
        echo "<h3>Response Body:</h3>";
        echo "<pre>";
        $data = json_decode($response, true);
        if ($data) {
            echo htmlspecialchars(json_encode($data, JSON_PRETTY_PRINT));
        } else {
            echo htmlspecialchars($response);
        }
        echo "</pre>";
    }
   
    echo "<h3>Request Data Sent:</h3>";
    echo "<pre>";
    echo htmlspecialchars(json_encode(json_decode($json_data), JSON_PRETTY_PRINT));
    echo "</pre>";
}


curl_close($curl);
?>
