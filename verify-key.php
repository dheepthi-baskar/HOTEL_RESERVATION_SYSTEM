<?php
// NFC Door Lock Verification Endpoint
// Called by the NFC-enabled door lock system to validate an emergency key
// Returns JSON response: { "access": true/false, "message": "..." }

include 'config.php';
header('Content-Type: application/json');

$key_code  = isset($_POST['key_code'])   ? trim($_POST['key_code'])   : '';
$room_no   = isset($_POST['room_no'])    ? trim($_POST['room_no'])     : '';

if (!$key_code || !$room_no) {
    echo json_encode(['access' => false, 'message' => 'Missing key or room number.']);
    exit;
}

// Look up the key — must be unused and not expired
$stmt = $conn->prepare("
    SELECT ek.id, ek.booking_ref, ek.expires_at, ek.is_used, b.room_no
    FROM emergency_keys ek
    JOIN bookings b ON b.confirmation_code = ek.booking_ref
    WHERE ek.key_code = ? AND ek.is_used = 0 AND ek.expires_at > NOW()
    LIMIT 1
");
$stmt->bind_param("s", $key_code);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$result) {
    echo json_encode(['access' => false, 'message' => 'Invalid, expired, or already used key.']);
    exit;
}

// Check if the key matches the requested room
if ($result['room_no'] !== $room_no) {
    echo json_encode(['access' => false, 'message' => 'Key not valid for this room.']);
    exit;
}

// Mark key as used (one-time use)
$stmt = $conn->prepare("UPDATE emergency_keys SET is_used = 1, used_at = NOW() WHERE id = ?");
$stmt->bind_param("i", $result['id']);
$stmt->execute();
$stmt->close();

$conn->close();

echo json_encode(['access' => true, 'message' => 'Access granted. Key has been consumed.']);
?>
