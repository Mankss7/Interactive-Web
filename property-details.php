<?php 
include('includes/header.php');
include('includes/db.php');

// Validate and get property ID from URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $property_id = intval($_GET['id']);
} else {
    echo "<p class='text-center mt-5'>Invalid property ID.</p>";
    include('includes/footer.php');
    exit;
}

// Fetch property details
$stmt = $conn->prepare("
    SELECT p.*, u.name AS agent_name, u.email AS agent_email, u.id AS agent_id 
    FROM properties p
    LEFT JOIN users u ON p.agent_id = u.id
    WHERE p.id = ?
");
$stmt->bind_param('i', $property_id);
$stmt->execute();
$result = $stmt->get_result();
$property = $result->fetch_assoc();
$stmt->close();

if (!$property) {
    echo "<p class='text-center mt-5'>Property not found.</p>";
    include('includes/footer.php');
    exit;
}

// Determine price display
$displayPrice = ($property['status'] === 'rent') 
    ? '$' . number_format($property['price']) . '/week' 
    : '$' . number_format($property['price']);

// Safe image handling
$imagePath = !empty($property['image']) ? $property['image'] : 'images/no-image.png';
$titleSafe = htmlspecialchars($property['title'] ?? 'Property');
$locationSafe = htmlspecialchars($property['location'] ?? '');
$descriptionSafe = htmlspecialchars($property['description'] ?? '');
$agentNameSafe = htmlspecialchars($property['agent_name'] ?? 'Unknown Agent');
$agentId = intval($property['agent_id']);
?>

<!-- PROPERTY DETAILS -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left: Image -->
            <div class="col-md-6">
                <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                     alt="<?php echo $titleSafe; ?>" 
                     class="img-fluid rounded shadow-sm w-100">
            </div>

            <!-- Right: Details -->
            <div class="col-md-6">
                <h1 class="fw-bold mb-3"><?php echo $titleSafe; ?></h1>
                <p class="text-muted mb-2"><i class="fas fa-map-marker-alt"></i> <?php echo $locationSafe; ?></p>
                <p class="h4 fw-bold text-primary mb-3"><?php echo $displayPrice; ?></p>
                <p class="mb-4"><?php echo nl2br($descriptionSafe); ?></p>

                <!-- Agent Contact -->
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="fw-bold mb-1"><i class="fas fa-user-tie"></i> Agent: <?php echo $agentNameSafe; ?></h5>
                        <?php if (!empty($property['agent_email'])): ?>
                            <p class="text-muted mb-2"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($property['agent_email']); ?></p>
                        <?php endif; ?>
                        <a href="contact.php?agent_id=<?php echo $agentId; ?>" class="btn btn-primary w-100">
                            Contact Agent
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
