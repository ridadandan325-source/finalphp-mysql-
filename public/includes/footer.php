    <footer class="bg-dark text-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><?php echo SITE_NAME; ?></h5>
                    <p>مصدرك الموثوق للأحذية عالية الجودة. نقدم مجموعة واسعة من الأحذية والجزم والصنادل وأكثر.</p>
                </div>
                <div class="col-md-4">
                    <h5>روابط سريعة</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo getBaseUrl(); ?>/" class="text-light">الرئيسية</a></li>
                        <li><a href="<?php echo getBaseUrl(); ?>/about.php" class="text-light">من نحن</a></li>
                        <li><a href="<?php echo getBaseUrl(); ?>/contact.php" class="text-light">اتصل بنا</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>الفئات</h5>
                    <ul class="list-unstyled">
                        <?php foreach (array_slice($categories, 0, 5) as $cat): ?>
                            <li><a href="<?php echo getBaseUrl(); ?>/category.php?slug=<?php echo $cat['slug']; ?>" class="text-light"><?php echo htmlspecialchars($cat['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo getBaseUrl(); ?>/assets/js/app.js"></script>
</body>
</html>

