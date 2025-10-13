<?php
include('includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $agent_id = (int) $_POST['agent_id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Store message in DB (make sure messages table exists)
    $stmt = $conn->prepare("INSERT INTO messages (agent_id, name, email, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $agent_id, $name, $email, $message);
    $stmt->execute();
    $stmt->close();

    header("Location: contact_agent.php?id=$agent_id&sent=1");
    exit;
}
