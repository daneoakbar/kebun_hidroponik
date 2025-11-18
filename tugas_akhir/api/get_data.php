<?php
// === Header untuk CORS dan JSON ===
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-Requested-With");

// === Parameter Database ===
$host = "localhost";
$username = "root";
$password = "";
$database = "hidroponik_db"; // Ganti jika kamu pakai nama lain

// === Koneksi Database ===
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Koneksi database gagal: " . $conn->connect_error]);
    exit;
}

// === Query data ===
$sql = "
    SELECT 
        id,
        tds,
        ph,
        COALESCE(relay1, 0) AS relay1,
        COALESCE(relay2, 0) AS relay2,
        COALESCE(fuzzy_output, 'Normal') AS fuzzy_output,
        created_at
    FROM sensor_data
    ORDER BY created_at DESC
    LIMIT 50
";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Query gagal: " . $conn->error]);
    $conn->close();
    exit;
}

// === Konversi ke array ===
$data = [];
while ($row = $result->fetch_assoc()) {
    // Pastikan tipe data numerik benar
    $row["tds"] = floatval($row["tds"]);
    $row["ph"] = floatval($row["ph"]);
    $row["relay1"] = strval($row["relay1"]); // Kirim sebagai string (seperti di JSON-mu)
    $row["relay2"] = strval($row["relay2"]);
    $data[] = $row;
}

// === Response sukses ===
echo json_encode([
    "status" => "success",
    "data" => $data
]);

$conn->close();
?>