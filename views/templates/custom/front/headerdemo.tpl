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
    <link href="//www.google.com" rel="dns-prefetch" />
		<link href="//www.googletagmanager.com" rel="dns-prefetch" />
    <link href="//fonts.googleapis.com" rel="dns-prefetch" />
    <link href="//kit.fontawesome.com" rel="dns-prefetch" />
    {if ($ArticlePage != '') or $TopicPage != '' or $SubtopicPage != ''}
    <link href="//s7.addthis.com" rel="dns-prefetch" />
		{/if}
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
    <link rel="mask-icon" color="#5bbad5" href="/safari-pinned-tab.svg" />
    <link rel="manifest" href="/site.webmanifest" />
		<meta name="msapplication-TileImage" content="/mstile-150x150.png" />
    <meta name="msapplication-TileColor" content="#ffffff" />
    <meta name="theme-color" content="#ffffff" />

    <!-- Preload js files -->
    <link rel="preload" href="/assets/js/vendor.bundle.head.js" as="script" />
    <link rel="preload" href="/assets/js/vendor.bundle.footer.js" as="script" />
    <link rel="preload" href="/assets/js/custom.js" as="script" />
		{literal}
		<style type="text/css">
		@font-face{font-family:'Open Sans','Montserrat','Volkhov','Lusitana','Font Awesome 5 Pro','Font Awesome 5 Brands','Font Awesome 5 Duotone';font-display:auto}
		</style>
		{/literal}
    <!-- Linked css -->
    <link media="all" rel="preload stylesheet" href="/assets/css/vendor.bundle.css" as="style" />
    <link media="all" rel="preload stylesheet" href="/assets/css/global.min.css" as="style" />
    <link media="all" rel="preload stylesheet" href="/assets/css/custom.min.css" as="style" />
    <!-- Responsive css -->
    <link media="(min-width:576px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.sm.576.css" as="style" />
    <link media="(min-width:768px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.md.768.css" as="style" />
    <link media="(min-width:992px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.lg.992.css" as="style" />
    <link media="(min-width:1200px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.xl.1200.css" as="style" />
    <!-- Page templates css -->
		{if $HomePage != ''}<link rel="preload stylesheet" href="/assets/css/pages/home.min.css" as="style" />{/if}
		{if $ArticlePage != ''}<link rel="preload stylesheet" href="/assets/css/pages/article.min.css" as="style" />{/if}
		{if $AuthorPage != ''}<link rel="preload stylesheet" href="/assets/css/pages/author.min.css" as="style" />{/if}
		{if $FeedPage != ''}<link rel="preload stylesheet" href="/assets/css/pages/feed.min.css" as="style" />{/if}
		{if $GeocatPage != ''}<link rel="preload stylesheet" href="/assets/css/pages/geocat.min.css" as="style" />{/if}
		{if $GlossaryPage != ''}<link rel="preload stylesheet" href="/assets/css/pages/glossary.min.css" as="style" />{/if}
		{if $FoundationPage != ''}<link rel="preload stylesheet" href="/assets/css/pages/pages.min.css" as="style" />{/if}
		{if ($TopicPage != '') or $SubtopicPage != ''}<link rel="preload stylesheet" href="/assets/css/pages/topic.min.css" as="style" />{/if}
		{if $ContactPage != ''}<link rel="preload stylesheet" href="/assets/css/pages/contact.min.css" as="style" />{/if}
		
    <!-- System tools css parameters (home page and foundation pages) -->
		{if ($HomePage != '') or $FoundationPage != ''}
    <style type="text/css">
		{$pageDetails.OtherTags}
    </style>
		{/if}
    <!-- System tools css parameters (from admin area) -->
    <style type="text/css">
    {$ycss}
    </style>
    <!-- System tools script parameters (from admin area) -->
    {$ypixel}

    <!-- Linked javascript -->
    <script type="text/javascript" src="/assets/js/vendor.bundle.head.js"></script>
    {if ($ArticlePage != '') or $TopicPage != '' or $SubtopicPage != ''}
    <script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-59a6428f14e74fc9"></script>
    {/if}
    <!-- Structured data markup (for all pages) -->
    {if $HomePage != ''}{$ScriptSchemaGKG}{$ScriptSchemaHome}{$ScriptOGHome}{$ScriptTWCardHome}{/if}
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
	
	<!-- for header/menu variations: add class(es) to body tag: "header_dark", "sticky_header_dark",
	or "header_trans" (+ "light" for white text/logo) -->
  <body class="{if $ContactPage != ''}{else}header_trans{/if}">
    <div id="main-container">

      <!-- Main Header -->
      <header itemscope="" itemtype="https://schema.org/WPHeader">
        <meta itemprop="name" content="{$CompanyName} Site Header" />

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
                  <img class="header_logo_light lazyload" src="{$CompanyBannerWhiteSVG}" data-src="{$CompanyBannerWhiteSVG}" alt="{$CompanyLogoAlt}" />
                  <img class="header_sticky_logo lazyload" src="{$CompanyBoxLogoSVG}" data-src="{$CompanyBoxLogoSVG}" alt="{$CompanyLogoAlt}" />
                  <img class="header_sticky_logo_light lazyload" src="{$CompanyBoxWhiteSVG}" data-src="{$CompanyBoxWhiteSVG}" alt="{$CompanyLogoAlt}" />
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

      </header><!-- /main header -->

			{include file="/custom/front/view_contact_modal.tpl"}

{/strip}