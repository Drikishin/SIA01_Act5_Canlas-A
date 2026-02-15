<?php
$curl = curl_init();


curl_setopt($curl, CURLOPT_URL, "https://api.restful-api.dev/objects/1");


curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");


curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);


$response = curl_exec($curl);


if (curl_errno($curl)) {
    echo "Error: " . curl_error($curl);
} else {
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
   
    echo "<h2>Delete Object Response</h2>";
    echo "<p><strong>HTTP Status Code:</strong> " . $http_code . "</p>";
   
    if ($http_code == 200 || $http_code == 204) {
        echo "<p style='color: green;'><strong>✓ Confirmation:</strong> Object successfully deleted!</p>";
    } else {
        echo "<p style='color: red;'><strong>✗ Error:</strong> Deletion failed with status code " . $http_code . "</p>";
    }
   
    if (!empty($response)) {
        echo "<h3>Response Body:</h3>";
        echo "<pre>";
        echo htmlspecialchars($response);
        echo "</pre>";
    }
}


curl_close($curl);
?>
