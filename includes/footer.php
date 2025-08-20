<hr>
<footer>
    <p>&copy; <?php echo date("Y"); ?> UPPER ROOM | All Rights Reserved</p>
</footer>
<script>
// Scroll-to-top button implementation
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.createElement('button');
    btn.textContent = '↑ Top';
    btn.id = 'scrollTopBtn';
    document.body.appendChild(btn);
    
    btn.addEventListener('click', () => window.scrollTo({top: 0, behavior: 'smooth'}));
    window.addEventListener('scroll', () => {
        btn.style.display = window.scrollY > 200 ? 'block' : 'none';
    });
});
</script>
</body>
</html>
