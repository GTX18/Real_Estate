    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4 class="mb-3"><i class="fas fa-home me-2"></i> RealEstate Pro</h4>
                    <p class="text-light opacity-75">Your trusted partner in finding the perfect property. We connect you with your dream home.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="home.php" class="text-light text-decoration-none opacity-75"><i class="fas fa-chevron-right me-2"></i> Home</a></li>
                        <li class="mb-2"><a href="search.php" class="text-light text-decoration-none opacity-75"><i class="fas fa-chevron-right me-2"></i> Search Properties</a></li>
                        <?php if (isLoggedIn() && isUser()): ?>
                            <li class="mb-2"><a href="user-dashboard.php" class="text-light text-decoration-none opacity-75"><i class="fas fa-chevron-right me-2"></i> My Dashboard</a></li>
                            <li class="mb-2"><a href="user-profile.php" class="text-light text-decoration-none opacity-75"><i class="fas fa-chevron-right me-2"></i> My Profile</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="mb-3">Contact Info</h5>
                    <ul class="list-unstyled text-light opacity-75">
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> (555) 123-4567</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@realestate.com</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 123 Real Estate St, City</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 bg-white opacity-25">
            <div class="text-center">
                <p class="mb-0 opacity-75">&copy; 2025 RealEstate Pro. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
