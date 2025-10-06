<?php
if(isset($_POST['book_submit']))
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
        // echo "<script>alert('Mail has been sent');</script>";
    }
}
?>


<div class="header2 sticky py-4" style="background:#f1f1f1" id="myHeader">
    <div style="background:#f1f1f1" id="myHeader">
        <div class="modal-header" style="padding:15px">
            <h4 class="line-bottom line-bottom-center w-100 text-center font-16">
                FREE DEMO CLASS
            </h4>
        </div>
        <form action="" method="post">
            <div class="row" style="padding: 20px;">
                <div class="col-md-12">

                    <div class="row">
                        <div class="col-sm-12 pb-2">
                            <div class="form-group">
                                <input type="text" placeholder="First Name" name="fullname" id="enter_name"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-sm-12 pb-2">
                            <div class="form-group">
                                <input type="email" placeholder="Enter Email" name="email" id="form_email"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-sm-12 pb-2">
                            <div class="form-group">
                                <input type="mobile" placeholder="Enter Mobile Number" name="phone" id="form_mobile"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-sm-12 pb-2">
                            <div class="form-group">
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
                                    <option value="Digital Marketing">Digital Marketing</option>
                                    <option value="Data Science">Data Science</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 pb-2">
                            <textarea id="form_message" class="form-control input-message placeholder"
                                placeholder="Comment*" rows="3" name="message"></textarea>
                        </div>
                        <div class="col-sm-12 ">
                            <button name="book_submit" type="submit"
                                class="theme-btn btn-style-two course-details-price-btn">Book
                                Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

</div>