<!DOCTYPE html>
<html lang="en">

<head>
<title>Corperate Cargo </title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link style="border-radius:50%" href="shipping/img/logo.png" rel="icon">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="Phoenixcoded" />
    <!-- Favicon icon -->
    <!-- <link rel="icon" href="admin/dist/assets/images/favicon.ico" type="image/x-icon"> -->

    <!-- vendor css -->
    <link rel="stylesheet" href="admin/dist/assets/css/style.css">
    
    

</head>
<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>
	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->
    <nav class="pcoded-navbar  ">
		<div class="navbar-wrapper  ">
			<div class="navbar-content scroll-div " >
				
				<div class="">
					
                    <x-app-layout>
 
                     </x-app-layout>
					<div class="collapse" id="nav-user-link">
						<ul class="list-unstyled">
							<li class="list-group-item"><a href="{{ route('profile.show') }}"><i class="feather icon-user m-r-5"></i>  {{ __('Manage Account') }}</a></li>
							<!-- <li class="list-group-item"><a href="#!"><i class="feather icon-settings m-r-5"></i>Settings</a></li> -->
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf

                                <x-dropdown-link href="{{ route('logout') }}"
                                        >
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </ul>
					</div>
				</div>
				
				<ul class="nav pcoded-inner-navbar ">
					<li class="nav-item pcoded-menu-caption">
						<label>Navigation</label>
					</li>
					<li class="nav-item">
					    <a href="{{url('home')}}" class="nav-link "><span class="pcoded-micon"><i class="feather icon-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
					</li>
					<!-- <li class="nav-item pcoded-hasmenu">
					    <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-layout"></i></span><span class="pcoded-mtext">Page layouts</span></a>
					    <ul class="pcoded-submenu">
					        <li><a href="layout-vertical.html" target="_blank">Vertical</a></li>
					        <li><a href="layout-horizontal.html" target="_blank">Horizontal</a></li>
					    </ul>
					</li> -->
					<!-- <li class="nav-item pcoded-menu-caption">
						<label>UI Element</label>
					</li> -->
					<!-- <li class="nav-item pcoded-hasmenu">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-box"></i></span><span class="pcoded-mtext">Basic</span></a>
						<ul class="pcoded-submenu">
							<li><a href="bc_alert.html">Alert</a></li>
							<li><a href="bc_button.html">Button</a></li>
							<li><a href="bc_badges.html">Badges</a></li>
							<li><a href="bc_breadcrumb-pagination.html">Breadcrumb & paggination</a></li>
							<li><a href="bc_card.html">Cards</a></li>
							<li><a href="bc_collapse.html">Collapse</a></li>
							<li><a href="bc_carousel.html">Carousel</a></li>
							<li><a href="bc_grid.html">Grid system</a></li>
							<li><a href="bc_progress.html">Progress</a></li>
							<li><a href="bc_modal.html">Modal</a></li>
							<li><a href="bc_spinner.html">Spinner</a></li>
							<li><a href="bc_tabs.html">Tabs & pills</a></li>
							<li><a href="bc_typography.html">Typography</a></li>
							<li><a href="bc_tooltip-popover.html">Tooltip & popovers</a></li>
							<li><a href="bc_toasts.html">Toasts</a></li>
							<li><a href="bc_extra.html">Other</a></li>
						</ul>
					</li> -->
					<li class="nav-item pcoded-menu-caption">
					    <!-- <label>Forms &amp; table</label> -->
					</li>
					<li class="nav-item">
					    <a href="{{url('shipment')}}" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Shipment</span></a>
					</li>
					<li class="nav-item">
					    <a href="{{url('admin_services')}}" class="nav-link "><span class="pcoded-micon"><i class="feather icon-align-justify"></i></span><span class="pcoded-mtext">Services</span></a>
					</li>
					<li class="nav-item">
					    <a href="{{url('admin_contact')}}" class="nav-link "><span class="pcoded-micon"><i class="feather icon-align-justify"></i></span><span class="pcoded-mtext">Contacts</span></a>
					</li>
					<li class="nav-item pcoded-menu-caption">  
				
				</ul>
<!-- 			 -->
				
			</div>
		</div>
	</nav>
	<!-- [ navigation menu ] end -->
	<!-- [ Header ] start -->
	<header class="navbar pcoded-header navbar-expand-lg navbar-light header-dark">
		
			
		<div class="m-header">
			<a class="mobile-menu" id="mobile-collapse" href="#!"><span></span></a>
			<a href="{{url('home')}}" class="b-brand">
				<!-- ========   change your logo hear   ============ -->
				<img style="width:40px;border-radius:50%;" src="admin/dist/assets/images/logo.png" alt="" class="logo">
				<!-- <img src="admin/dist/logo-icon.png" alt="" class="logo-thumb"> -->
			</a>
			<a href="#!" class="mob-toggler">
				<i class="feather icon-more-vertical"></i>
			</a>
		</div>
		<div class="collapse navbar-collapse">
			<ul class="navbar-nav mr-auto">
				<li class="nav-item">
					<!-- <a href="#!" class="pop-search"><i class="feather icon-search"></i></a> -->
					<div class="search-bar">
						<input type="text" class="form-control border-0 shadow-none" placeholder="Search hear">
						<button type="button" class="close" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				</li>
				<li class="nav-item">
					<div class="dropdown">
						<!-- <a class="dropdown-toggle h-drop" href="#" data-toggle="dropdown">
							Dropdown
						</a> -->
						<div class="dropdown-menu profile-notification ">
							<ul class="pro-body">
								<li><a href="user-profile.html" class="dropdown-item"><i class="fas fa-circle"></i> Profile</a></li>
								<li><a href="email_inbox.html" class="dropdown-item"><i class="fas fa-circle"></i> My Messages</a></li>
								<li><a href="auth-signin.html" class="dropdown-item"><i class="fas fa-circle"></i> Lock Screen</a></li>
							</ul>
						</div>
					</div>
				</li>
				<li class="nav-item">
					<div class="dropdown mega-menu">
						<!-- <a class="dropdown-toggle h-drop" href="#" data-toggle="dropdown">
							Mega
						</a> -->
						<div class="dropdown-menu profile-notification ">
							<div class="row no-gutters">
								<div class="col">
									<h6 class="mega-title">UI Element</h6>
									<ul class="pro-body">
										<li><a href="#!" class="dropdown-item"><i class="fas fa-circle"></i> Alert</a></li>
										<li><a href="#!" class="dropdown-item"><i class="fas fa-circle"></i> Button</a></li>
										<li><a href="#!" class="dropdown-item"><i class="fas fa-circle"></i> Badges</a></li>
										<li><a href="#!" class="dropdown-item"><i class="fas fa-circle"></i> Cards</a></li>
										<li><a href="#!" class="dropdown-item"><i class="fas fa-circle"></i> Modal</a></li>
										<li><a href="#!" class="dropdown-item"><i class="fas fa-circle"></i> Tabs & pills</a></li>
									</ul>
								</div>
								<div class="col">
									<h6 class="mega-title">Forms</h6>
									<ul class="pro-body">
										<li><a href="#!" class="dropdown-item"><i class="feather icon-minus"></i> Elements</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-minus"></i> Validation</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-minus"></i> Masking</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-minus"></i> Wizard</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-minus"></i> Picker</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-minus"></i> Select</a></li>
									</ul>
								</div>
								<div class="col">
									<h6 class="mega-title">Application</h6>
									<ul class="pro-body">
										<li><a href="#!" class="dropdown-item"><i class="feather icon-mail"></i> Email</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-clipboard"></i> Task</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-check-square"></i> To-Do</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-image"></i> Gallery</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-help-circle"></i> Helpdesk</a></li>
									</ul>
								</div>
								<div class="col">
									<h6 class="mega-title">Extension</h6>
									<ul class="pro-body">
										<li><a href="#!" class="dropdown-item"><i class="feather icon-file-plus"></i> Editor</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-file-minus"></i> Invoice</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-calendar"></i> Full calendar</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-upload-cloud"></i> File upload</a></li>
										<li><a href="#!" class="dropdown-item"><i class="feather icon-scissors"></i> Image cropper</a></li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</li>
			</ul>
			<ul class="navbar-nav ml-auto">
				<li>
					<div class="dropdown">
						<!-- <a class="dropdown-toggle" href="#" data-toggle="dropdown">
							<i class="icon feather icon-bell"></i>
							<span class="badge badge-pill badge-danger">5</span>
						</a> -->
						<div class="dropdown-menu dropdown-menu-right notification">
							<div class="noti-head">
								<h6 class="d-inline-block m-b-0">Notifications</h6>
								<div class="float-right">
									<a href="#!" class="m-r-10">mark as read</a>
									<a href="#!">clear all</a>
								</div>
							</div>
							<ul class="noti-body">
								<li class="n-title">
									<p class="m-b-0">NEW</p>
								</li>
								<li class="notification">
									<div class="media">
										<img class="img-radius" src="assets/images/user/avatar-1.jpg" alt="Generic placeholder image">
										<div class="media-body">
											<p><strong>John Doe</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>5 min</span></p>
											<p>New ticket Added</p>
										</div>
									</div>
								</li>
								<li class="n-title">
									<p class="m-b-0">EARLIER</p>
								</li>
								<li class="notification">
									<div class="media">
										<img class="img-radius" src="assets/images/user/avatar-2.jpg" alt="Generic placeholder image">
										<div class="media-body">
											<p><strong>Joseph William</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>10 min</span></p>
											<p>Prchace New Theme and make payment</p>
										</div>
									</div>
								</li>
								<li class="notification">
									<div class="media">
										<img class="img-radius" src="assets/images/user/avatar-1.jpg" alt="Generic placeholder image">
										<div class="media-body">
											<p><strong>Sara Soudein</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>12 min</span></p>
											<p>currently login</p>
										</div>
									</div>
								</li>
								<li class="notification">
									<div class="media">
										<img class="img-radius" src="assets/images/user/avatar-2.jpg" alt="Generic placeholder image">
										<div class="media-body">
											<p><strong>Joseph William</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>30 min</span></p>
											<p>Prchace New Theme and make payment</p>
										</div>
									</div>
								</li>
							</ul>
							<div class="noti-footer">
								<a href="#!">show all</a>
							</div>
						</div>
					</div>
				</li>
				<li>
					<div class="dropdown drp-user">
						<!-- <a href="#" class="dropdown-toggle" data-toggle="dropdown">
							<i class="feather icon-user"></i>
						</a> -->
						<div class="dropdown-menu dropdown-menu-right profile-notification">
							<div class="pro-head">
								<img src="assets/images/user/avatar-1.jpg" class="img-radius" alt="User-Profile-Image">
								<span>John Doe</span>
								<a href="auth-signin.html" class="dud-logout" title="Logout">
									<i class="feather icon-log-out"></i>
								</a>
							</div>
							<ul class="pro-body">
								<li><a href="user-profile.html" class="dropdown-item"><i class="feather icon-user"></i> Profile</a></li>
								<li><a href="email_inbox.html" class="dropdown-item"><i class="feather icon-mail"></i> My Messages</a></li>
								<li><a href="auth-signin.html" class="dropdown-item"><i class="feather icon-lock"></i> Lock Screen</a></li>
							</ul>
						</div>
					</div>
				</li>
			</ul>
		</div>
		
	
</header>
	<!-- [ Header ] end -->
	
	

<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <!-- <h5 class="m-b-10">Sample Page</h5> -->
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('shipment')}}">Shipment</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <!-- [ Main Content ] start -->
        <div class="row">
            <!-- [ sample-page ] start -->
            <!-- <div class="col-sm-12">
                <div class="card">

                    <div class="card-header">
                        <h5>Hello card</h5>
                        <div class="card-header-right">
                            <div class="btn-group card-option">
                                <button type="button" class="btn dropdown-toggle btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="feather icon-more-horizontal"></i>
                                </button>
                                <ul class="list-unstyled card-option dropdown-menu dropdown-menu-right">
                                    <li class="dropdown-item full-card"><a href="#!"><span><i class="feather icon-maximize"></i> maximize</span><span style="display:none"><i class="feather icon-minimize"></i> Restore</span></a></li>
                                    <li class="dropdown-item minimize-card"><a href="#!"><span><i class="feather icon-minus"></i> collapse</span><span style="display:none"><i class="feather icon-plus"></i> expand</span></a></li>
                                    <li class="dropdown-item reload-card"><a href="#!"><i class="feather icon-refresh-cw"></i> reload</a></li>
                                    <li class="dropdown-item close-card"><a href="#!"><i class="feather icon-trash"></i> remove</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                            aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui
                            officia deserunt mollit anim id est laborum."
                        </p>
                    </div>
                </div>
            </div> -->
            <!-- [ sample-page ] end -->

            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Shipment Component</h5>
                    </div>


                    @if(session()->has('data'))
                         <div class="alert alert-success alert-dismissible fade show" role="alert">
							<strong>{{session()->get('data')}}</strong>
							<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
						</div>
                        @endif
                    @if(session()->has('message'))
                         <div class="alert alert-success alert-dismissible fade show" role="alert">
							<strong>{{session()->get('message')}}</strong>
							<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
						</div>
                        @endif
                 

                    <div class="card-body">
                        <form method="POST" action="{{ url('tacking_upload') }}"  >
                            @csrf
                            <div class=" ">
 
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Email">TrackingID</label>
                                            <input style="width:" name="trackid" type="text" class="form-control"  id="randomInput"  aria-describedby="emailHelp" value="" readonly>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Email">Main Item</label>
                                            <input style="width:" name="item" type="text" class="form-control"    aria-describedby="emailHelp" value="" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Email">Original Port</label>
                                            <input style="width:" name="port1" type="text" class="form-control" id="Email" aria-describedby="emailHelp" value="" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Email">Current Location</label>
                                            <input style="width:" name="clocation" type="text" class="form-control" id="Email" aria-describedby="emailHelp" value="" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Email">Destination Port</label>
                                            <input style="width:" name="port2" type="text" class="form-control" id="Email" aria-describedby="emailHelp" value="" required>
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                     <label class="floating-label" for="Email">Transport Mode</label>
                                            <input style="width:" name="transport" type="text" class="form-control" id="Email" aria-describedby="emailHelp" value="" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Text">Pieces</label>
                                            <input type="number" name="pieces" class="form-control" id="Text" placeholder="123" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Text">Weight</label>
                                            <input type="text" name="Weight" class="form-control" id="Text" placeholder="Kg" required>
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Text">Delivery Rrequired By - Date</label>
                                    <input type="date" name="fdate" class="form-control" id="Text" placeholder="" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Text">Delivery Rrequired By - Time</label>
                                     <input type="time" name="ftime" class="form-control" id="Text" placeholder="" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Text">Estimated Delivery - Date</label>
                                    <input type="date" name="sdate" class="form-control" id="Text" placeholder="" required>
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="Text"> Estimated Delivery - Time</label>
                                            <input type="time" name="stime" class="form-control" id="Text" placeholder="" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label for="status">Status</label>
                                        <select class="form-control" name="status" id="" required>
                                            <option>PICKED UP TO DESTINATION</option>
                                            <option>ARRIVED AT DESTINATION</option>
                                            <option>DELIVERED</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                    <label class="floating-label" for="password">Message</label>
                                            <textarea name="message" class="form-control" id="password" placeholder="textarea" required></textarea>
                                    </div>
                                </div>
                               </div>
                                    <div class=" col-sm-12">
                                
                                           
                                        </div>
                                        <button type="submit" style="background-color: rgb(0, 199, 133);" class="btn  btn-primary">Submit</button>

                                    </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>



            <script>
                window.onload = function() {
                setRandomValue();
                };

                function generateRandomAlphanumeric() {
                var length = 5;
                var charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
                var result = "";
                for (var i = 0; i < length; i++) {
                    result += charset.charAt(Math.floor(Math.random() * charset.length));
                }
                return result;
                }

                function setRandomValue() {
                var randomValue = generateRandomAlphanumeric();
                document.getElementById("randomInput").value = randomValue;
                }
            </script>

            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Tracking Table</h5>
                        <span class="d-block m-t-5"> Manage Trackers</span>
                    </div>
                    <div class="card-body table-border-style">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <!-- <th>#</th> -->
                                        <th>TrackingID</th>
                                        <th>Main Item</th>
                                        <th>Original Port</th>
                                        <th>Destination Port</th>
                                        <th>Medium</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($data as $data)
                                    <tr>
                                        <td class="" style="color:red;">{{$data->trackid}}</td>
                                        <td>{{$data->item}}</td>
                                        <td>{{$data->port1}}</td>
                                        <td>{{$data->port2}}</td>
                                        <td>{{$data->transport}}</td>
                                        <td>{{$data->status}}</td>
                                        <!-- <td><img style="width:50%;" src="images/{{$data->image}}" class="img-fluid ${3|rounded-top,rounded-right,rounded-bottom,rounded-left,rounded-circle,|}" alt=""></td> -->
                                        <td><a name="" id="" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this?')" href="{{url('del_tracker',$data->id)}}" role="button"><i class="fa fa-trash" aria-hidden="true"></i></a> </td>
                                        <td><a name="" id="" class="btn btn-primary" href="{{url('edit_tracker',$data->id)}}" role="button"><i class="fa fa-edit" aria-hidden="true"></i></a> </td>
                                        <td><a name="" id="" class="btn btn-primary" href="{{url('pdf',$data->id)}}" role="button"><i class="fa fa-upload" aria-hidden="true"></i></a> </td>
                                    </tr>
                                   @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>




        </div>
        <!-- [ Main Content ] end -->
    </div>
</div>
<!-- [ Main Content ] end -->
    <!-- Warning Section start -->

    <!-- Warning Section Ends -->

    <!-- Required Js -->
    <script src="admin/dist/assets/js/vendor-all.min.js"></script>
    <script src="admin/dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="admin/dist/assets/js/pcoded.min.js"></script>



</body>

</html>
