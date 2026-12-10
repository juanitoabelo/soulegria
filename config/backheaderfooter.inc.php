<?php

// **Really NO NEED to Edit/Modify This File During Install/Development.** This is css and javascript for header/footer of back-end admin pages. //

//////////////////// BACKHEADER - BACKFOOTER DATA \\\\\\\\\\\\\\\\\\\\

// ======== backheader css ======== //
define('BACK_HEADER_CSS','
    <!-- Font CSS Stylesheets-->
    <link type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i|Volkhov:400,400i" rel="stylesheet">
    <!-- Critical CSS -->
    <link type="text/css" href="'.THEFULLURL.'rfcss/main-min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="'.THEFULLURL.'rfcss/normalize.css" rel="preload stylesheet" as="style" />
    <!-- Plugins CSS -->
    <link type="text/css" href="'.THEFULLURL.'rfcss/litetooltip.min.css" media="all" rel="preload stylesheet" as="style" />
    <!-- Vendor CSS -->
    <link type="text/css" href="'.THEFULLURL.'rfcss/bootstrapc7.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="preload stylesheet" as="style" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous" />
    <!-- Custom CSS *DO NOT REMOVE* -->
    <link type="text/css" href="'.THEFULLURL.'rf-assets/css/vendor.min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="'.THEFULLURL.'rf-assets/css/elephant.min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="'.THEFULLURL.'rf-assets/css/application.min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="'.THEFULLURL.'rf-assets/css/demo.min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="'.THEFULLURL.'css/theme.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="'.THEFULLURL.'rf-assets/css/profile.min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="'.THEFULLURL.'rfcss/rf.custom.admin.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="'.THEFULLURL.'rfcss/shortcodes-min.css" rel="preload stylesheet" as="style" />
'); // {$BackHeaderCSS}

// ======== backheader javascript ======== //
define('BACK_HEADER_JAVASCRIPT','
    <!--Javascript-->
    <script type="text/javascript" src="'.THEFULLURL.'rf-assets/js/vendor.min.js"></script><!-- For the sake of Litetooltip & TinyMCE, *DO NOT MOVE* -->
    <script type="text/javascript" src="'.THEFULLURL.'js/yunk_jsall_v6.js"></script>
    <script type="text/javascript" src="'.THEFULLURL.'js/tiny_mce/tinymce.min.js"></script>
    <script type="text/javascript" src="'.THEFULLURL.'js/tiny_mce/jquery.tinymce.min.js"></script>
    <!-- FontAwesome CDN New (v5.0) 
    <script defer src="https://use.fontawesome.com/releases/v5.0.6/js/all.js"></script>
    <!-- FontAwesome CDN Transition (enables functionality of old references) 
    <script defer src="https://use.fontawesome.com/releases/v4.7.0/js/v4-shims.js"></script>
    -->
    <script src="//use.fontawesome.com/3effd3ce4e.js"></script>
    <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
    <script type="text/javascript" src="'.THEFULLURL.'rfjs/yunk_globaljs.php?t=930285cd3af7a516c62755d666ae1358"></script>
    <script type="text/javascript" src="'.THEFULLURL.'rfjs/jquery.imgareaselect.min.js"></script>
    <script type="text/javascript" src="'.THEFULLURL.'rfjs/SimpleAjaxUploader.js"></script>
    <script type="text/javascript" src="'.THEFULLURL.'rfjs/noty/packaged/jquery.noty.packaged.min.js"></script>
'); // {$BackHeaderJavascript}

// ======== backfooter javascript ======== //
define('BACK_FOOTER_JAVASCRIPT','
    <!-- Javascript -->
    <script type="text/javascript" src="'.THEFULLURL.'rf-assets/js/elephant.min.js"></script>
    <script type="text/javascript" src="'.THEFULLURL.'rf-assets/js/application.min.js"></script>
    <script type="text/javascript" src="'.THEFULLURL.'rf-assets/js/demo.min.js"></script>
    <!-- 
    <script type="text/javascript" src="'.THEFULLURL.'rfjs/sorttable.js"></script>
    -->
    <script type="text/javascript" src="'.THEFULLURL.'rf-assets/js/profile.min.js"></script>
'); // {$BackFooterJavascript}

?>