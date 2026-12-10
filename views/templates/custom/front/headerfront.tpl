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
    <link href="//s7.addthis.com" rel="dns-prefetch" as="script" />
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
    <link rel="preload stylesheet" href="/assets/css/vendor.bundle.css" as="style" />
    <link rel="preload stylesheet" href="/assets/css/global.min.css" as="style" />
    <link rel="preload stylesheet" href="/assets/css/custom.min.css" as="style" />

    <!-- System tools css parameters (from admin area) -->
    <style type="text/css">
    {$ycss}
    </style>
    <!---------------------------------------------------------------------
    Inline CSS (edited in /config/dev/pagedatadev.inc.php)
    --------------------------------------------------------------------->
    <style type="text/css">
    {$HomePageCSS}
    {$FoundationPageCSS}
    {$ArticlePageCSS}
    {$GeoCatPageCSS}
    {$TopicPageCSS}
    {$SubTopicPageCSS}
    {$AuthorPageCSS}
    {$FeedPageCSS}
    {$GlossaryPageCSS}
    </style>
    <!-- System tools script parameters (from admin area) -->
    {$ypixel}
    <!-- Linked javascript -->
    <script type="text/javascript" src="/assets/js/vendor.bundle.head.js"></script>
    <!--------------------------------------------------
    Structured data markup (for all pages)
    -------------------------------------------------->
    {$ScriptSchemaGKG}
    {$ScriptSchemaHome}{$ScriptOGHome}{$ScriptTWCardHome}
    {$ScriptSchemaPages}{$ScriptOGPages}{$ScriptTWCardPages}
    {$ScriptSchemaArticle}{$ScriptOGArticle}{$ScriptTWCardArticle}
    {$ScriptSchemaGeoCat}{$ScriptOGGeoCat}{$ScriptTWCardGeoCat}
    {$ScriptSchemaTopicGroup}{$ScriptOGTopicGroup}{$ScriptTWCardTopicGroup}
    {$ScriptSchemaTopic}{$ScriptOGTopic}{$ScriptTWCardTopic}
    {$ScriptOGFeed}{$ScriptTWCardFeed}
    {$ScriptSchemaGlossary}
    <!-- Google analytics/global site tag
    **script (defined in config/clientconstants.inc.php)**
    **tracking id (edited in /config/dev/headerfooter.inc.php)** -->
    {$GATrackingScript}
	</head>

  <body class="">
    <div id="main-container">

      <!-- Main Header -->
      <header itemscope="" itemtype="https://schema.org/WPHeader">
        <meta itemprop="name" content="{$CompanyName} Site Header" />

        <!-- Header Top -->
        <div id="header-top">
          <div class="container">
            <div class="row">
              <!-- Col 8 -->
              <div class="col-md-12 col-lg-8">
                <div class="widget widget-contact">
                  <ul>
                    <!-- company name - slogan -->
                    <li class="company">
                      <span>{$CompanyName}</span><i class="hide_991">{$CompanySlogan}</i>
                    </li>
                    <!-- contact info -->
                    <li class="phone">
                      <a href="tel:{$CompanyPhoneLink}" title="Call {$CompanyName} Today">{$CompanyPhone}</a>
                    </li>
                    <li class="email">
                      <a href="#contactModal" data-toggle="modal">Contact Us/Get Help</a>
                    </li>
                  </ul>
                </div>
              </div><!-- /col 8 -->

              <!-- Col 4 -->
              <div class="col-md-12 col-lg-4">
                <!-- Social Media Icons -->
                <div class="widget widget-social">
                  <div class="social-media">
                    <!-- facebook -->
                    {if $SocMedFacebookFull != ''}<a href="{$SocMedFacebookFull}" rel="nofollow" target="_blank" class="facebook">
                    <i class="fab fa-facebook-f"></i></a>{/if}
                    <!-- twitter -->
                    {if $SocMedTwitterFull != ''}<a href="{$SocMedTwitterFull}" rel="nofollow" target="_blank" class="twitter">
                    <i class="fab fa-twitter"></i></a>{/if}
                    <!-- instagram -->
                    {if $SocMedInstagram != ''}<a href="{$SocMedInstagram}" rel="nofollow" target="_blank" class="instagram">
                    <i class="fab fa-instagram"></i></a>{/if}
                    <!-- youtube -->
                    {if $SocMedYouTube != ''}<a href="{$SocMedYouTube}" rel="nofollow" target="_blank" class="youtube">
                    <i class="fab fa-youtube"></i></a>{/if}
                    <!-- linkedin -->
                    {if $SocMedLinkedin != ''}<a href="{$SocMedLinkedin}" rel="nofollow" target="_blank" class="linkedin">
                    <i class="fab fa-linkedin-in"></i></a>{/if}
                  </div>
                </div><!-- /social icons -->
              </div><!-- /col 4 -->
            </div><!-- /row -->
          </div><!-- /container -->
        </div><!-- /header top -->

        <!-- Header Bottom -->
        <div id="header">
          <div class="container">
            <div class="row">

              <!-- column left -->
              <div class="col-6 col-lg-3 left">
                <!-- Logo -->
                <div id="logo">
                  <a href="/">

                  <!-- edited in config/dev/pagedatadev.inc.php -->
                  <img class="header_logo" src="{$CompanyBannerColorSVG}" alt="{$CompanyLogoAlt}" />
                  <img class="sticky_header_logo" src="{$CompanyBoxLogoSVG}" alt="{$CompanyLogoAlt}" />
                  </a>
                </div>

                <!-- contact (sticky) -->
                <a class="sticky_contact" href="#contactModal" data-toggle="modal" title="Contact Us">Contact Us</a>
              </div><!-- /col 6 -->

              <!-- column right -->
              <div class="col-6 col-lg-9 right">

                <!-- call phone (sticky) -->
                <a class="sticky_phone" href="tel:{$CompanyPhoneLink}" title="Call {$CompanyName} Today">Call</a>

                <!-- main navigation -->
                {include file="/custom/front/menu.tpl"}
              </div><!-- /col 9 -->

            </div><!-- /row -->
          </div><!-- /container -->
        </div><!-- /header bottom -->

      </header><!-- /main header -->

      <!-- Begin #contactmodal -->
      <div id="contactModal" class="modal fade" aria-labelledby="myModalLabel" tabindex="-1" role="dialog">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
							<div class="">
								<h4 id="myModalLabel" class="modal-title">Contact {$CompanyName}</h4>
								<p class="modal-subtitle">Get Help</p>
							</div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fal fa-times" aria-hidden="true"></i></button>
            </div>
            <!-- modal body -->
            <div class="modal-body">
              <div id="contact_form">
                <form id="contact-us" name="contact-us" action="/api/newleadform/" method="post">
                  <div class="disp-n">
                    <input type="hidden" name="ReturnURL" value="{$THEFULLURL}" />
                    <input type="hidden" name="pagetype" value="home" />
                    <input type="hidden" name="pageurl" value="{$THEFULLURL}" />
                    <input type="hidden" name="CampaignID" value="1" />
                  </div>
                  <div class="form_wrapper">
                    <label class="one_half" for="first-name">
                      <input type="text" id="first-name" name="FirstName" value="" placeholder="First Name" required />
                    </label>
                    <label class="one_half last" for="last-name">
                      <input type="text" id="last-name" name="LastName" value="" placeholder="Last Name" required />
                    </label>
                    <label class="one_half" for="email">
                      <input type="email" id="email" name="EmailAddress" value="" placeholder="Email Address" required />
                    </label>
                    <label class="one_half last" for="HomePhone">
                      <input type="tel" id="HomePhone" name="HomePhone" value="" placeholder="Telephone" required />
                    </label>
                    <label class="full" for="comment">
                      <textarea id="comment" name="comment" rows="3" cols="" placeholder="How can we help?"></textarea>
                    </label>
                    <input type="submit" id="submit" name="submit" value="Submit" />
                  </div>
                </form>
              </div>
            </div><!-- /modal-body -->
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div><!-- /modal -->
{/strip}