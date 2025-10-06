<?php
if(isset($_POST['bot_submit']))
{
    $fullname= $_POST['bot_fullname'];
    $email= $_POST['bot_email'];
    $phone= $_POST['bot_phone'];
    $course=$_POST['bot_course'];
    // $message= $_POST['message'];
    
    $msg = "Full Name  :  $fullname
    Phone No.:  $phone
    Email Id :  $email
    Course :   $course";
         
    $email_id = "arawebtechnologies@gmail.com";
    $subject = "Enquiry";
    $body = $msg;
    if(mail("$email_id", "$subject", "$body"))
    {
        echo "<script>alert('Mail has been sent');</script>";
    }
    echo '<script> window.location.href = "https://arawebtechnologies.in/";</script>';
}
?>

<style>


/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
  -webkit-animation-name: fadeIn; /* Fade in the background */
  -webkit-animation-duration: 0.4s;
  animation-name: fadeIn;
  animation-duration: 0.4s
}

/* Modal Content */
.modal-content {
  position: fixed;
  bottom: 0;
  background-color: #fefefe;
  width: 100%;
  -webkit-animation-name: slideIn;
  -webkit-animation-duration: 0.4s;
  animation-name: slideIn;
  animation-duration: 0.4s
}

/* The Close Button */
.close {
  color: white !important;
  float: right;
  font-size: 28px;
  font-weight: bold;
  background: transparent;
  margin-top: -35px;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}

.modal-header {
  padding: 2px 16px;
  background-color: #6e4e84;
  color: white;
  /*display: block;*/
}

.modal-body {padding: 2px 16px;}

.modal-footer {
  padding: 2px 16px;
  background-color: #5cb85c;
  color: white;
}

/* Add Animation */
@-webkit-keyframes slideIn {
  from {bottom: -300px; opacity: 0} 
  to {bottom: 0; opacity: 1}
}

@keyframes slideIn {
  from {bottom: -300px; opacity: 0}
  to {bottom: 0; opacity: 1}
}

@-webkit-keyframes fadeIn {
  from {opacity: 0} 
  to {opacity: 1}
}

@keyframes fadeIn {
  from {opacity: 0} 
  to {opacity: 1}
}

.btn_popup{
    width: 100%;
    height: 100%;
    background: transparent;
    color: #fff;
}
.h3_content{
    width: 95%;
    color: #fff;
    padding-top: 15px;
}
</style>
</head>
<body>

<!--<h2>Bottom Modal</h2>-->

<!-- Trigger/Open The Modal -->
<button id="myBtn" class="btn_popup">Open Modal</button>

<!-- The Modal -->
<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content">
    <div class="modal-header">
        <h3 class="h3_content">Get a Quote</span></h3>
        <button type="button" class="close text-black" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <!--<h2 class="title text-theme-colored font-27 text-center" >Registration Form</h2>-->
        
    </div>
    <div class="row" style="padding: 20px;">
        <div class="col-md-12">
            <form  action="include/popup-bottom.php" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-sm-12 pb-2">
                        <div class="form-group">
                            <input id="enter_name" type="text" name="bot_fullname" placeholder="Enter Name"
                                class="form-control" required="required" data-error="Firstname is required.">
                        </div>
                    </div>
                    <div class="col-sm-12 pb-2">
                        <div class="form-group">
                            <input id="form_email" type="text" name="bot_email" placeholder="Enter Email"
                                class="form-control" required="required" data-error="email is required.">
                        </div>
                    </div>
                    <div class="col-sm-12 pb-2">
                        <div class="form-group">
                            <input id="form_mobileno" type="text" name="bot_phone" placeholder="Enter MobileNo"
                                class="form-control" required="required" data-error="mobileno is required.">
                        </div>
                    </div>


                    <div class="col-sm-12">
                        <div class="form-group pb-4">
                            <!--<label>Service Type</label>-->
                            <select name="bot_course" class="form-control" id="right_service_type"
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
                            <input type="submit" name="bot_submit" class="theme-btn btn-style-two course-details-price-btn"
                                value="Register now">
                        </div>
                    </div>
                </div>

                </form>
        </div>
    </div>
  </div>

</div>

<script>
var modal = document.getElementById("myModal");
var btn = document.getElementById("myBtn");
var span = document.getElementsByClassName("close")[0];
btn.onclick = function() {
  modal.style.display = "block";
}
span.onclick = function() {
  modal.style.display = "none";
}
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>

</body>
</html>
