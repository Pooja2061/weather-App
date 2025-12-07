g <?php
$serverName = "sql113.infinityfree.com";
$userName = "if0_38271241";
$password = "8827PSINlUadg7;
$dbName = "if0_38271241_pooja";

// Create connection
$conn = mysqli_connect($serverName, $userName, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database
$createDatabase = "CREATE DATABASE IF NOT EXISTS $dbName";
if (!mysqli_query($conn, $createDatabase)) {
    die("Database creation failed: " . mysqli_error($conn));
}

// Select the database
mysqli_select_db($conn, $dbName);

// Create table
$createTable = "CREATE TABLE IF NOT EXISTS weather (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cityName VARCHAR(100),
    temp VARCHAR(10),
    humidity VARCHAR(10),
    wind VARCHAR(10),
    pressure VARCHAR(10),
    lastUpdated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
if (!mysqli_query($conn, $createTable)) {
    die("Table creation failed: " . mysqli_error($conn));
}

// Handle API data fetch
if (isset($_GET['q'])) {
    $cityName = mysqli_real_escape_string($conn, $_GET['q']);
} else {
    $cityName = "Kathmandu";
}

$selectData = "SELECT * FROM weather WHERE cityName = '$cityName' LIMIT 1";
$result = mysqli_query($conn, $selectData);

if (mysqli_num_rows($result) == 0) {
    $apiKey = "81dac0f12ea17c08cc6f280917dbfad4";
    $apiUrl = "https://api.openweathermap.org/data/2.5/weather?q=$cityName&units=metric&appid=$apiKey";

    $apiResponse = file_get_contents($apiUrl);
    $data = json_decode($apiResponse, true);

    if ($data['cod'] == 200) {
        $humidity = $data['main']['humidity'];
        $wind = $data['wind']['speed'];
        $pressure = $data['main']['pressure'];

        $insertData = "INSERT INTO weather (cityName, humidity, wind, pressure)
            VALUES ('$cityName', '$humidity', '$wind', '$pressure')";

        if (!mysqli_query($conn, $insertData)) {
            die("Data insertion failed: " . mysqli_error($conn));
        }
    } else {
        die("City not found in API.");
    }
}

$selectData = "SELECT * FROM weather WHERE cityName = '$cityName' LIMIT 1";
$result = mysqli_query($conn, $selectData);

$response = mysqli_fetch_assoc($result);

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);

mysqli_close($conn);
?>

