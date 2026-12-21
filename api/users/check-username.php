<?php

require_once __DIR__ . "/../../config/database.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = trim($_POST['username'] ?? '');

  // Check empty username
  if (empty($username)) {

    echo json_encode([
      "available" => false,
      "message" => "Username is required"
    ]);

    exit;
  }

  // Check username length
  if (strlen($username) < 4) {

    echo json_encode([
      "available" => false,
      "message" => "Username must contain at least 4 characters"
    ]);

    exit;
  }

  // Check database
  $sql = "SELECT user_id FROM users WHERE username = :username";

  $stmt = $pdo->prepare($sql);

  $stmt->execute([
    ':username' => $username
  ]);

  if ($stmt->fetch()) {

    echo json_encode([
      "available" => false,
      "message" => "Username already exists!"
    ]);

  } else {

    echo json_encode([
      "available" => true,
      "message" => "Username is available!"
    ]);

  }

} else {

  echo json_encode([
    "available" => false,
    "message" => "Invalid request"
  ]);

}

?>