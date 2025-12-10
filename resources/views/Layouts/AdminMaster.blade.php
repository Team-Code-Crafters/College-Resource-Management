<!DOCTYPE html>
<html lang="en">
@if(!session()->has('loginid'))
    <script>
        window.location.href = "{{ route('loginadmin') }}";
    </script>
@endif

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title> Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="layout" content="main"/>
    
    <script type="text/javascript" src="http://www.google.com/jsapi"></script>

    <script src="{{asset('Admin/js/jquery/jquery-1.8.2.min.js')}}" type="text/javascript" ></script>
    <link href="{{asset('Admin/css/customize-template.css')}}" type="text/css" media="screen, projection" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
    </style>
</head>
    <body>
        <div class="navbar navbar-fixed-top">
            <div class="navbar-inner">
                <div class="container">
                    <button class="btn btn-navbar" data-toggle="collapse" data-target="#app-nav-top-bar">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a href="dashboard.html" class="brand"><i class="icon-leaf"></i></a>
                    <div id="app-nav-top-bar" class="nav-collapse">
                        <ul class="nav">
                            
                                <!-- <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b class="caret hidden-phone"></b>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="dashboard.html">Dashboard</a>
                                        </li>
                                        <li>
                                            <a href="form.html">Form</a>
                                        </li>
                                        <li>
                                            <a href="custom-view.html">Custom View</a>
                                        </li>
                                        <li>
                                            <a href="login.html">Login Page</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                        <b class="caret hidden-phone"></b>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="demo-horizontal-nav.html">Horizontal</a>
                                        </li>
                                        <li>
                                            <a href="demo-horizontal-fixed-nav.html">Horizontal Fixed</a>
                                        </li>
                                        <li>
                                            <a href="demo-vertical-nav.html">Vertical</a>
                                        </li>
                                        <li>
                                            <a href="demo-vertical-fixed-nav.html">Vertical Fixed</a>
                                        </li>
                                    </ul>
                                </li> -->
                            
                        </ul>
                        <ul class="nav pull-right">
                            <li>
                            <a class="dropdown-item" href="{{route('logout')}}">Logout</a>
                            </li>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div id="body-container">
            <div id="body-content">
                
                    <div class="body-nav body-nav-horizontal body-nav-fixed">
                        <div class="container">
                            <ul>
                                <li>
                                    <a href="{{route('adminhome')}}">
                                        <i class="icon-home icon-large"></i>Dashboard 
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('categoryview')}}">
                                        <i class="icon-calendar icon-large"></i>Category
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('viewresource')}}">
                                        <i class="icon-map-marker icon-large"></i> Resources
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('viewcustomer')}}">
                                        <i class="icon-tasks icon-large"></i> Customer 
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('bookingdetails')}}">
                                        <i class="icon-list-alt icon-large"></i> booking list
                                    </a>
                                </li>
                                
                                 <!-- <li>
                                     <a href="{{route('bookingreport')}}">
                                        <i class="icon-bar-chart icon-large"></i> chart
                                    </a>
                                </li> -->
                                <li>
                                     <a href="{{route('datewisereport')}}">
                                        <i class="icon-dashboard icon-large"></i>Report
                                    </a>
                                </li>
                                
     
                                <!-- <li>
                                    <a href="#">
                                        <i class="icon-cogs icon-large"></i> settings
                                    </a>
                                </li>  -->
                            </ul>
                        </div>
                    </div>
                    <section class="nav nav-page">
        <div class="container">
            <div class="row">
                <div class="span7">
                    <header class="page-header">
                        <h3>Dashboard Demo<br/>
                            <small>Additional Bootstrap Components</small>
                        </h3>
                    </header>
                </div>
                <div class="page-nav-options">
                    <div class="span9">
                        <ul class="nav nav-pills">
                            <li>
                                <!-- <a href=""><i class="icon-home icon-large"></i></a> -->
                            </li>
                        </ul>
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <!-- <a href="#"><i class="icon-home"></i>Home</a> -->
                            </li>
                            <!-- <li><a href="{{route('bookingdetails')}}">Booking</a></li> -->
                            <!-- <li><a href="#">Admin</a></li> -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
                
                @yield('content')
        

      
    

            </div>
        </div>

        <!-- <div id="spinner" class="spinner" style="display:none;">
            Loading&hellip;
        </div> -->

        <footer class="application-footer">
            <div class="container">
                <p>Application Footer</p>
                <div class="disclaimer">
                    <p>This is an example disclaimer. All right reserved.</p>
                    <p>Copyright © keaplogik 2011-2012</p>
                </div>
            </div>
        </footer>
        
        <script src="{{asset('Admin/js/bootstrap/bootstrap-transition.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-alert.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-modal.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-dropdown.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-scrollspy.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-tab.js')}}" type="text/javascript "></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-tooltip.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-popover.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-button.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-collapse.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-carousel.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-typeahead.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-affix.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/bootstrap/bootstrap-datepicker.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/jquery/jquery-tablesorter.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/jquery/jquery-chosen.js')}}" type="text/javascript" ></script>
        <script src="{{asset('Admin/js/jquery/virtual-tour.js')}}" type="text/javascript" ></script>
        <script type="text/javascript">
        $(function() {
            $('#sample-table').tablesorter();
            $('#datepicker').datepicker();
            $(".chosen").chosen();
        });
    </script>

	</body>
</html>