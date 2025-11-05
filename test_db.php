<?php
require_once 'Database.php';

$db = new Database();
$conn = $db->getConnection();

if ($conn) {
    echo "✅ Connected successfully to Railway MySQL!";
} else {
    echo "❌ Connection failed.";
}
