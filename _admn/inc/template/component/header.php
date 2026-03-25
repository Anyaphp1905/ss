
<!DOCTYPE html>
<html lang="en">
<head>
    <!--
        ===
        Many Thank.

        Charisma v2.0.0

        Copyright 2012-2014 Muhammad Usman
        Licensed under the Apache License v2.0
        http://www.apache.org/licenses/LICENSE-2.0

        http://usman.it
        http://twitter.com/halalit_usman
        ===
    -->
    <meta charset="utf-8">
    <title>CONTENT MANAGEMENT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- The styles -->
   
     <link href='<?php echo $path; ?>bower_components/bootstrap/dist/css/bootstrap.min.css' rel='stylesheet'>

    <link href="<?php echo $path; ?>css/charisma-app.css" rel="stylesheet">
    <link href='<?php echo $path; ?>bower_components/fullcalendar/dist/fullcalendar.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>bower_components/fullcalendar/dist/fullcalendar.print.css' rel='stylesheet' media='print'>
    <link href='<?php echo $path; ?>bower_components/chosen/chosen.min.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>bower_components/colorbox/example3/colorbox.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>bower_components/responsive-tables/responsive-tables.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>bower_components/bootstrap-tour/build/css/bootstrap-tour.min.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>css/jquery.noty.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>css/noty_theme_default.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>css/elfinder.min.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>css/elfinder.theme.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>css/jquery.iphone.toggle.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>css/uploadify.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>css/animate.min.css' rel='stylesheet'>
    <link href='<?php echo $path; ?>css/custom.css' rel='stylesheet'>
    <!-- jQuery -->
    <script src="<?php echo $path; ?>bower_components/jquery/jquery.min.js"></script>
    <script src="<?php echo $path; ?>js/ckeditor.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.js"></script>

    <!-- The HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
    <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->

    <!-- The fav icon -->
    <link rel="shortcut icon" href="img/favicon.ico">

</head>

<body>
<?php if (!isset($no_visible_elements) || !$no_visible_elements) { ?>
    <!-- topbar starts -->
    <div class="navbar navbar-default" role="navigation">

        <div class="navbar-inner">
            <button type="button" class="navbar-toggle pull-left animated flip">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="<?php echo $path; ?>index.php"> 
                <span>CONTENT MANAGEMENT</span></a>

            <!-- user dropdown starts -->
            <div class="btn-group pull-right">
                <button class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <i class="glyphicon glyphicon-user"></i><span class="hidden-sm hidden-xs"> 
                        <?php 
                        if(isset($_SESSION["s_user_username"])){ 
                            echo $_SESSION["s_user_username"]; 
                        }

                            ?></span>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                   
                    <li class="divider"></li>
                    <li><a href="<?php echo $path; ?>inc/logout-script.php">Logout</a></li>
                </ul>
            </div>
            <!-- user dropdown ends -->
      </div>
    </div>
    <!-- topbar ends -->
<?php } ?>
<div class="ch-container">
    <div class="row">
        <?php if (!isset($no_visible_elements) || !$no_visible_elements) { ?>

        <!-- left menu starts -->
        <?php include "navleft.php";?>
        <!-- left menu ends -->

        <div id="content" class="col-lg-10 col-sm-10">
            <!-- content starts -->
            <?php } ?>
