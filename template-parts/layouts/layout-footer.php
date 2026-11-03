<footer class="footer">
            <div class="row">
    <div class="bg-primary text-white py-lg-10 py-5">
        <div class="container">
            <div class="row gy-2">
                <div class="col-xl-4 col-lg-6">
                    <strong class="mb-lg-3 mb-2">Menu</strong>
                    <nav>
                        <?php creators_footermenu(); ?>
                    </nav>
                </div>
                <div class="col-xl-2 col-lg-6">
                    <strong class="mb-lg-3 mb-2">Menu</strong>
                    <nav>
                        <?php creators_footermenu2(); ?>
                    </nav>
                </div>
                  <div class="col-xl-2 col-lg-6">
                    <strong class="mb-lg-3 mb-2">Contact</strong>
                    <nav>
                        <?php echo get_field('algemeen_telefoonnummer', 'options'); ?>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-end bg-black py-1">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex justify-content-start gap-1 align-items-center">
                <div class="social-media">
                    <?php spurt_social();?>
                </div>
                <nav>
                    <?php creators_privacymenu(); ?>
                </nav>
            </div>
            <?php spurt_branding();?>
        </div>
    </div>
</footer>
