<?php
header('Content-Type: application/json');
include "db.php";

$text    = isset($_POST['text']) ? trim($_POST['text']) : '';
$lang    = isset($_POST['lang']) ? trim($_POST['lang']) : '';
$matched = (isset($_POST['matched']) && $_POST['matched'] !== '') ? trim($_POST['matched']) : null;

if ($text === '') {
    echo json_encode(["status" => "error", "message" => "لا يوجد نص لحفظه"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO voice_logs (original_text, language, matched_command) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $text, $lang, $matched);

if ($stmt->execute()) {
    echo json_encode([
        "status"  => "success",
        "id"      => $stmt->insert_id,
        "text"    => $text,
        "matched" => $matched
    ]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
