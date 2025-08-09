<!doctype html>
<html lang="en">
<?php 
include 'constants/settings.php'; 
include 'constants/check-login.php';
?>
<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Jobify - Free Courses</title>
	<meta name="description" content="Online Job Management / Job Portal" />
	<meta name="keywords" content="job, work, resume, applicants, application, employee, employer, hire, hiring, human resource management, hr, online job management, company, worker, career, recruiting, recruitment" />
	<meta name="author" content="JobifySoft">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<meta property="og:image" content="http://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:secure_url" content="https://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="500" />
    <meta property="og:image:height" content="300" />
    <meta property="og:image:alt" content="Jobify" />
    <meta property="og:description" content="Online Job Management / Job Portal" />

	<link rel="shortcut icon" href="images/ico/favicon.png">

	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css" media="screen">	
	<link href="css/animate.css" rel="stylesheet">
	<link href="css/main.css" rel="stylesheet">
	<link href="css/component.css" rel="stylesheet">
	
	<link rel="stylesheet" href="icons/linearicons/style.css">
	<link rel="stylesheet" href="icons/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="icons/simple-line-icons/css/simple-line-icons.css">
	<link rel="stylesheet" href="icons/ionicons/css/ionicons.css">
	<link rel="stylesheet" href="icons/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
	<link rel="stylesheet" href="icons/rivolicons/style.css">
	<link rel="stylesheet" href="icons/flaticon-line-icon-set/flaticon-line-icon-set.css">
	<link rel="stylesheet" href="icons/flaticon-streamline-outline/flaticon-streamline-outline.css">
	<link rel="stylesheet" href="icons/flaticon-thick-icons/flaticon-thick.css">
	<link rel="stylesheet" href="icons/flaticon-ventures/flaticon-ventures.css">

	<link href="css/style.css" rel="stylesheet">

	<style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap');
   
         *{
            font-family: 'Poppins', sans-serif;
            margin:0; padding:0;
            box-sizing: border-box;
            outline: none; border:none;
            text-decoration: none;
            text-transform: capitalize;
         }
         
         body{
            background-color: #fff;
            padding:20px;
         }
         
         .containerr{
            max-width: 1200px;
            margin:100px auto;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap:20px;
         }
         
         .containerr .main-video-container{
            flex:1 1 700px;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0,0,0,.1);
            background-color: #33B6CB;
            padding:15px;
         }
         
         .containerr .main-video-container .main-video{
            margin-bottom: 7px;
            border-radius: 5px;
            width: 100%;
         }
         
         .containerr .main-video-container .main-vid-title{
            font-size: 20px;
            color: black;
         }
         
         .containerr .video-list-container{
            flex:1 1 350px;
            height: 485px;
            overflow-y: scroll;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0,0,0,.1);
            background-color: #33B6CB;
            padding:15px;
         }
         
         .containerr .video-list-container::-webkit-scrollbar{
            width: 10px;
         }
         
         .containerr .video-list-container::-webkit-scrollbar-track{
            background-color: #fff;
            border-radius: 5px;
         }
         
         .containerr .video-list-container::-webkit-scrollbar-thumb{
            background-color: #444;
            border-radius: 5px;
         }
         
         .containerr .video-list-container .list{
            display: flex;
            align-items: center;
            gap:15px;
            padding:10px;
            background-color: #eee;
            cursor: pointer;
            border-radius: 5px;
            margin-bottom: 10px;
         }
         
         .containerr .video-list-container .list:last-child{
            margin-bottom: 0;
         }
         
         .containerr .video-list-container .list.active{
            background-color: #444;
         }
         
         .containerr .video-list-container .list.active .list-title{
            color:#fff;
         }
         
         .containerr .video-list-container .list .list-video{
            width: 100px;
            border-radius: 5px;
         }
         
         .containerr .video-list-container .list .list-title{
            font-size: 17px;
            color:#444;
         }
         
         
         
         
         
         
         
         
         
         
         
         
         
         
         
         @media (max-width:1200px){
         
            .containerr{
               margin:0;
            }
         
         }
         
         @media (max-width:450px){
         
            .containerr .main-video-container .main-vid-title{
               font-size: 15px;
               text-align: center;
            }
         
            .containerr .video-list-container .list{
               flex-flow: column;
               gap:10px;
            }
         
            .containerr .video-list-container .list .list-video{
               width: 100%;
            }
         
            .containerr .video-list-container .list .list-title{
               font-size: 15px;
               text-align: center;
            }
         
         }
         </style>
</head>


<body class="not-transparent-header">

	<div class="container-wrapper">

		<header id="header">
			<nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">

				<div class="container">
					
					<div class="logo-wrapper">
						<div class="logo">
							<a href="./"><img src="images/logo.png" alt="Logo" /></a>
						</div>
					</div>
					
					<div id="navbar" class="navbar-nav-wrapper navbar-arrow">
					
						<ul class="nav navbar-nav" id="responsive-menu">
						
							<li>
							
								<a href="./">Home</a>
								
							</li>
							
							<li>
								<a href="job-list.php">Job List</a>

							</li>
							
							<li>
								<a href="employers.php">Employers</a>
							</li>
							
							<li>
								<a href="employees.php">Employees</a>
							</li>

                     <li>
								<a href="courses.php">Courses</a>
							</li>
							
							<li>
								<a href="contact.php">Contact Us</a>
							</li>

						</ul>
				
					</div>

					
				
				</div>
				
				<div id="slicknav-mobile"></div>
				
			</nav>

			<div id="registerModal" class="modal fade login-box-wrapper" tabindex="-1" style="display: none;" data-backdrop="static" data-keyboard="false" data-replace="true">
			
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title text-center">Create your account for free</h4>
				</div>
				
				<div class="modal-body">
				
					<div class="row gap-20">
					
						<div class="col-sm-6 col-md-6">
							<a href="register.php?p=Employer" class="btn btn-facebook btn-block mb-5-xs">Register as Employer</a>
						</div>
						<div class="col-sm-6 col-md-6">
							<a href="register.php?p=Employee" class="btn btn-facebook btn-block mb-5-xs">Register as Employee</a>
						</div>

					</div>
				
				</div>
				
				<div class="modal-footer text-center">
					<button type="button" data-dismiss="modal" class="btn btn-primary btn-inverse">Close</button>
				</div>
				
			</div>


			
		</header>

		<div class="main-wrapper">

			<div class="breadcrumb-wrapper">
			
				<div class="container">
				
					<ol class="breadcrumb-list">
						<li><a href="./">Home</a></li>
						<li><span>Contact Us</span></li>
					</ol>
					
				</div>
				
			</div>
			
			
<div class="containerr">

   <div class="main-video-container">
      <video src="images/vid-1.mp4" loop controls class="main-video"></video>
      <h3 class="main-vid-title">Glowing Border Animation with CSS</h3>
   </div>

   <div class="video-list-container">

      <div class="list active">
         <video src="images/vid-1.mp4" class="list-video"></video>
         <h3 class="list-title">Glowing Border Animation with CSS</h3>
      </div>

      <div class="list">
         <video src="images/vid-2.mp4" class="list-video"></video>
         <h3 class="list-title">zoombie walking animation</h3>
      </div>

      <div class="list">
         <video src="images/vid-3.mp4" class="list-video"></video>
         <h3 class="list-title">emoji falling animation</h3>
      </div>

      <div class="list">
         <video src="images/vid-4.mp4" class="list-video"></video>
         <h3 class="list-title">3D town animation</h3>
      </div>

      <div class="list">
         <video src="images/vid-5.mp4" class="list-video"></video>
         <h3 class="list-title">man chasing carrot animation</h3>
      </div>

      <div class="list">
         <video src="images/vid-6.mp4" class="list-video"></video>
         <h3 class="list-title">door hinge animation</h3>
      </div>

      <div class="list">
         <video src="images/vid-7.mp4" class="list-video"></video>
         <h3 class="list-title">poeple walking in town animation</h3>
      </div>

      <div class="list">
         <video src="images/vid-8.mp4" class="list-video"></video>
         <h3 class="list-title">knight chasing virus animation</h3>
      </div>

      <div class="list">
         <video src="images/vid-9.mp4" class="list-video"></video>
         <h3 class="list-title">3D helicopter animation</h3>
      </div>

   </div>

</div>













<!-- custom js file link  -->
<!-- <script src="js/script.js"></script> -->
<script>
   let videoList = document.querySelectorAll('.video-list-container .list');

videoList.forEach(vid =>{
   vid.onclick = () =>{
      videoList.forEach(remove =>{remove.classList.remove('active')});
      vid.classList.add('active');
      let src = vid.querySelector('.list-video').src;
      let title = vid.querySelector('.list-title').innerHTML;
      document.querySelector('.main-video-container .main-video').src = src;
      document.querySelector('.main-video-container .main-video').play();
      document.querySelector('.main-video-container .main-vid-title').innerHTML = title;
   };
});
</script>
<footer class="footer-wrapper">
			
   <div class="main-footer">
   
      <div class="container">
      
         <div class="row">
         
            <div class="col-sm-12 col-md-9">
            
               <div class="row">
               
                  <div class="col-sm-6 col-md-4">
                  
                     <div class="footer-about-us">
                        <h5 class="footer-title">About Jobify</h5>
                        <p>Jobify is a job portal, online job management system developed by Jobify Team for his project in february 2018.</p>
                     
                     </div>

                  </div>
                  
                  <div class="col-sm-6 col-md-5 mt-30-xs">
                     <h5 class="footer-title">Quick Links</h5>
                     <ul class="footer-menu clearfix">
                        <li><a href="./">Home</a></li>
                        <li><a href="job-list.php">Job List</a></li>
                        <li><a href="employers.php">Employers</a></li>
                        <li><a href="employees.php">Employees</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="#">Go to top</a></li>

                     </ul>
                  
                  </div>

               </div>

            </div>
            
            <div class="col-sm-12 col-md-3 mt-30-sm">
            
               <h5 class="footer-title">Jobify Contact</h5>
               
               <p>Address : Chungi NO.09, PO.BOX #, Multan</p>
<p>Email : <a href="mailto:Jobify.Website@gmail.com">Jobify.Website@gmail.com</a></p>
<p>Phone : <a href="tel:+923106948532">+92 310 6948532</a></p>

               


            </div>

            
         </div>
         
      </div>
      
   </div>
   
   <div class="bottom-footer">
   
      <div class="container">
      
         <div class="row">
         
            <div class="col-sm-4 col-md-4">
      
               <p class="copy-right">&#169; Copyright <?php echo date('Y'); ?> Jobify</p>
               
            </div>
            
            <div class="col-sm-4 col-md-4">
            
               <ul class="bottom-footer-menu">
                  <li><a >Developed by Jobify Team</a></li>
               </ul>
            
            </div>
            
            <div class="col-sm-4 col-md-4">
               <ul class="bottom-footer-menu for-social">
                  <li><a href="<?php echo "$tw"; ?>"><i class="ri ri-twitter" data-toggle="tooltip" data-placement="top" title="twitter"></i></a></li>
                  <li><a href="<?php echo "$fb"; ?>"><i class="ri ri-facebook" data-toggle="tooltip" data-placement="top" title="facebook"></i></a></li>
                  <li><a href="<?php echo "$ig"; ?>"><i class="ri ri-instagram" data-toggle="tooltip" data-placement="top" title="instagram"></i></a></li>
               </ul>
            </div>
         
         </div>

      </div>
      
   </div>

</footer>

</div>


</div>



<div id="back-to-top">
<a href="#"><i class="ion-ios-arrow-up"></i></a>
</div>

<script type="text/javascript" src="js/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="js/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript" src="js/bootstrap-modalmanager.js"></script>
<script type="text/javascript" src="js/bootstrap-modal.js"></script>
<script type="text/javascript" src="js/smoothscroll.js"></script>
<script type="text/javascript" src="js/jquery.easing.1.3.js"></script>
<script type="text/javascript" src="js/jquery.waypoints.min.js"></script>
<script type="text/javascript" src="js/wow.min.js"></script>
<script type="text/javascript" src="js/jquery.slicknav.min.js"></script>
<script type="text/javascript" src="js/jquery.placeholder.min.js"></script>
<script type="text/javascript" src="js/bootstrap-tokenfield.js"></script>
<script type="text/javascript" src="js/typeahead.bundle.min.js"></script>
<script type="text/javascript" src="js/bootstrap3-wysihtml5.min.js"></script>
<script type="text/javascript" src="js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="js/jquery-filestyle.min.js"></script>
<script type="text/javascript" src="js/bootstrap-select.js"></script>
<script type="text/javascript" src="js/ion.rangeSlider.min.js"></script>
<script type="text/javascript" src="js/handlebars.min.js"></script>
<script type="text/javascript" src="js/jquery.countimator.js"></script>
<script type="text/javascript" src="js/jquery.countimator.wheel.js"></script>
<script type="text/javascript" src="js/slick.min.js"></script>
<script type="text/javascript" src="js/easy-ticker.js"></script>
<script type="text/javascript" src="js/jquery.introLoader.min.js"></script>
<script type="text/javascript" src="js/jquery.responsivegrid.js"></script>
<script type="text/javascript" src="js/customs.js"></script>

<script src="js/validator.min.js"></script>

<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>
<script type="text/javascript" src="js/infobox.js"></script>
</body>

</html>