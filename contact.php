<?php
if(isset($_POST['contact_submit']))
{
    $fullname= $_POST['fullname'];
    $email= $_POST['email'];
    $phone= $_POST['phone'];
    $course=$_POST['course'];
    $message= $_POST['message'];
    
    $msg = "Fullname  :  $fullname
    Email Id :  $email
    Course :   $course
    Phone No.:  $phone
    Message  :  $message";
         
    $email_id = "arawebtechnologies@gmail.com";
    $subject = "Enquiry";
    $body = $msg;
    if(mail("$email_id", "$subject", "$body"))
    {
        $email_id = "arawebtechnologies@gmail.com";
        mail("$email_id", "$subject", "$body");
        echo "<script>alert('Mail has been sent');</script>";
    }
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
        <section class="page-title" style="background-image: url(images/banner/14.webp);">
            <div class="auto-container">
                <div class="title-outer">
                    <h1 class="title">Contact Us</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li>Contact</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- end main-content -->

        <!--Contact Details Start-->
        <section class="contact-details">
            <div class="container ">
                <div class="row">
                    <div class="col-xl-7 col-lg-6">
                        <div class="sec-title">
                            <span class="sub-title">Send us email</span>
                            <h2>Feel free to write</h2>
                        </div>
                        <!-- Contact Form -->
                        <form action="" method="post" id="contact_form" name="contact_form" class="">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <input name="fullname" class="form-control" type="text" placeholder="Enter Name"
                                            required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <input name="email" class="form-control required email" type="email"
                                            placeholder="Enter Email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <input name="phone" class="form-control" type="text" placeholder="Enter Phone"
                                            required>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <select name="course" class="form-control" required>
                                        <option value="">Select Course</option>
                                        <option>Mern</option>
                                        <option>Mean</option>
                                        <option>Php</option>
                                        <option>C</option>
                                        <option>C++</option>
                                        <option>Java</option>
                                        <option>Seo</option>
                                        <option>Smo</option>
                                        <option>Data Analytics</option>
                                        <option>Machine Learning</option>
                                        <option>Digital Marketing</option>
                                        <option>Data Science</option>

                                    </select>
                                </div>

                            </div>
                            <div class="mb-3">
                                <textarea name="message" class="form-control required" rows="7"
                                    placeholder="Enter Message"></textarea>
                            </div>
                            <div class="mb-3">
                                <button name="contact_submit" type="submit" class="theme-btn btn-style-one"><span
                                        class="btn-title">Send
                                        message</span></button>
                            </div>
                        </form>
                        <!-- Contact Form Validation-->
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <div class="contact-details__right">
                            <div class="sec-title">
                                <span class="sub-title">Need any help?</span>
                                <h2>Get in touch with us</h2>
                                <div class="text">Get in touch with us to see how our company can help you grow your
                                    business online.</div>
                            </div>
                            <ul class="list-unstyled contact-details__info">
                                <li>
                                    <div class="icon bg-theme-color2">
                                        <span class="lnr-icon-phone-plus"></span>
                                    </div>
                                    <div class="text">
                                        <h6>Have any question?</h6>
                                        <a href="tel:8178076344">+91 8178076344</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="lnr-icon-envelope1"></span>
                                    </div>
                                    <div class="text">
                                        <h6>Write email</h6>
                                        <a href="mailto:info@arawebtechnologies.com">info@arawebtechnologies.in</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="lnr-icon-location"></span>
                                    </div>
                                    <div class="text">
                                        <h6>Visit anytime</h6>
                                        <span>Scf-1 second floor ashoka enclave part 2 sector 37, faridabad, Haryana</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Contact Details End-->

        <!-- Divider: Google Map -->
        <section>
            <div class="container-fluid p-0">
                <div class="row">
                    <!-- Google Map HTML Codes -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.0231125024525!2d77.31013897456666!3d28.478850591044708!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cdd9be1f67929%3A0x9d25bc865733f8b7!2sAra%20Web%20Technologies%20%7C%20Web%20Development%20Company%20in%20Faridabad%20%7C%20Digital%20Marketing%20Agency%20in%20Faridabad!5e0!3m2!1sen!2sin!4v1758688006599!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>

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