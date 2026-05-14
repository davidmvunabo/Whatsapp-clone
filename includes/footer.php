    </main>

    <?php if (isLoggedIn()): ?>
    <footer class="main-footer">
        <div class="footer-content">
            <p>&copy; <?php echo date('Y'); ?> Ada Discussion Clone. Tous droits réservés.</p>
            <div class="footer-links">
                <a href="#">Conditions d'utilisation</a>
                <a href="#">Politique de confidentialité</a>
                <a href="#">Aide</a>
            </div>
        </div>
    </footer>
    <?php endif; ?>

    <script src="../assets/js/script.js"></script>
</body>
</html>