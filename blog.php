<?php include ("admin/include/db_config.php"); ?>
<!DOCTYPE html>
<html lang="en">


<?php include('include/head.php');?>

<body>

    <div class="page-wrapper">



        <!-- Main Header-->
        <?php include('include/header.php');?>

        <!--End Main Header -->

        <!-- Start main-content -->
        <section class="page-title" style="background-image: url(images/banner/15.webp);">
            <div class="auto-container">
                <div class="title-outer">
                    <h1 class="title">Blog</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li>Blog</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- end main-content -->

        <!-- News Section -->
        <section class="news-section">

            <div class="auto-container">
                <div class="sec-title text-center">
                    <span class="sub-title">directly from blog</span>
                    <h2>Our latest news &<br> upcoming blog posts</h2>
                </div>

                <div class="row">
                    <!-- News Block -->
                    <?php

                           $result = mysqli_query($conn, "select * from blog order by id desc");
                        while($info = mysqli_fetch_assoc($result))
                        { 
                            $old_date=$info['created_date'];
                            $temp_date=date_create($old_date);
                            $date=date_format($temp_date, "d M Y");
                   ?>
                    <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image">
                                    <a href="blog-details.php?blog_url=<?= $info['url']; ?>">
                                        <img src="images/blog/thumbnail/<?= $info['thumbnail_image']; ?>" alt="">
                                    </a>
                                </figure>
                                <span class="date"><b>20</b> SEP</span>
                            </div>
                            <div class="content-box">
                                <div class="content">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> by Admin</li>
                                        <li><i class="fa fa-comments"></i> 2 Comments</li>
                                    </ul>
                                    <h6 class="title mt-2">
                                        <a href="blog-details.php?blog_url=<?= $info['url']; ?>">
                                            <?= substr(strip_tags($info['description']),0,150); ?>
                                        </a>
                                    </h6>
                                    <a href="blog-details.php?blog_url=<?= $info['url']; ?>" class="read-more">Read More
                                        <i class='fas fa-long-arrow-alt-right'></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    } ?>
                </div>
            </div>
        </section>
        <!--End News Section -->

        <!-- Main Footer -->
        <?php include('include/footer.php');?>

        <!--End Main Footer -->

    </div><!-- End Page Wrapper -->


    <!-- Scroll To Top -->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>


    <script src="js/jquery.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.fancybox.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="js/wow.js"></script>
    <script src="js/appear.js"></script>
    <script src="js/select2.min.js"></script>
    <script src="js/swiper.min.js"></script>
    <script src="js/owl.js"></script>
    <script src="js/script.js"></script>

    <!-- form submit -->
    <script src="js/jquery.validate.min.js"></script>
    <script src="js/jquery.form.min.js"></script>
    <script>
    (function($) {
        $("#contact_form").validate({
            submitHandler: function(form) {
                var form_btn = $(form).find('button[type="submit"]');
                var form_result_div = '#form-result';
                $(form_result_div).remove();
                form_btn.before(
                    '<div id="form-result" class="alert alert-success" role="alert" style="display: none;"></div>'
                );
                var form_btn_old_msg = form_btn.html();
                form_btn.html(form_btn.prop('disabled', true).data("loading-text"));
                $(form).ajaxSubmit({
                    dataType: 'json',
                    success: function(data) {
                        if (data.status == 'true') {
                            $(form).find('.form-control').val('');
                        }
                        form_btn.prop('disabled', false).html(form_btn_old_msg);
                        $(form_result_div).html(data.message).fadeIn('slow');
                        setTimeout(function() {
                            $(form_result_div).fadeOut('slow')
                        }, 6000);
                    }
                });
            }
        });
    })(jQuery);
    </script>
</body>


</html>