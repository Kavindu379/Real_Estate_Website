</main> <footer class="site-footer">
    <div class="footer-container">
        <div class="footer-col">
            <h4>About OnlineProperty.lk</h4>
            <p>Your number one source for finding properties in Sri Lanka. We're dedicated to giving you the very best of the real estate market.</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="listings.php">All Listings</a></li>
                <li><a href="search.php">Search</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>
        <div class="footer-col"><h4>Find your next place</h4><p>Explore properties across Sri Lanka, or share a listing of your own.</p><a href="listings.php">Browse properties →</a></div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> OnlineProperty.lk. All Rights Reserved.</p>
    </div>
</footer>

<script>
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('nav ul li a');

    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href').split('/').pop();
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });
</script>

</body>
</html>
