<?php
$curl = curl_init();


curl_setopt($curl, CURLOPT_URL, "https://api.restful-api.dev/objects/999");


curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);


$response = curl_exec($curl);


if (curl_errno($curl)) {
    echo "Error: " . curl_error($curl);
} else {
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
   
    echo "<h2>Get Invalid Object Response</h2>";
    echo "<p><strong>HTTP Status Code:</strong> " . $http_code . "</p>";
   
    if ($http_code == 404) {
        echo "<p style='color: orange;'><strong>⚠ Not Found:</strong> The requested object does not exist.</p>";
    } elseif ($http_code >= 400) {
        echo "<p style='color: red;'><strong>✗ Client Error:</strong> Status code " . $http_code . "</p>";
    } else {
        echo "<p style='color: green;'><strong>✓ Success:</strong> Object retrieved successfully.</p>";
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
}


curl_close($curl);
?>
