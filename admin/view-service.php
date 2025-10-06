<?php
error_reporting(0); 
session_start();
if(empty($_SESSION['username'])){
	header('Location:index.php');
}
include("include/db_config.php");
/*include("Classes/users.class.php");
include("Classes/event.class.php");
$userdata = new users();
$eventdata = new event();*/

/* -----delete  record------*/
if(isset($_GET['del'])){
	$id=$_GET['del'];
	//$eventdata->deleteEvent($id);
  $sqld = "DELETE FROM service WHERE id = '$id'";
  $resultd = mysqli_query($conn, $sqld);
	if($eventdata){
    $msg = "<p style='color:green';>Record has been deleted successfully</p>";
}else {
	$msg =  "There is some problem in delete record";
   }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin- View Event</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

    <!-- Google Font -->

</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

        <?php include('include/header.php');?>
        <?php include('include/side-bar.php');?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <P>
                    <?PHP 
        if(!empty($msg))
        {
		    echo $msg;
		} 
		if(isset($_GET['id']) && $_GET['id']=='Added')
		{
			 echo '<p style="color:green;">New event has been added successfully</p>';
		}
		if(isset($_GET['id']) AND $_GET['id']=='Update')
		{
			echo '<p style="color:green;">Record has been updated successfully</p>';
		}	
		?>
                </P>
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-xs-12">

                        <!-- /.box -->

                        <div class="box">
                            <div class="box-header with-border">
                                <h3 class="box-title">Service List</h3>
                                <div class="box-tools pull-right">
                                    <a href="add-service.php" class="btn btn-primary">Add Service</a>

                                </div>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>SR.NO</th>
                                            <th>NAME</th>
                                            <th>TITLE</th>
                                            <th>IMAGE</th>
                                            <th>CREATED DATE</th>
                                            <!-- <th>ADD DETAIL</th> -->
                                            <th width="10%">ACTION</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
  				      //$result_item = $eventdata->getEvent();
                $sql = "SELECT * FROM service ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);
        				$count=1;
      			   	 while($info_item= mysqli_fetch_object($result))
      			     {
      						
      				    ?>
                                        <tr style="color:<?php  if(!empty($color)){echo $color;} ?>">
                                            <td><?php echo $count++ ?></td>
                                            <td><?php echo $info_item->event_name;?></td>
                                            <td><?php echo $info_item->title;?></td>
                                            <td><img src="../images/service/banner/<?php echo $info_item->banner_image;?>"
                                                    width="100px"></td>
                                            <td><?php echo $info_item->created_date;?></td>
                                            <!-- <td><a href="add-sub-service.php?event_id=<?php echo $info_item->id ?>"><i
                                                        class="fa fa-plus" style="font-size:16px;" title="Edit"></i></a>
                                            </td> -->
                                            <td width="10%">
                                                <a href="add-service.php?id=<?php echo $info_item->id ?>"><i
                                                        class="fa fa-pencil" style="font-size:24px;"
                                                        title="Edit"></i></a> |
                                                <a href="view-service.php?del=<?php echo $info_item->id ?>"
                                                    onclick="return confirm('Are you sure want to delete record ?');"><i
                                                        class="fa fa-times" style="font-size:24px;"
                                                        title="  Delete"></i></a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                    <!--  <tfoot>
                <tr>
                  <th>Rendering engine</th>
                  <th>Browser</th>
                  <th>Platform(s)</th>
                  <th>Engine version</th>
                  <th>CSS grade</th>
                </tr>
                </tfoot>-->
                                </table>
                            </div>
                            <!-- /.box-body -->
                        </div>
                        <!-- /.box -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <?php include('include/footer.php');?>

    </div>
    <!-- ./wrapper -->
    <!-- Model of View Package Details Start -->
    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Student Details</h4>
                </div>

                <div class="modal-body">
                    <div id="packageDetails"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>
    <!-- jQuery 3 -->
    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- DataTables -->
    <script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <!-- SlimScroll -->
    <script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
    <!-- FastClick -->
    <script src="bower_components/fastclick/lib/fastclick.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="dist/js/demo.js"></script>
    <!-- page script -->
    <script>
    $(function() {
        $('#example1').DataTable()
        $('#example2').DataTable({
            'paging': true,
            'lengthChange': false,
            'searching': false,
            'ordering': true,
            'info': true,
            'autoWidth': false
        })
    })

    function ViewHotelDetails(hotel_id) {
        var dataString = "action=ViewHotelDetails&hotel_id=" + hotel_id;
        // alert(dataString);		
        $.ajax({
            type: "POST",
            dataType: "text",
            url: "view-teacher.php",
            data: dataString,
            success: function(result) {
                // alert('result'+result);				
                $('#packageDetails').empty().html(result);
            }
        });
    }
    </script>
</body>

</html>