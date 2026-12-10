<?php

////////////////// HEADER/FOOTER DATA \\\\\\\\\\\\\\\\\\
// Here you will place css links, javascript links, and other meta data used in header & footer files.
// **FYI, Don't Edit/Modify Constant Keys that are ALL_CAPS_WITH_UNDERSCORES**

///////////////////// \\\\\\\\\\\\\\\\\\\\\
//**FOUND IN THE HEADER FILES**\\
///////////////////// \\\\\\\\\\\\\\\\\\\\\

define('RFC_DNS_PREFETCH','

'); // {$DNSPrefetch}

$system = Yunk::getModel('SystemData');
$company = Yunk::getModel('CompanyData');

$companyDetails = $company->getInfoAll(1);

$gVerify = html_entity_decode($companyDetails['GoogleVerification']);

define('RFC_GOOGLE_SEARCH_CONSOLE_KEY',$gVerify); // {$GoogleSearchConsoleKey}

///////////////////// \\\\\\\\\\\\\\\\\\\\\
//**FOUND IN THE FOOTER FILES**\\
///////////////////// \\\\\\\\\\\\\\\\\\\\\

define('RFC_GOOGLE_ANALYTICS_TRACKING_ID',$companyDetails['AnalyticsID']); // {$GATrackingID} *Full script is in /config/clientconstants.inc.php*
define('RFC_GOOGLE_ANALYTICS_API_ID',$companyDetails['AnalyticsAPIID']);
define('RFC_FACEBOOK_PIXEL_ID',$companyDetails['FacebookPixel']); // {$FBPixelID} *Full script is in /config/clientconstants.inc.php*
define('RFC_GOOGLE_BADGE',''); // {$GoogleBadge} **REMOVE - this is depricated.

define('BODY_LITETOOLTIP_JAVASCRIPT','
<script type="text/javascript" src="/rfjs/litetooltip.min.js"></script>
<script type="text/javascript">
  $("i").LiteTooltip();
</script>
'); // {$BodyLitetooltipJS}


////////////////// FRONT PAGE HEADER/FOOTER \\\\\\\\\\\\\\\\\\

// ======== HEADER FRONT CSS ======== //
define('RFC_HEADER_FRONT_CSS','

'); // {$HeaderFrontCSS}

// ======== HEADER FRONT JAVASCRIPT ======== //
define('RFC_HEADER_FRONT_JAVASCRIPT','

'); // {$HeaderFrontJavascript}

// ======== FOOTER FRONT JAVASCRIPT ======== //
define('RFC_FOOTER_FRONT_JAVASCRIPT','

'); // {$FooterFrontJavascript}


////////////////// HEADER/FOOTER \\\\\\\\\\\\\\\\\\

// ======== HEADER CSS ======== //
define('RFC_HEADER_CSS','

'); // {$HeaderCSS}

// ======== HEADER JAVASCRIPT ======== //
define('RFC_HEADER_JAVASCRIPT','

'); // {$HeaderJavascript}

// ======== FOOTER JAVASCRIPT ======== //
define('RFC_FOOTER_JAVASCRIPT','

'); // {$FooterJavascript}


////////////////// LISTING HEADER/FOOTER \\\\\\\\\\\\\\\\\\

// ======== HEADER LISTING CSS ======== //
define('RFC_HEADER_LISTING_CSS','
    <!-- Critical CSS -->
    <link type="text/css" href="/rfcss/main-min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/rfcss/normalize.css" rel="preload stylesheet" as="style" />
    
    <!-- Icon Fonts CSS -->
    <link type="text/css" href="/rfcss/knight-iconfont.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/rfcss/font-awesome.min.css" rel="preload stylesheet" as="style" />
    
    <!-- Vendor CSS -->
    <link type="text/css" href="/rfcss/bootstrap.min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/rfcss/reset.css" rel="preload stylesheet" as="style" />
    
    <!-- Plugins CSS -->
    <link type="text/css" href="/rfcss/litetooltip.min.css" media="all" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/rfcss/jquery.fs.shifter.css" rel="preload stylesheet" as="style" />
    
    <!-- Theme CSS -->
    <link type="text/css" href="/rfcss/main.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/rfcss/shortcodes.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/rfcss/custom-bg.css" rel="preload stylesheet" as="style" />
    
    <!-- Red Frog SEO Custom CSS *DO NOT REMOVE* -->
    <link type="text/css" href="/rfcss/profile.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/rfcss/rf.custom.min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/rfcss/rf.custom.responsive.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/rfcss/shortcodes-min.css" rel="preload stylesheet" as="style" />
'); // {$HeaderListingCSS}

// ======== HEADER LISTING JAVASCRIPT ======== //
define('RFC_HEADER_LISTING_JAVASCRIPT','
    <!-- Javascript -->
    <script type="text/javascript" src="/rf-assets/js/vendor.min.js"></script><!-- For the sake of Litetooltip *DO NOT MOVE* -->
    <script src="https://code.jquery.com/jquery-1.12.3.min.js" integrity="sha256-aaODHAgvwQW1bFOGXMeX+pC4PZIPsvn2h1sArYOhgXQ=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="/rfjs/vendor/modernizr-2.6.2.min.js"></script>
    <!--Google Scripts-->
    <script src="https://apis.google.com/js/platform.js" async="" defer=""></script>
    <script src="https://www.google.com/recaptcha/api.js"></script>
'); // {$HeaderListingJavascript}

// ======== FOOTER LISTING JAVASCRIPT ======== //
define('RFC_FOOTER_LISTING_JAVASCRIPT','
    <!-- JS for auto date functionality -->
    <script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-59a6428f14e74fc9"></script>
    <script type="text/javascript" src="/rfjs/vendor/jquery.min.js"></script>
    <script type="text/javascript" src="/rfjs/mediaelement-and-player.min.js"></script>
    <script type="text/javascript" src="/rfjs/jquery.countdown.plugin.min.js"></script>
    <script type="text/javascript" src="/rfjs/imagesloaded.pkgd.min.js"></script>
    <script type="text/javascript" src="/rfjs/jquery.countdown.min.js"></script>
    <script type="text/javascript" src="/rf-assets/js/jquery.usmap.js"></script>
    <script type="text/javascript" src="/rfjs/jquery.fs.shifter.min.js"></script>
    <script type="text/javascript" src="/rfjs/jquery.stellar.min.js"></script>
    <script type="text/javascript" src="/rfjs/owl.carousel.min.js"></script>
    <script type="text/javascript" src="/rfjs/jquery.nav.js"></script>
    <script type="text/javascript" src="/rfjs/wow.min.js"></script>
    <script type="text/javascript" src="/rfjs/raphael.js"></script>
    <script type="text/javascript" src="/rfjs/video.js"></script>
    <script type="text/javascript" src="/rfjs/main.js"></script>
'); // {$FooterListingJavascript}


////////////////// LOGIN HEADER/FOOTER \\\\\\\\\\\\\\\\\\

// ======== HEADER LOGIN CSS ======== //
define('RFC_HEADER_LOGIN_CSS','

'); // {$HeaderLoginCSS}

// ======== HEADER LOGIN JAVASCRIPT ======== //
define('RFC_HEADER_LOGIN_JAVASCRIPT','

'); // {$HeaderLoginJavascript}

// ======== FOOTER LOGIN JAVASCRIPT ======== //
define('RFC_FOOTER_LOGIN_JAVASCRIPT','

'); // {$FooterLoginJavascript}

?>
