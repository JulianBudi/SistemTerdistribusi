<?php
header("Content-Type: application/json");

// Load JSON file contents
$jsonString = file_get_contents('https://github.com/JulianBudi/SistemTerdistribusi/blob/main/Server/dataBuku.json'); // Adjust path if needed
$dataBuku = json_decode($jsonString, true);

$request = json_decode(file_get_contents("php://input"), true);
$buku = null;

if ($request && isset($request["method"]) && $request["method"] === "listBuku") {
    $buku = $dataBuku;
}

echo json_encode(["buku" => $buku]);
?>

