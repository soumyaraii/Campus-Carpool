</main>
<footer class="site-footer">
  <div class="container footer-inner">
    <div><a class="brand footer-brand" href="<?= BASE_URL ?>/"><span class="brand-mark">C</span> CampusCarpool</a><p>Better commutes begin together.</p></div>
    <div class="footer-links"><a href="<?= BASE_URL ?>/find-ride.php">Find rides</a><a href="<?= BASE_URL ?>/offer-ride.php">Offer a ride</a><a href="<?= BASE_URL ?>/">Home</a></div>
  </div>
  <div class="container copyright">© <?= date('Y') ?> CampusCarpool · A student project</div>
</footer>
<script>window.APP_BASE = <?= json_encode(BASE_URL) ?>;</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>
