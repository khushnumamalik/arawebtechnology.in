<?php
if(isset($_POST['right_submit']))
{
    $fullname= $_POST['fullname'];
    $email= $_POST['email'];
    $phone= $_POST['phone'];
    $course=$_POST['course'];
    $message= $_POST['message'];
    
    $msg = "Fullame  :  $fullname
    Email Id :  $email
    Course :   $course
    Phone No.:  $phone
    Message  :  $message";
         
    $email_id = "arawebtechnologie@gmail.com";
    $subject = "Enquiry";
    $body = $msg;
    if(mail("$email_id", "$subject", "$body"))
    {
        $email_id = "gaursapna897@gmail.com";
        mail("$email_id", "$subject", "$body");
        // echo "<script>alert('Mail has been sent');</script>";
    }
}
?>

<style>
.sticky-btn .tip {
    width: 0;
    display: none;
    position: absolute;
    z-index: 1;
    top: 0;
    right: -90px;
    transition: 0.5s ease;
    transform: rotate(90deg);
    transform-origin: 100% 0 0;
}

.sticky-btn:hover .tip {
    width: 350px;
    display: block;
    height: auto;
}

.modal-header {
    justify-content: center;
}
</style>

<div class="sticky-btn">
    <span>Contact Us</span>
    <div class="tip">
        <div style="width: 350px; margin: auto; background: #f1f1f1">
            <div class="modal-header">
                <!--<button type="button" class="close text-black" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>-->
                <!--<h2 class="title text-theme-colored font-27 text-center" >Registration Form</h2>-->
                <h3 class="line-bottom line-bottom-center text-center font-20 geta-form">Get a <span
                        class="text-theme-color-2 font-weight-400">Quote</span></h3>
            </div>
            <div class="row" style="padding: 20px;">
                <div class="col-md-12">
                    <form  action="" method="post">
                        <div class="row">
                            <div class="col-sm-12 pb-2">
                                <div class="form-group">
                                    <input id="enter_name" type="text" name="fullname" placeholder="Enter Name"
                                        class="form-control" required="required" data-error="Firstname is required.">
                                </div>
                            </div>
                            <div class="col-sm-12 pb-2">
                                <div class="form-group">
                                    <input id="form_email" type="text" name="email" placeholder="Enter Email"
                                        class="form-control" required="required" data-error="email is required.">
                                </div>
                            </div>
                            <div class="col-sm-12 pb-2">
                                <div class="form-group">
                                    <input id="form_mobileno" type="text" name="phone" placeholder="Enter MobileNo"
                                        class="form-control" required="required" data-error="mobileno is required.">
                                </div>
                            </div>


                            <div class="col-sm-12">
                                <div class="form-group pb-4">
                                    <!--<label>Service Type</label>-->
                                    <select name="course" class="form-control" id="right_service_type"
                                        onchange="right_get_service($(this).val())">
                                         <option value="">Select Course</option>
                                        <option value="Mern">Mern</option>
                                        <option value="Mean">Mean</option>
                                        <option value="Php">Php</option>
                                        <option value="C">C</option>
                                        <option value="Java">Java</option>
                                        <option value="Seo">Seo</option>
                                        <option value="Smo">Smo</option>
                                        <option value="Data Analytics">Data Analytics</option>
                                        <option value="Machine Learning">Machine Learning</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group text-center">
                                    <input name="right_submit" type="submit"
                                        class="theme-btn btn-style-two course-details-price-btn" value=" Register now">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>