<?php
include('includes/header.php');
include('includes/db.php');

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $agent_id = (int) $_GET['id'];

    $stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ? AND role = 'agent'");
    $stmt->bind_param('i', $agent_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $agent = $result->fetch_assoc();
    $stmt->close();
} else {
    echo "<p class='text-center mt-5 text-danger'>Invalid agent ID.</p>";
    include('includes/footer.php');
    exit;
}

if (!$agent) {
    echo "<p class='text-center mt-5 text-danger'>Agent not found.</p>";
    include('includes/footer.php');
    exit;
}
?>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-primary">Contact <?php echo htmlspecialchars($agent['name']); ?></h1>
            <p class="text-muted">Send a message to the agent about this property.</p>
        </div>

        <?php if (isset($_GET['sent'])): ?>
            <div class="alert alert-success text-center">✅ Your message has been sent to the agent.</div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-4">
                    <form method="POST" action="send_message.php">
                        <input type="hidden" name="agent_id" value="<?php echo $agent_id; ?>">

                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Your Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
