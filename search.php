<?php
include('includes/db.php'); 
include('includes/header.php'); 

// Get search parameters safely
$location = isset($_GET['location']) ? $conn->real_escape_string($_GET['location']) : '';
$type = isset($_GET['type']) ? $conn->real_escape_string($_GET['type']) : '';
$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';

// Build SQL query
$sql = "SELECT * FROM properties WHERE 1=1";

if(!empty($location)) {
    $sql .= " AND location LIKE '%$location%'";
}
if(!empty($type)) {
    $sql .= " AND type = '$type'";
}
if(!empty($status)) {
    $sql .= " AND status = '$status'";
}

$result = $conn->query($sql);
?>

<!-- PAGE HEADER -->
<section class="py-5 text-center search-header">
    <div class="container py-5">
        <h2 class="fw-bold text-white">Search Results</h2>
        <p class="lead text-light">
            <?php
                $displayLocation = $location ? htmlspecialchars($location) : 'Any Location';
                $displayType = $type ? ucfirst(htmlspecialchars($type)) : 'Any Type';
                $displayStatus = $status ? ucfirst(htmlspecialchars($status)) : 'Any Status';
                echo "Showing results for: <span class='highlight'>$displayLocation</span>, <span class='highlight'>$displayType</span>, <span class='highlight'>$displayStatus</span>";
            ?>
        </p>
        <a href="properties.php" class="btn btn-outline-light mt-3">Clear Search & View All</a>
    </div>
</section>

<!-- SEARCH RESULTS -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <?php
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo '
                    <div class="col-md-4 col-sm-6">
                        <div class="property-card shadow-sm h-100">
                            <div class="property-image-container">
                                <img src="'.$row['image_path'].'" alt="'.$row['title'].'">
                                <span class="property-badge">'.ucfirst($row['status']).'</span>
                            </div>
                            <div class="p-3">
                                <h5 class="fw-bold">'.$row['title'].'</h5>
                                <p class="text-muted">'.$row['location'].'</p>
                                <p class="property-price">$'.number_format($row['price']).'</p>
                                <a href="property-details.php?id='.$row['id'].'" class="btn btn-view-details w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                    ';
                }
            } else {
                echo '<div class="col-12"><div class="alert alert-warning text-center">No properties found matching your search criteria.</div></div>';
            }
            ?>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
