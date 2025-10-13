<?php 
include('includes/header.php'); 
include('includes/db.php');
?>

<!-- PAGE HEADER -->
<section class="hero d-flex align-items-center text-center" style="background: linear-gradient(135deg, #1e3a5f, #c9a96e); color: #fff; min-height: 30vh;">
    <div class="container">
        <h1 class="fw-bold">Property Listings</h1>
        <p class="lead">Browse our wide range of available properties for sale and rent.</p>
    </div>
</section>

<!-- PROPERTY LISTINGS -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php
            // ✅ Fetch properties from the database
            $result = $conn->query("SELECT * FROM properties ORDER BY id DESC");

            if ($result && $result->num_rows > 0) {
                while ($property = $result->fetch_assoc()) {
                    $title = htmlspecialchars($property['title'] ?? '');
                    $location = htmlspecialchars($property['location'] ?? '');
                    $status = htmlspecialchars($property['status'] ?? '');
                    $price = $property['price'] ?? 0;
                    $image = $property['image'] ?? '';
                    $id = $property['id'];

                    // Format price
                    $displayPrice = $status === 'rent'
                        ? '$' . number_format($price) . '/week'
                        : '$' . number_format($price);

                    echo '
                    <div class="col-md-4 col-sm-6">
                        <div class="property-card shadow-sm h-100">
                            <div class="property-image-container" style="height: 200px; overflow: hidden; position: relative;">
                    ';

                    if (!empty($image)) {
                        echo '<img src="' . $image . '" alt="' . $title . '" style="width: 100%; height: 100%; object-fit: cover;">';
                    } else {
                        echo '<div class="bg-light d-flex align-items-center justify-content-center h-100">
                                <span class="text-muted">No Image</span>
                              </div>';
                    }

                    echo '
                                <span class="property-badge" style="position: absolute; top: 10px; left: 10px; background: #c9a96e; color: white; padding: 5px 10px; border-radius: 4px; font-size: 0.9rem;">
                                    ' . ucfirst($status) . '
                                </span>
                            </div>
                            <div class="p-3">
                                <h5 class="fw-bold">' . $title . '</h5>
                                <p class="text-muted mb-1">' . $location . '</p>
                                <p class="property-price fw-bold mb-3">' . $displayPrice . '</p>
                                <a href="property-details.php?id=' . $id . '" class="btn btn-view-details w-100" style="background:#1e3a5f; color:white;">View Details</a>
                            </div>
                        </div>
                    </div>
                    ';
                }
            } else {
                echo '<div class="col-12 text-center text-muted py-5">
                        <h5>No properties found.</h5>
                      </div>';
            }
            ?>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
