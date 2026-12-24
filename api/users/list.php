<?php

// Load authentication functions
require_once __DIR__ . "/../../includes/auth.php";

// Only managers can view registered users
$loggedInUser = requireRole('manager');

// Get database connection
$pdo = getDbConnection();

// Fetch users
$sql = "SELECT user_id, full_name, username, role, status
        FROM users
        ORDER BY user_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Display users
foreach ($users as $listedUser) {

    echo "<tr>";

    echo "<td>" . htmlspecialchars($listedUser['user_id']) . "</td>";
    echo "<td>" . htmlspecialchars($listedUser['full_name']) . "</td>";
    echo "<td>" . htmlspecialchars($listedUser['username']) . "</td>";
    echo "<td>" . htmlspecialchars($listedUser['role']) . "</td>";
    echo "<td>" . htmlspecialchars($listedUser['status']) . "</td>";

    echo "<td>";

    if ($listedUser['status'] === 'active') {

        echo "
            <form action='../../api/users/deactivate.php'
                  method='POST'
                  onsubmit=\"return confirm('Are you sure you want to deactivate this user?');\">

                <input type='hidden'
                       name='csrf_token'
                       value='" . htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8') . "'>

                <input type='hidden'
                       name='user_id'
                       value='" . htmlspecialchars($listedUser['user_id'], ENT_QUOTES, 'UTF-8') . "'>

                <button type='submit' class='btn btn-danger btn-sm'>
                    Deactivate
                </button>

            </form>
        ";

    } else {

        echo "<span class='badge bg-secondary'>Inactive</span>";

    }

    echo "</td>";
    echo "</tr>";
}