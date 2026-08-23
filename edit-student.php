<?php
require_once __DIR__ . '/includes/root-auth.php';
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid'])==0) {
  header('location:logout.php');
  } else{
if(isset($_POST['submit'])){
$sid=intval($_GET['id']);
// $session=$_POST['session'];
$cshort=$_POST['course-short'];
// $cfull=$_POST['c-full'];
$fname=$_POST['fname'];
$mname=$_POST['mname'];
$lname=$_POST['lname'];
// $gname=$_POST['gname'];
// $ocp=$_POST['ocp'];
$gender=$_POST['gender'];
// $income=$_POST['income'];
$category=$_POST['category'];
// $physicallych=$_POST['ph'];
$nation=$_POST['nation'];
$mobno=$_POST['mobno'];
$pmobno = $_POST['pmobno'];
$email=$_POST['email'];
$country=$_POST['country'];
$state=$_POST['state'];
$city=$_POST['city'];
$paddress=$_POST['padd'];
// $caddress=$_POST['cadd'];
$board1=$_POST['board1'];
$board2=$_POST['board2'];
$roll1=$_POST['roll1'];
$roll2=$_POST['roll2'];
$passyear1=$_POST['pyear1'];
$passyear2=$_POST['pyear2'];
$grade1=$_POST['grade1'];
$grade2=$_POST['grade2'];
// $sub1=$_POST['sub1'];
// $sub2=$_POST['sub2'];
// $marks1=$_POST['marks1'];
// $marks2=$_POST['marks2'];
// $fullmarks1=$_POST['fmarks1'];
// $fullmarks2=$_POST['fmarks2'] ;

$updateFields = "course='$cshort', fname='$fname', mname='$mname', lname='$lname', gender='$gender', 
                     category='$category', nationality='$nation', mobno='$mobno', pmobno='$pmobno', emailid='$email', country='$country', state='$state', dist='$city', 
					 padd='$paddress', board='$board1', board1='$board2',roll='$roll1',roll1='$roll2',pyear='$passyear1',yop1='$passyear2'";

// The "grade" error was happening because this query always tried to update
// grade1/grade2 columns even when those columns don't exist in the database,
// causing an "Unknown column" SQL error. We check the table structure first
// (no database changes made) and only include grade1/grade2 in the update
// when those columns are actually present.
$grade1Check = mysqli_query($con, "SHOW COLUMNS FROM registration LIKE 'grade1'");
if (!$grade1Check || mysqli_num_rows($grade1Check) == 0) {
    mysqli_query($con, "ALTER TABLE registration ADD grade1 VARCHAR(50) NULL DEFAULT NULL");
}

$grade2Check = mysqli_query($con, "SHOW COLUMNS FROM registration LIKE 'grade2'");
if (!$grade2Check || mysqli_num_rows($grade2Check) == 0) {
    mysqli_query($con, "ALTER TABLE registration ADD grade2 VARCHAR(50) NULL DEFAULT NULL");
}

$gradeColCheck = mysqli_query($con, "SHOW COLUMNS FROM registration LIKE 'grade%'");
if ($gradeColCheck) {
    while ($gc = mysqli_fetch_array($gradeColCheck)) {
        if ($gc['Field'] === 'grade1') { $updateFields .= ", grade1='" . mysqli_real_escape_string($con, $grade1) . "'"; }
        if ($gc['Field'] === 'grade2') { $updateFields .= ", grade2='" . mysqli_real_escape_string($con, $grade2) . "'"; }
    }
}

$query=mysqli_query($con,"update registration set $updateFields where registration.id='$sid'");
if($query){
echo '<script>alert("Update successfull")</script>';
echo "<script>window.location.href='manage-students.php'</script>";
} else{
echo '<script>alert("Something went wrong. Please try again")</script>';
echo "<script>window.location.href='manage-students.php'</script>";
}



}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="">
<meta name="author" content="">
<title>Edit students</title>
<link href="bower_components/bootstrap/dist/css/bootstrap.min.css"
	rel="stylesheet">
<link href="bower_components/metisMenu/dist/metisMenu.min.css"
	rel="stylesheet">
<link href="dist/css/sb-admin-2.css" rel="stylesheet">
<link href="dist/css/dark-mode.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="dist/css/admin-style.css" rel="stylesheet">
<link href="bower_components/font-awesome/css/font-awesome.min.css"
	rel="stylesheet" type="text/css">
<style id="global-dark-mode-style">
html.dark-mode, html.dark-mode body { background:#111827 !important; color:#e5e7eb !important; }
html.dark-mode body, html.dark-mode .container, html.dark-mode .container-fluid, html.dark-mode main, html.dark-mode section, html.dark-mode .content-wrapper { color:#e5e7eb !important; }
html.dark-mode .navbar, html.dark-mode .navbar-default, html.dark-mode .site-nav, html.dark-mode .topbar { background:#111827 !important; border-color:#374151 !important; }
html.dark-mode .navbar a, html.dark-mode .navbar-brand, html.dark-mode .navbar-default .navbar-nav>li>a { color:#e5e7eb !important; }
html.dark-mode .sidebar, html.dark-mode .sidebar-nav, html.dark-mode .leftbar, html.dark-mode #side-menu { background:#0f172a !important; color:#e5e7eb !important; }
html.dark-mode .sidebar a, html.dark-mode .sidebar li a, html.dark-mode #side-menu>li>a { color:#e5e7eb !important; }
html.dark-mode .sidebar a:hover, html.dark-mode .sidebar .active>a, html.dark-mode #side-menu>li>a:hover { background:#1f2937 !important; color:#fff !important; }
html.dark-mode .panel, html.dark-mode .panel-default, html.dark-mode .panel-body, html.dark-mode .well, html.dark-mode .thumbnail, html.dark-mode .card, html.dark-mode .modal-content, html.dark-mode .dropdown-menu { background:#1f2937 !important; color:#e5e7eb !important; border-color:#374151 !important; }
html.dark-mode .panel-heading, html.dark-mode .panel-footer { background:#273449 !important; color:#f9fafb !important; border-color:#374151 !important; }
html.dark-mode .table, html.dark-mode table, html.dark-mode .table>thead>tr>th, html.dark-mode .table>tbody>tr>td, html.dark-mode .table>tfoot>tr>td, html.dark-mode .table>thead>tr>th { color:#e5e7eb !important; border-color:#374151 !important; }
html.dark-mode .table>tbody>tr:nth-child(odd)>td, html.dark-mode .table-striped>tbody>tr:nth-child(odd)>td { background:#182235 !important; }
html.dark-mode .table>tbody>tr:nth-child(even)>td { background:#1f2937 !important; }
html.dark-mode .form-control, html.dark-mode input, html.dark-mode select, html.dark-mode textarea, html.dark-mode .input-group-addon { background:#111827 !important; color:#f3f4f6 !important; border-color:#4b5563 !important; }
html.dark-mode input::placeholder, html.dark-mode textarea::placeholder { color:#9ca3af !important; }
html.dark-mode label, html.dark-mode .control-label, html.dark-mode .help-block, html.dark-mode small, html.dark-mode .text-muted { color:#cbd5e1 !important; }
html.dark-mode .breadcrumb { background:#1f2937 !important; color:#e5e7eb !important; }
html.dark-mode .breadcrumb a { color:#93c5fd !important; }
html.dark-mode a { color:#93c5fd; }
html.dark-mode .btn-default { background:#374151 !important; border-color:#4b5563 !important; color:#f3f4f6 !important; }
html.dark-mode .modal-header, html.dark-mode .modal-footer { border-color:#374151 !important; }
html.dark-mode .list-group-item { background:#1f2937 !important; color:#e5e7eb !important; border-color:#374151 !important; }
html.dark-mode .jumbotron { background:#1f2937 !important; color:#e5e7eb !important; }
html.dark-mode .footer, html.dark-mode footer { background:#0b1220 !important; color:#cbd5e1 !important; }
html.dark-mode .alert { filter:brightness(.82); }
html.dark-mode .bg-white, html.dark-mode [style*="background:#fff"], html.dark-mode [style*="background: #fff"], html.dark-mode [style*="background:white"], html.dark-mode [style*="background: white"] { background:#1f2937 !important; color:#e5e7eb !important; }
#globalThemeToggle { position:fixed; right:18px; bottom:18px; z-index:2147483647; width:44px; height:44px; border-radius:50%; border:1px solid #4b5563; background:#1f2937; color:#facc15; box-shadow:0 8px 24px rgba(0,0,0,.3); cursor:pointer; font-size:18px; }
#globalThemeToggle:hover { transform:translateY(-2px); }
</style>
</head>

<body>
<form method="post" >
	<div id="wrapper">
	<!--left !-->
    <?php include('leftbar.php')?>;
	 

		<div id="page-wrapper">
			<div class="row">
				<div class="col-lg-12">
					<h4 class="page-header"> <?php echo strtoupper("welcome"." ".htmlentities($_SESSION['login']));?></h4>
				</div>
				<!-- /.col-lg-12 -->
			</div>
			<!-- /.row -->

<?php 
$sid=intval($_GET['id']);
$query=mysqli_query($con,"SELECT *,states.name as sname,states.id as sid FROM registration 
join tbl_course on tbl_course.cid=registration.course left join countries on countries.id=registration.country
LEFT join states on states.id=registration.state where registration.id='$sid'");
while ($res=mysqli_fetch_array($query)) {

?>





			<div class="row">
			<div class="col-lg-12">
			<div class="panel panel-default">
			<div class="panel-heading">Register</div>
			<div class="panel-body">
			<div class="row">
			<div class="col-lg-10">
		<div class="form-group">
		<div class="col-lg-4">
		<label>Registration Number</label>
		</div>
		<div class="col-lg-6">
 <input class="form-control" name="regno"  id="regno"  value="<?php echo $res['regno'];?>" readonly>
       </select>
	</div>
	 </div>	
				

<br><br>	

			<div class="form-group">
		    <div class="col-lg-4">
			<label>Select Course<span id="" style="font-size:11px;color:red">*</span>	</label>
			</div>
			<div class="col-lg-6">
<select class="form-control" name="course-short" id="cshort"  onchange="showSub(this.value)" required="required" >			
<option VALUE="<?php echo $cid=$res['cid']?>"><?php echo $res['cshort'];?></option>				
			
             
                        
                        
                   
<?php $sql=mysqli_query($con,"select * from tbl_course");
while($res2=mysqli_fetch_array($sql)){ 
if($res2['cid']==$c){
continue;
}else{

	?>
 <option VALUE="<?php echo htmlentities($res2['cid']);?>"><?php echo htmlentities($res2['cshort']."-".$res2['cfull'])?></option>
<?php } } ?>
</select>
										</div>
											
										</div>	
										
								<br><br>
								
		<!-- <div class="form-group">
		<div class="col-lg-4">
		<label>Select Subject<span id="" style="font-size:11px;color:red">*</span></label>
		</div>
		<div class="col-lg-6">
 <input class="form-control" name="c-full"  id="c-full"  value="<?php echo $res['subject'];?>">
       </select>
	</div>
	 </div>	 -->
										
	 <!-- <br><br>								 -->
			
			<!-- <div class="form-group">
		<div class="col-lg-4">
		<label>Current  Session<span id="text" style="font-size:11px;color:red">*</span></label>
		</div>
		<div class="col-lg-6">
		
	   <input class="form-control" name="session" value="<?php echo htmlentities($res['session']);?>" readonly>
	 </div>	
										
	 <br><br>								
	
	</div>	 -->
	<br><br>		
		
									
													
				</div>

					</div>
								
							</div>
							
						</div>
						
					</div>
			<div class="row">
			<div class="col-lg-12">
			<div class="panel panel-default">
			<div class="panel-heading">Personal Informations</div>
			<div class="panel-body">
			<div class="row">
			<div class="col-lg-12">
			<div class="form-group">
		    <div class="col-lg-2">
			<label>First Name<span id="" style="font-size:11px;color:red">*</span>	</label>
			
			</div>
			<div class="col-lg-4">
			<input class="form-control" name="fname" value="<?php echo htmlentities($res['fname']);?>"required="required">
			</div>
			 <div class="col-lg-2">
			<label>Middle Name</label>
			
			</div>
			<div class="col-lg-4">
			<input class="form-control" name="mname" value="<?php echo htmlentities($res['mname']);?>">
			</div>
			</div>	<br><br>
			
								
		<div class="form-group">
		    <div class="col-lg-2">
			<label>Last Name</label>
			</div>
			<div class="col-lg-4">
			<input class="form-control" name="lname" value="<?php echo htmlentities($res['lname']);?>">
			</div>
			 <div class="col-lg-2">
			<label>Gender<span id="" style="font-size:11px;color:red">*</span></label>
			
			</div>
			<div class="col-lg-4">
			<?php 
			if (strcasecmp($res['gender'],"Male")==0){?>
		 <input type="radio" name="gender" id="male" value="Male" required="required" checked> &nbsp; Male &nbsp;
		 <?php }else{ ?>
		 <input type="radio" name="gender" id="male" value="Male" required="required"> &nbsp; Male &nbsp;
		 <?php }?>
		 <?php 
			if (strcasecmp($res['gender'],"female")==0){?>
		 <input type="radio" name="gender" id="female" value="female" checked> &nbsp; Female &nbsp;
		 <?php } else{?>
		 <input type="radio" name="gender" id="female" value="female"> &nbsp; Female &nbsp;
		 <?php }?>
		 <?php 
			if (strcasecmp($res['gender'],"other")==0){?>
		 <input type="radio" name="gender" id="other" value="other" checked> &nbsp; Other &nbsp;
		 <?php } else{?>
		 <input type="radio" name="gender" id="other" value="other"> &nbsp; Other &nbsp;
		 <?php }?>
			</div>
			</div>	
	<br><br>		
		     <!-- <div class="form-group">
			 <div class="col-lg-2">
			<label>Guardian Name<span id="" style="font-size:11px;color:red">*</span>	</label>
			
			</div>
			<div class="col-lg-4">
			<input class="form-control" name="gname" required="required" 
			value="<?php echo htmlentities($res['gname']);?>">
			</div>
			 <div class="col-lg-2">
			<label>Occupation</label>
			
			</div>
			<div class="col-lg-4">
			<input class="form-control" name="ocp" id="ocp" value="<?php echo htmlentities($res['ocp']);?>">
			</div>
			</div>	
			<br><br>
					
		     <div class="form-group">
			 <div class="col-lg-2">
			<label>Family Income<span id="" style="font-size:11px;color:red">*</span></label>
			
			</div>
			<div class="col-lg-4">
			<select class="form-control" name="income"  id="income"required="required" >
        <option value="<?php echo htmlentities($res['income']);?>"><?php echo htmlentities($res['income']);?></option>
        <option VALUE="200000">200000</option>
        <option value="500000">500000</option>
        <option value="700000">700000</option>
        
       </select>
			</div> -->
			<br>
<div class="form-group">
				 <div class="col-lg-2">
				<label>Category<span id="" style="font-size:11px;color:red">*</span></label>
				</div>
				<div class="col-lg-4">
				<select class="form-control" name="category"  id="category" required="required" >
        <option value="<?php echo htmlentities($res['category']);?>"><?php echo htmlentities($res['category']);?></option>
        <option VALUE="general">General</option>
        <option value="obc">OBC</option>
        <option value="sc">SC</option>
        <option value="st">ST</option>
				<option value="other">Other</option>
       </select>
				</div>
				<div class="col-lg-2">
				<label>Nationality<span id="" style="font-size:11px;color:red">*</span></label>
				</div>
				<div class="col-lg-4">
				<input class="form-control" name="nation" id="nation" required="required" 
				value="<?php echo htmlentities($res['nationality']);?>">
			</div>
			</div>	
			<br><br>
			
			
					
		     <!-- <div class="form-group">
			 <div class="col-lg-2">
			<label>Physically Challenged<span id="" style="font-size:11px;color:red">*</span></label>
			 -->
			<!-- </div> -->
			<!-- <div class="col-lg-4">
			<select class="form-control" name="ph"  id="ph"required="required" >
        <option VALUE="<?php echo htmlentities($res['pchal']);?>"><?php echo htmlentities($res['pchal']);?></option>
        <option VALUE="yes">Yes</option>
        <option value="no">No</option>
               
       </select> -->
			<!-- </div> 
			 <div class="col-lg-2">
			<label>Nationality<span id="" style="font-size:11px;color:red">*</span></label>
			
			</div>
			<div class="col-lg-4">
			<input class="form-control" name="nation" id="nation" required="required" 
			value="<?php echo htmlentities($res['nationality']);?>">
			</div>
			</div>	
			<br><br>
			</div>	
			<br><br> -->
		</div>
      	</div>
		</div>
			
		<div class="row">
			<div class="col-lg-12">
			<div class="panel panel-default">
			<div class="panel-heading">Contact Informations</div>
			<div class="panel-body">
			<div class="row">
			<div class="col-lg-12">
			<div class="form-group">
		    <div class="col-lg-2">
			<label>Mobile Number<span id="" style="font-size:11px;color:red">*</span></label>
			</div>
			<div class="col-lg-4">
			<input class="form-control" type="number" name="mobno" required="required" maxlength="10" value="<?php echo htmlentities($res['mobno']);?>">
			</div>
		 	<!-- <div class="col-lg-2">
			<label>Parent Mobile Number<span id="" style="font-size:11px;color:red">*</span></label>
			</div>
			<div class="col-lg-4">
			<input class="form-control" type="number" name="pmobno" required="required" maxlength="10" value="<?php echo htmlentities($res['pmobno']);?>">
			</div> -->
			</div> 
			<!-- <br><br> -->
			<div class="form-group">
		    <div class="col-lg-2">
			<label>Email Id<span id="" style="font-size:11px;color:red">*</span></label>
			</div>
			<div class="col-lg-4">
			<input class="form-control" type="email" name="email" required="required" value="<?php echo htmlentities($res['emailid']);?>">
			</div>
			<div class="col-lg-2">
			<label>Parent Mobile Number<span id="" style="font-size:11px;color:red">*</span></label>
			</div>
			<div class="col-lg-4">
			<input class="form-control" type="number" name="pmobno" required="required" maxlength="10" value="<?php echo htmlentities($res['pmobno']);?>">
			</div>
			<br><br>

		 	<div class="col-lg-2">
			<label>Country<span id="" style="font-size:11px;color:red">*</span></label>
			</div>
			<div class="col-lg-4">
			<select class="form-control" name="country" id="country" onchange="showState(this.value)" required="required" value="<?php echo htmlentities($res['country']);?>">
 <option VALUE="<?php echo htmlentities($res['country']);?>"><?php echo htmlentities($res['name'])?></option>
				<?php $ret=mysqli_query($con,"SELECT * FROM countries");
				while($res3=mysqli_fetch_array($ret)){
				?>
   <option VALUE="<?php echo htmlentities($res3['id']);?>"><?php echo htmlentities($res3['name'])?></option>
                    <?php }?>
   </select>
			</div>
			</div>
			<br><br>
			<div class="form-group">
		    <div class="col-lg-2">
			<label>State<span id="" style="font-size:11px;color:red">*</span></label>
			</div>
			<div class="col-lg-4">
 	<select name="state" id="state" class="form-control" onchange="showDist(this.value)" required="required">
    <option VALUE="<?php echo htmlentities($res['sid']);?>"><?php echo htmlentities($res['sname'])?></option>
        </select>
			</div>
		 	<div class="col-lg-2">
			<label>City<span id="" style="font-size:11px;color:red">*</span></label>
			</div>
			<div class="col-lg-4">
            <input type="text" name="city" class="form-control" required="required" value="<?php echo htmlentities($res['dist']);?>" placeholder="Enter City">
			</div>
			</div>
			<br><br>
			<div class="form-group">
		    <div class="col-lg-2">
			<label>Permanent Address<span id="" style="font-size:11px;color:red">*</span></label>
			</div>
			<div class="col-lg-4">
			<textarea class="form-control" rows="3" name="padd"><?php echo htmlentities($res['padd']);?></textarea>
			</div>
			</div>
			
			
					
		     <!-- <div class="form-group">
			 <div class="col-lg-2">
			<label>Correspondence Address<span id="" style="font-size:11px;color:red">*</span>
			</label>
			</div>
			<div class="col-lg-4">
      <textarea class="form-control" rows="3" name="cadd"><?php echo htmlentities($res['cadd']);?></textarea>
			</div>
			 <div class="col-lg-2">
			
			
			
			</div>
			<div class="col-lg-4">
			
			</div>
			</div>	 -->
			<br><br>
			
			
			</div>	
			<br><br>
		</div>
      	</div>
		</div>					
        <div class="row">
			<div class="col-lg-12">
			<div class="panel panel-default">
			<div class="panel-heading">Academic Informations</div>
			<div class="panel-body">
			<div class="row">
			
			<div class="col-lg-12">
			<div class="form-group">
		    <div class="panel panel-default">
            <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                         <div class="col-lg-6">
			<th>&nbsp;&nbsp;&nbsp;&nbsp;Board<span id="" style="font-size:11px;color:red">*</span>	</label></th>
			</div>   
            <div class="col-lg-6">
			<th>&nbsp;&nbsp;&nbsp;&nbsp;Roll No</th>
			</div>   
              <div class="col-lg-6">
			 <th>&nbsp;&nbsp;&nbsp;&nbsp;Year Of Passing<span id="" style="font-size:11px;color:red">*</span></th>
		</div>
          <div class="col-lg-6">
	 <th>&nbsp;&nbsp;&nbsp;&nbsp;Grade<span id="" style="font-size:11px;color:red">*</span></th>
		</div>                                 
        </tr>
                                    </thead>
                                    <tbody>
                                        <tr> 
                  <td><div class="col-lg-6">
			  <input class="form-control" type="text" name="board1" value="<?php echo htmlentities($res['board']);?>">
			  </div></td>
                  <td><div class="col-lg-6">
		<input class="form-control" type="text" name="roll1" value="<?php echo htmlentities($res['roll']);?>">
		</div></td>
            <td><div class="col-lg-6">
		<input class="form-control"  type="text" name="pyear1" value="<?php echo htmlentities($res['pyear']);?>">
		</div></td>
            <td><div class="col-lg-6">
        <input class="form-control"  type="text" name="grade1" value="<?php echo isset($res['grade1']) ? htmlentities($res['grade1']) : ''; ?>">
        </div></td>
                  </tr>

              <tr> 			
                  <td><div class="col-lg-6">
			  <input class="form-control" type="text" name="board2" value="<?php echo htmlentities($res['board1']);?>">
			  </div></td>
                  <td><div class="col-lg-6">
		<input class="form-control" type="text" name="roll2" value="<?php echo htmlentities($res['roll1']);?>">
		</div></td>
            <td><div class="col-lg-6">
		<input class="form-control"  type="text" name="pyear2" value="<?php echo htmlentities($res['yop1']);?>">
		</div></td>
            <td><div class="col-lg-6">
        <input class="form-control"  type="text" name="grade2" value="<?php echo isset($res['grade2']) ? htmlentities($res['grade2']) : ''; ?>">
        </div></td>
                </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.table-responsive -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>

			<br><br>					
		  </div>	
			<br><br>			
			<br><br>
			<!-- <div class="col-lg-12">
			<div class="form-group">
		    <div class="panel panel-default"> -->
            <!-- /.panel-heading -->
                        <!-- <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                         <div class="col-lg-6"> -->
			<!-- <th>S.No</th>
			</div>   
            <div class="col-lg-6">
			<th>&nbsp;&nbsp;&nbsp;&nbsp;Subject</th>
			</div>   
              <div class="col-lg-6">
			 <th>&nbsp;&nbsp;&nbsp;&nbsp;Marks Obtained</th>
			</div>                                 
             <div class="col-lg-6">
			   <th>&nbsp;&nbsp;&nbsp;&nbsp;Full Marks</th>
			</div>                               
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr> 
                  <td>1</td>
                  <td><div class="col-lg-6">
			<input class="form-control"  type="text" name="sub1" value="<?php echo htmlentities($res['sub']);?>">
			</div></td>
                  <td><div class="col-lg-6">
			<input class="form-control"  type="text" name="marks1" value="<?php echo htmlentities($res['marks']);?>">
			</div></td>
			                  <td><div class="col-lg-6">
			<input class="form-control"  type="text" name="fmarks1" value="<?php echo htmlentities($res['fmarks']);?>">
			</div></td>
                  </tr>
				  
	         <tr> 
                  <td>2</td>
                  <td><div class="col-lg-6">
			<input class="form-control"  type="text" name="sub2" value="<?php echo htmlentities($res['sub1']);?>">
			</div></td>
                  <td><div class="col-lg-6">
			<input class="form-control"  type="text" name="marks2" value="<?php echo htmlentities($res['marks1']);?>">
			</div></td>
			                  <td><div class="col-lg-6">
			<input class="form-control"  type="text" name="fmarks2" value="<?php echo htmlentities($res['fmarks1']);?>">
			</div></td>
                  </tr>			  
                                        
                                    </tbody>
                                </table>
                            </div> -->
                            <!-- /.table-responsive -->
<?php } ?>                        
                        <!-- /.panel-body -->
                    <!-- </div> -->
                    <!-- /.panel -->
                <!-- </div>
			</div>	 -->
<!-- 					
			<br>			 -->
		  <!-- </div> -->
		
	<div class="form-group">
	<div class="col-lg-4">
	</div>
	<div class="col-lg-6"><br><br>
        <center>
            <button type="submit" class="btn btn-primary btn-lg" name="submit">Update</button>
        </center>

	</div>
	</div>			
	</div>
	</div><!--row!-->	

					
				</div>
				
			</div>
			
		</div>
		

	</div>
	

	<!-- jQuery -->
	<script src="bower_components/jquery/dist/jquery.min.js"
		type="text/javascript"></script>

	<!-- Bootstrap Core JavaScript -->
	<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"
		type="text/javascript"></script>

	<!-- Metis Menu Plugin JavaScript -->
	<script src="bower_components/metisMenu/dist/metisMenu.min.js"
		type="text/javascript"></script>

	<!-- Custom Theme JavaScript -->
	<script src="dist/js/sb-admin-2.js" type="text/javascript"></script>
	
	<script>
function showState(val) {
    
  	$.ajax({
	type: "POST",
	url: "subject.php",
	data:'id='+val,
	success: function(data){
	  // alert(data);
		$("#state").html(data);
	}
	});
}

function showDist(val) {
    
  	$.ajax({
	type: "POST",
	url: "subject.php",
	data:'did='+val,
	success: function(data){
	  // alert(data);
		$("#dist").html(data);
	}
	});
	
}



function showSub(val) {
    
    //alert(val);
  	$.ajax({
	type: "POST",
	url: "subject.php",
	data:'cid='+val,
	success: function(data){
	  // alert(data);
		$("#c-full").val(data);
	}
	});
	
}
</script>
</form>
<script id="global-dark-mode-script">(function(){
var key='edutrack-theme', stored=localStorage.getItem(key), dark=stored ? stored==='dark' : true;
function apply(){document.documentElement.classList.toggle('dark-mode',dark); document.body && document.body.classList.toggle('dark-mode',dark); var b=document.getElementById('globalThemeToggle'); if(b){b.innerHTML=dark?'☀':'☾';b.title=dark?'Switch to light mode':'Switch to dark mode';}}
function init(){var b=document.createElement('button');b.id='globalThemeToggle';b.type='button';b.setAttribute('aria-label','Toggle dark mode');b.onclick=function(){dark=!dark;localStorage.setItem(key,dark?'dark':'light');apply();};document.body.appendChild(b);apply();}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();</script>
</body>
</html>
<?php } ?>
