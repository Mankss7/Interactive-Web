<?php
include 'includes/header.php';
include 'includes/db.php';
?>

<!-- HERO / BANNER -->
<section class="hero d-flex align-items-center text-center" style="background: linear-gradient(135deg, #1e3a5f, #c9a96e); color: #fff; min-height: 30vh;">
    <div class="overlay"></div>
   
    <div class="container position-relative text-white">
        <h1 class="display-3 fw-bold">Find Your Dream Property</h1>
        <p class="lead mb-4">Explore houses, apartments, and land tailored to your lifestyle.</p>

        <!-- SEARCH BAR -->
        <form class="d-flex justify-content-center gap-2 flex-wrap mt-4" action="search.php" method="GET">
            <input type="text" name="location" class="form-control" placeholder="Enter Location" required style="max-width:250px;">
            <select name="type" class="form-select" required style="max-width:180px;">
                <option value="">Select Type</option>
                <option value="house">House</option>
                <option value="apartment">Apartment</option>
                <option value="land">Land</option>
            </select>
            <select name="status" class="form-select" required style="max-width:180px;">
                <option value="">Select Status</option>
                <option value="sale">For Sale</option>
                <option value="rent">For Rent</option>
            </select>
            <button type="submit" class="btn btn-search">Search</button>
        </form>
    </div>
</section>

<!-- FEATURED PROPERTIES (Dynamic from Agents) -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Featured Listings</h2>
        <div class="row g-4">
            <?php
            // ✅ Pull properties added by agents (agent_id IS NOT NULL)
            $result = $conn->query("SELECT * FROM properties WHERE agent_id IS NOT NULL ORDER BY id DESC LIMIT 8");

            if ($result && $result->num_rows > 0) {
                while ($property = $result->fetch_assoc()) {
                    $title = htmlspecialchars($property['title'] ?? '');
                    $location = htmlspecialchars($property['location'] ?? '');
                    $status = htmlspecialchars($property['status'] ?? '');
                    $price = $property['price'] ?? 0;
                    $image = $property['image'] ?? '';
                    $id = $property['id'];

                    $displayPrice = $status === 'rent'
                        ? '$' . number_format($price) . '/week'
                        : '$' . number_format($price);

                    echo '
                    <div class="col-md-3 col-sm-6">
                        <div class="card shadow-sm border-0 h-100">
                    ';

                    if (!empty($image)) {
                        echo '<img src="' . $image . '" class="card-img-top" alt="' . $title . '" style="height:200px; object-fit:cover;">';
                    } else {
                        echo '<div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                                <span class="text-muted">No Image</span>
                              </div>';
                    }

                    echo '
                            <div class="card-body">
                                <h5 class="card-title">' . $title . '</h5>
                                <p class="text-muted">' . $location . '</p>
                                <p class="fw-bold text-gold">' . $displayPrice . '</p>
                                <a href="property-details.php?id=' . $id . '" class="btn btn-outline-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>';
                }
            } else {
                echo '<div class="col-12 text-center text-muted">
                        <p>No agent properties available yet.</p>
                      </div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- ABOUT US -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="images/logo.png" alt="About Us" class="img-fluid rounded shadow-sm">
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold text-primary">Why Choose Us?</h2>
                <p>We are committed to helping you find your ideal home or investment property. All listings are verified and updated regularly.</p>
                <ul>
                    <li>Trusted by thousands of clients</li>
                    <li>Wide range of property listings</li>
                    <li>Professional real estate agents</li>
                    <li>Easy and secure transactions</li>
                </ul>
                <a href="about.php" class="btn btn-gold mt-3">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section class="cta py-5 text-center">
    <div class="container">
        <h2 class="fw-bold">Ready to Make Your Move?</h2>
        <p class="lead">Sign up now to access the latest listings and property alerts.</p>
        <a href="register.php" class="btn btn-primary btn-lg">Get Started</a>
    </div>
</section>

<!-- LATEST NEWS -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Latest Property News</h2>
        <div class="row g-4">
            <?php
            $news = [
                ['title'=>'Real Estate Market Trends 2025','excerpt'=>'Stay informed about the latest property market trends and forecasts for 2025.','image'=>'images/graph.png','link'=>'news-details.php?id=1'],
                ['title'=>'Top 10 Suburbs to Invest In','excerpt'=>'Explore our expert list of the best suburbs to buy property this year.','image'=>'images/suburb.jpg','link'=>'news-details.php?id=2'],
                ['title'=>'Home Renovation Tips','excerpt'=>'Increase your property value with these proven renovation tips.','image'=>'images/renovation.jpg','link'=>'news-details.php?id=3']
            ];

            foreach ($news as $article) {
                echo '
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100">
                        <img src="'.$article['image'].'" class="card-img-top" alt="'.$article['title'].'">
                        <div class="card-body">
                            <h5 class="card-title">'.$article['title'].'</h5>
                            <p>'.$article['excerpt'].'</p>
                            <a href="'.$article['link'].'" class="btn btn-outline-primary w-100">Read More</a>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
    </div>
</section>

<?php
include 'includes/footer.php';
?>
