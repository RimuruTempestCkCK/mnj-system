  </main><!-- end page-content -->
</div><!-- end main-wrapper -->

<style>
  /* Chart responsive grid */
  @media (max-width: 1024px) {
    div[style*="grid-template-columns: 1fr 1fr"] {
      grid-template-columns: 1fr !important;
    }
  }

  /* Card body padding */
  .card-body {
    position: relative;
  }

  /* Chart containers */
  canvas {
    max-width: 100%;
  }
</style>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<?php if (isset($extraJs)) echo $extraJs; ?>
</body>
</html>
