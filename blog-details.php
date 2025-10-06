<?php 
include ("admin/include/db_config.php");
$blog_url = $_GET['b_url'];

$result = mysqli_query($conn, "select * from blog where url='$blog_url'");
while($info = mysqli_fetch_assoc($result))
{
    $blog_name = $info['blog_name'];
    $title = $info['blog_title'];
    $short_name = $info['short_name'];
    $description = $info['description'];
    $banner_image = $info['banner_image'];
    $alt = $info['alt'];
    $meta_keyword = $info['meta_keyword'];
    $meta_description = $info['meta_description'];
}


?>

<!DOCTYPE html>
<html lang="en">

<?php include('include/head.php');?>


<body>

    <div class="page-wrapper">


        <!-- Main Header-->
        <?php include('include/header.php');?>

        <!--End Main Header -->

        <!-- Start main-content -->
        <section class="page-title" style="background-image: url(images/background/page-title.jpg);">
            <div class="auto-container">
                <div class="title-outer">
                    <h1 class="title"><?= $blog_name; ?></h1>
                    <ul class="page-breadcrumb">
                        <li><a href="/">Home</a></li>
                        <li><?= $short_name; ?></li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- end main-content -->

        <!--Blog Details Start-->
        <section class="blog-details">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-7">
                        <div class="blog-details__left">
                            <div class="blog-details__img">
                                <img src="images/blog/banner/<?= $banner_image; ?>" alt="<?= $alt; ?>">
                                <div class="blog-details__date">
                                    <span class="day">28</span>
                                    <span class="month">Aug</span>
                                </div>
                            </div>
                            <div class="blog-details__content">
                                <div class="blog-details__text-2"><?= $description; ?></div>
                            </div>
                            <div class="blog-details__bottom">
                                <p class="blog-details__tags"> <span>Tags</span> <a href="#">Education</a> <a
                                        href="#">College</a>
                                </p>
                                <div class="blog-details__social-list"> <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-facebook"></i></a> <a href="#"><i
                                            class="fab fa-pinterest-p"></i></a> <a href="#"><i
                                            class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                            <div class="nav-links">
                                <div class="prev">
                                    <a href="#" rel="prev">True factors of the modern healthy
                                        lifestyle</a>
                                </div>
                                <div class="next">
                                    <a href="#" rel="next">How to lead a healthy &amp; well-balanced
                                        life</a>
                                </div>
                            </div>
                            <div class="comment-one">
                                <h3 class="comment-one__title">2 Comments</h3>
                                <div class="comment-one__single">
                                    <div class="comment-one__image"> <img src="images/resource/testi-thumb-1.jpg"
                                            alt=""> </div>
                                    <div class="comment-one__content">
                                        <h3>Kevin Martin</h3>
                                        <p>Mauris non dignissim purus, ac commodo diam. Donec sit amet lacinia nulla.
                                            Aliquam quis purus in justo pulvinar tempor. Aliquam tellus nulla,
                                            sollicitudin at euismod.
                                        </p>
                                        <a href="#"
                                            class="theme-btn btn-style-one bg-theme-color4 comment-one__btn"><span
                                                class="btn-title">Reply</span></a>
                                    </div>
                                </div>
                                <div class="comment-one__single">
                                    <div class="comment-one__image"> <img src="images/resource/testi-thumb-2.jpg"
                                            alt=""> </div>
                                    <div class="comment-one__content">
                                        <h3>Sarah Albert</h3>
                                        <p>Mauris non dignissim purus, ac commodo diam. Donec sit amet lacinia nulla.
                                            Aliquam quis purus in justo pulvinar tempor. Aliquam tellus nulla,
                                            sollicitudin at euismod.
                                        </p>
                                        <a href="#"  onclick="return false;"
                                            class="theme-btn btn-style-one bg-theme-color4 comment-one__btn"><span
                                                class="btn-title">Reply</span></a>
                                    </div>
                                </div>
                                <div class="comment-form">
                                    <h3 class="comment-form__title">Leave a Comment</h3>
                                    <form id="contact_form" name="contact_form" class="" action="" method="post">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <input name="form_name" class="form-control" type="text"
                                                        placeholder="Enter Name">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <input name="form_email" class="form-control required email"
                                                        type="email" placeholder="Enter Email">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <textarea name="form_message" class="form-control required" rows="5"
                                                placeholder="Enter Message"></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <input name="form_botcheck" class="form-control" type="hidden" value="" />
                                            <button type="submit" class="theme-btn btn-style-one"
                                                data-loading-text="Please wait..."><span class="btn-title">Submit
                                                    Comment</span></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="sidebar">
                            <div class="sidebar__single sidebar__post">
                                <h3 class="sidebar__title">Latest Posts</h3>
                                <ul class="sidebar__post-list list-unstyled">
                                    <li>
                                        <div class="sidebar__post-image"> <img
                                                src="images/resource/<?= $banner_image; ?>" alt="">
                                        </div>
                                        <div class="sidebar__post-content">
                                            <h3> <span class="sidebar__post-content-meta"><i
                                                        class="fas fa-user-circle"></i>Admin</span> <a
                                                    href="#" onclick="return false;">Top crypto exchange influencers</a>
                                            </h3>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="sidebar__post-image"> <img src="images/resource/news-2.jpg" alt="">
                                        </div>
                                        <div class="sidebar__post-content">
                                            <h3> <span class="sidebar__post-content-meta"><i
                                                        class="fas fa-user-circle"></i>Admin</span> <a
                                                    href="#" onclick="return false;">Necessity may give us best virtual
                                                    court</a> </h3>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="sidebar__post-image"> <img src="images/resource/news-3.jpg" alt="">
                                        </div>
                                        <div class="sidebar__post-content">
                                            <h3> <span class="sidebar__post-content-meta"><i
                                                        class="fas fa-user-circle"></i>Admin</span> <a
                                                    href="#" onclick="return false;">You should know about business plan</a>
                                            </h3>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="sidebar__single sidebar__category">
                                <h3 class="sidebar__title">Categories</h3>
                                <ul class="sidebar__category-list list-unstyled">
                                    <li><a href="#">Digital Marketing<span class="icon-right-arrow"></span></a>
                                    </li>
                                    <li class="active"><a href="#">Programming Languages<span
                                                class="icon-right-arrow"></span></a></li>
                                    <li><a href="#">Data Science<span class="icon-right-arrow"></span></a>
                                    </li>

                                    <li><a href="#">Web Development<span class="icon-right-arrow"></span></a> </li>
                                </ul>
                            </div>
                            <div class="sidebar__single sidebar__tags">
                                <h3 class="sidebar__title">Tags</h3>
                                <div class="sidebar__tags-list"> <a href="#">Education</a> <a href="#">Book</a> <a
                                        href="#">Collage</a> <a href="#">Digital</a> <a href="#">Software</a> <a
                                        href="#">Language</a> </div>
                            </div>
                            <div class="sidebar__single sidebar__comments">
                                <h3 class="sidebar__title">Recent Comments</h3>
                                <ul class="sidebar__comments-list list-unstyled">
                                    <li>
                                        <div class="sidebar__comments-icon"> <i class="fas fa-comments"></i> </div>
                                        <div class="sidebar__comments-text-box">
                                            <p>A wordpress commenter on <br>
                                                launch new mobile app
                                            </p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="sidebar__comments-icon"> <i class="fas fa-comments"></i> </div>
                                        <div class="sidebar__comments-text-box">
                                            <p> <span>John Doe</span> on template:</p>
                                            <h5>comments</h5>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="sidebar__comments-icon"> <i class="fas fa-comments"></i> </div>
                                        <div class="sidebar__comments-text-box">
                                            <p>A wordpress commenter on <br>
                                                launch new mobile app
                                            </p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="sidebar__comments-icon"> <i class="fas fa-comments"></i> </div>
                                        <div class="sidebar__comments-text-box">
                                            <p> <span>John Doe</span> on template:</p>
                                            <h5>comments</h5>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Blog Details End-->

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
    <script src="js/jquery.countdown.js"></script>
    <script src="js/mixitup.js"></script>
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