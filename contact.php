<?php
include('includes/header.php');
?>

<!-- PAGE HEADER -->
<section class="hero d-flex align-items-center text-center" style="background: linear-gradient(135deg, #1e3a5f, #c9a96e); color: #fff; min-height: 30vh;">
    <div class="container py-5">
        <h2 class="fw-bold text-white">Contact Us</h2>
        <p class="lead text-light">We’d love to hear from you! Reach out with any questions or inquiries about our properties.</p>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- CONTACT FORM -->
            <div class="col-md-6">
                <div class="contact-form p-4 shadow-sm rounded">
                    <h4 class="fw-bold mb-4 text-primary">Get in Touch</h4>
                    <form action="contact-process.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="Your Name">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required placeholder="Your Email">
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label fw-semibold">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required placeholder="Subject">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label fw-semibold">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Your Message"></textarea>
                        </div>
                        <button type="submit" class="btn btn-gold w-100">Send Message</button>
                    </form>
                </div>
            </div>

            <!-- CONTACT INFO / MAP -->
            <div class="col-md-6">
                <div class="contact-info p-4 shadow-sm rounded">
                    <h4 class="fw-bold mb-4 text-primary">Contact Information</h4>
                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> 123 Real Estate Ave, Sydney, NSW, Australia</p>
                    <p><i class="fas fa-phone me-2 text-primary"></i> +61 2 1234 5678</p>
                    <p><i class="fas fa-envelope me-2 text-primary"></i> info@luffyestates.com</p>
                    <p><i class="fas fa-clock me-2 text-primary"></i> Mon – Fri: 9:00 AM – 5:00 PM</p>
                    
                    <div class="map mt-4">
                        <!-- Placeholder for Map -->
                        <iframe src="https://maps.google.com/maps?q=Sydney%20NSW&t=&z=13&ie=UTF8&iwloc=&output=embed" 
                                width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
