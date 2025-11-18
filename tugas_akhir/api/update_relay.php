<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

$conn = new mysqli("localhost", "root", "", "tugas_akhir");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi gagal"]);
    exit;
}

$relay1 = isset($_POST["relay1"]) ? (intval($_POST["relay1"]) ? 1 : 0) : 0;
$relay2 = isset($_POST["relay2"]) ? (intval($_POST["relay2"]) ? 1 : 0) : 0;

$sql = "CREATE TABLE IF NOT EXISTS relay_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    relay1 TINYINT(1),
    relay2 TINYINT(1),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$conn->query($sql);

$stmt = $conn->prepare("INSERT INTO relay_status (relay1, relay2) VALUES (?, ?)");
$stmt->bind_param("ii", $relay1, $relay2);
$stmt->execute();

echo json_encode(["status" => "success", "relay1" => $relay1, "relay2" => $relay2]);
$stmt->close();
$conn->close();
?>