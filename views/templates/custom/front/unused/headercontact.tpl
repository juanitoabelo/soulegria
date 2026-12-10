{strip}
<!doctype html>
<html class="no-js" lang="en-us">
	<head>
		<!-- Meta tags -->
		<meta charset="utf-8" />
		<meta http-equiv="x-ua-compatible" content="ie=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes, shrink-to-fit=no" />
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<base href="/" />
    <!-- DNS-prefetch -->
    <meta http-equiv="x-dns-prefetch-control" content="on" />
    <link href="//www.google.com" rel="dns-prefetch prefetch" />
		<link href="//www.googletagmanager.com" rel="dns-prefetch" />
    <link href="//fonts.googleapis.com" rel="dns-prefetch" as="style" />
    <link href="//use.fontawesome.com" rel="dns-prefetch" as="style" />
    <link href="//schema.org" rel="dns-prefetch" />
    <!-- Titles, meta descrip's, & meta keywords edited in /controllers/pages/*controller.class.php -->
		<title>{$title_append}</title>
		{if $meta_desc != ''}<meta name="description" content="{$meta_desc}" />{/if}
    {if $meta_key != ''}<meta name="keywords" content="{$meta_key}" />{/if}
    <!-- Page canonical -->
		{$canonical}
    <!-- Google search console/webmaster tools key
    **key (edited in /config/dev/headerfooter.inc.php)** -->
    {$GoogleSearchConsoleKey}
		<!-- Favicons (place favicons in the root html directory) -->
		<link rel="icon" id="favicon" type="image/x-icon" href="favicon.ico" />
		<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png" />
		<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" />
		<link rel="apple-touch-icon" type="image/png" sizes="180x180" href="/apple-touch-icon.png" />
		<link rel="icon" type="image/png" sizes="192x192"  href="/android-chrome-192x192.png" />
		<link rel="icon" type="image/png" sizes="384x384"  href="/android-chrome-384x384.png" />
		<meta name="msapplication-TileImage" content="/mstile-150x150.png" />
    <meta name="msapplication-TileColor" content="#ffffff" />
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5" />
    <link rel="manifest" href="/site.webmanifest" />
    <meta name="theme-color" content="#ffffff" />

    <!-- Preload js files -->
    <link rel="preload" href="/assets/js/vendor.bundle.head.js" as="script" />
    <link rel="preload" href="/assets/js/vendor.bundle.footer.js" as="script" />
    <link rel="preload" href="/assets/js/custom.js" as="script" />

    <!-- Linked css -->
    <link media="all" rel="preload stylesheet" href="/assets/css/vendor.bundle.css" as="style" />
    <link media="all" rel="preload stylesheet" href="/assets/css/global.min.css" as="style" />
    <link media="all" rel="preload stylesheet" href="/assets/css/custom.min.css" as="style" />
    <link media="screen and (min-width:576px) and (max-width:767.98px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.sm.576.css" as="style" />
    <link media="screen and (min-width:768px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.md.768.css" as="style" />
    <link media="screen and (min-width:992px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.lg.992.css" as="style" />
    <link media="screen and (min-width:1200px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.xl.1200.css" as="style" />
    <!-- Page template css -->
		<link rel="preload stylesheet" href="/assets/css/pages/contact.min.css" as="style" />
		
    <!-- System tools css parameters (from admin area) -->
    <style type="text/css">
    {$ycss}
    </style>

    <!-- System tools script parameters (from admin area) -->
    {$ypixel}
    <!-- Linked javascript -->
    <script type="text/javascript" src="/assets/js/vendor.bundle.head.js"></script>
    <!-- Structured data markup (for all pages) -->
    {$ScriptSchemaContact}
    <!-- Google analytics/global site tag
    **script (defined in config/clientconstants.inc.php)**
    **tracking id (edited in /config/dev/headerfooter.inc.php)** -->
    {$GATrackingScript}
	</head>

  <body class="">
    <div id="main-container">

      <!-- Main Header -->
      <header class="fixed" itemscope="" itemtype="https://schema.org/WPHeader">
        <meta itemprop="name" content="{$CompanyName} Contact Page Header" />

        <!-- Header Top -->
        <div id="header-top">
          <div class="container">
            <div class="row align-items-center">

              <!-- Col left -->
              <div class="col-12 col-lg-9 left">
                <div class="widget widget-contact">
                  <ul>
                    <!-- company name - slogan -->
                    <li class="company">
                      <span>{$CompanyName}</span>
											<i class="slogan show_768 shows_992_inlineblock">{$CompanySlogan}</i>
                    </li>
										{*
                    <!-- contact info -->
                    <li class="email">
                      <a href="#contactModal" data-toggle="modal">
											<i class="fal fa-paper-plane shows_992_inlineblock"></i> Contact Us
											<span class="show_576_inline show_768_inline">/Get Help</span></a>
                    </li>
										*}
                    <li class="phone">
                      <a href="tel:{$CompanyPhoneLink}" title="Call {$CompanyName} Today">
											<i class="fal fa-phone shows_992_inlineblock"></i> {$CompanyPhone}</a>
                    </li>
                  </ul>
                </div>
              </div><!-- /col left -->

              <!-- Col right -->
              <div class="col-12 col-lg-3 right">
                <!-- Social Media Icons -->
                <div class="widget widget-social">

									<!-- Social Dropdown Button -->
									<div class="dropdown shows_992">
										<a class="dropdown-toggle" id="dropdownMenuLink" href="javascript:void(0)" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Follow Us</a>
										<div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
											<!-- facebook -->
											{if $SocMedFacebookFull != ''}<a class="facebook dropdown-item" href="{$SocMedFacebookFull}" rel="nofollow" target="_blank">
											<i class="fab fa-facebook-f"></i> Facebook</a>{/if}
											<!-- twitter -->
											{if $SocMedTwitterFull != ''}<a class="twitter dropdown-item" href="{$SocMedTwitterFull}" rel="nofollow" target="_blank">
											<i class="fab fa-twitter"></i> Twitter</a>{/if}
											<!-- instagram -->
											{if $SocMedInstagram != ''}<a class="instagram dropdown-item" href="{$SocMedInstagram}" rel="nofollow" target="_blank">
											<i class="fab fa-instagram"></i> Instagram</a>{/if}
											<!-- pinterest -->
											{if $SocMedPinterest != ''}<a class="pinterest dropdown-item" href="{$SocMedPinterest}" rel="nofollow" target="_blank">
											<i class="fab fa-pinterest-p"></i> Pinterest</a>{/if}
											<!-- youtube -->
											{if $SocMedYouTube != ''}<a class="youtube dropdown-item" href="{$SocMedYouTube}" rel="nofollow" target="_blank">
											<i class="fab fa-youtube"></i> YouTube</a>{/if}
											<!-- linkedin -->
											{if $SocMedLinkedin != ''}<a class="linkedin dropdown-item" href="{$SocMedLinkedin}" rel="nofollow" target="_blank">
											<i class="fab fa-linkedin-in"></i> Linkedin</a>{/if}
										</div><!-- /.dropdown-menu -->
									</div><!-- /.dropdown -->

                </div><!-- /.widget-social -->
              </div><!-- /col right -->

            </div><!-- /row -->
          </div><!-- /container -->
        </div><!-- /header top -->

				{*
        <!-- Header Bottom -->
        <div id="header">
          <div class="container">
            <div class="row align-items-center">

              <!-- column left -->
              <div class="col-6 col-sm-5 col-md-4 col-lg-3 left">
                <!-- Logo -->
                <div id="logo">
                  <a href="/">

                  <!-- edited in config/dev/pagedatadev.inc.php -->
                  <img class="header_logo lazyload" src="{$CompanyBannerColorSVG}" data-src="{$CompanyBannerColorSVG}" alt="{$CompanyLogoAlt}" />
                  <img class="sticky_header_logo lazyload" src="{$CompanyBoxLogoSVG}" data-src="{$CompanyBoxLogoSVG}" alt="{$CompanyLogoAlt}" />
                  </a>
                </div>

                <!-- contact (sticky) -->
                <a class="sticky_contact" href="#contactModal" data-toggle="modal" title="Contact Us">
									<i class="fal fa-paper-plane"></i> Contact<span class="shows_768_inline">/Get Help</span>
								</a>
              </div><!-- /col 6 -->

              <!-- column right -->
              <div class="col-6 col-sm-7 col-md-8 col-lg-9 right">
                <!-- call phone (sticky) -->
                <a class="sticky_phone" href="tel:{$CompanyPhoneLink}" title="Call {$CompanyName} Today">
									<i class="fas fa-mobile-alt"></i><span class="shows_480_inline"> {$CompanyPhone}</span>
									<span class="hides_480"> Call Us</span>
								</a>

                <!-- main navigation -->
                {include file="/custom/front/menu.tpl"}
              </div><!-- /col 9 -->

            </div><!-- /row -->
          </div><!-- /container -->
        </div><!-- /header bottom -->
				*}

      </header><!-- /main header -->
{/strip}