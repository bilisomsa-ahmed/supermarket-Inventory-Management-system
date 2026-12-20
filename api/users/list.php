<?php

require_once __DIR__ . "/../../config/database.php";


$sql = "SELECT user_id, fullname, username, role, status
        FROM users ORDER BY user_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    
    // Start table row
    echo "<tr>";

    echo "<td>" . htmlspecialchars($user['user_id']) . "</td>";
    echo "<td>" . htmlspecialchars($user['fullname']) . "</td>";
    echo "<td>" . htmlspecialchars($user['username']) . "</td>";
    echo "<td>" . htmlspecialchars($user['role']) . "</td>";
    echo "<td>" . htmlspecialchars($user['status']) . "</td>";

    // Action column
    echo "<td>";

    if ($user['status'] === 'active') {

        echo "
            <form action='../../api/users/deactivate.php'
                method='POST'
                onsubmit=\"return confirm('Are you sure you want to deactivate this user?');\">
            <input type='hidden'
        name='csrf_token'
        value='" . htmlspecialchars($_SESSION['csrf_token']) . "'>
                <input type='hidden'
                name='user_id'
                value='" . htmlspecialchars($user['user_id']) . "'>

                <button type='submit' class='btn btn-danger btn-sm'>
                    Deactivate
                </button>

            </form>
        ";
    } else {

        echo "<span class='badge bg-secondary'>Inactive</span>";
    }
    echo "</td>";
    // Close table row
    echo "</tr>";
}
