<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

$conn = new mysqli("localhost", "root", "", "tugas_akhir");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi gagal"]);
    exit;
}

$result = $conn->query("SELECT relay1, relay2 FROM relay_status ORDER BY updated_at DESC LIMIT 1");

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
        "status" => "success",
        "relay1" => intval($row["relay1"]),
        "relay2" => intval($row["relay2"])
    ]);
} else {
    echo json_encode(["status" => "success", "relay1" => 0, "relay2" => 0]);
}
$conn->close();
?>