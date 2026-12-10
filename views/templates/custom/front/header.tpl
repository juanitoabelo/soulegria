<!doctype html>
<html class="no-js" lang="en-us">
	{*--! <!-- WENT LIVE MO/DY/YEAR --> !--*}
	<head>
		<!-- Meta tags -->
		<meta charset="UTF-8" />
		<meta http-equiv="x-ua-compatible" content="ie=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2, user-scalable=yes, shrink-to-fit=no" />
		<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <link href="{$THEFULLURL}" hreflang="en-us" />
		<base href="{$THEFULLURL}" />
    <!-- DNS-prefetch -->
    <meta http-equiv="x-dns-prefetch-control" content="on" />
    <link rel="dns-prefetch" href="//www.google-analytics.com/analytics.js" />
    <link rel="dns-prefetch" href="//www.googletagmanager.com/gtag/js?id={$GATrackingID}" />
    <link rel="dns-prefetch" href="//fonts.googleapis.com/css2" />
    <link rel="dns-prefetch" href="//fonts.gstatic.com" />
    <link rel="dns-prefetch" href="//kit.fontawesome.com/a811e8ed39.js" />
    <link rel="dns-prefetch" href="//kit-pro.fontawesome.com/releases/latest/css/pro-v4-shims.min.css" />
    <link rel="dns-prefetch" href="//kit-pro.fontawesome.com/releases/latest/css/pro.min.css" />
    <link rel="dns-prefetch" href="//kit-pro.fontawesome.com/algo/2/webfonts/" />
    <link rel="dns-prefetch" href="//kit-free.fontawesome.com/algo/2/webfonts/" />
    <link rel="dns-prefetch" href="//www.google.com/recaptcha/api.js" />

    <!-- Page title/meta -->
		<title>{$title_append}</title>
		{if $meta_desc neq ''}<meta name="description" content="{$meta_desc}" />{/if}
    {if $meta_key neq ''}<meta name="keywords" content="{$meta_key}" />{/if}
    <!-- Page canonical -->
		{if $FeedPage neq ''}
		{$canonical|regex_replace:'/page\/\d+\//':''}
		{else}
		{$canonical}
		{/if}
    <!-- Google search console verification -->
   

    <!-- Preload js files -->
    <link rel="preload" href="/assets/js/jquery-3.4.1.min.js" as="script" />
    <link rel="preload" href="/assets/js/vendor.bundle.min.js" as="script" />
    <link rel="preload" href="https://www.google-analytics.com/analytics.js" as="script" />
    <link rel="preload" href="https://www.googletagmanager.com/gtag/js?id={$GATrackingID}" as="script" />
    <link rel="preload" href="https://kit.fontawesome.com/a811e8ed39.js" as="script" />
    <link rel="preload" href="https://www.google.com/recaptcha/api.js" as="script" />
		{if ($ArticlePage neq '') or $SubtopicPage neq '' or $TopicPage neq ''}
		<link rel="preload" href="https://platform.twitter.com/widgets.js" as="script" />
		<link rel="preload" href="//assets.pinterest.com/js/pinit.js" as="script" />
		<link rel="preload" href="https://swx.cdn.skype.com/shared/v/latest/skypewebsdk.js" as="script" />
		{/if}

		{*!----------------------------------------------------------------------------------------------------------------------------------------------------------------
			# favicons with "transparent" background work best with modern browsers. Use a .png image file (with transparency)
			# as your source, and go to this site to convert image to icon: https://realfavicongenerator.net/
		----------------------------------------------------------------------------------------------------------------------------------------------------------------!*}
		<!-- Favicons (place all favicons in the root html directory) -->
		<link rel="icon" href="favicon.ico" type="image/x-icon" />
		<link rel="icon" href="/favicon-32x32.png" type="image/png" sizes="32x32" />
		<link rel="icon" href="/favicon-16x16.png" type="image/png" sizes="16x16" />
		<link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180" />
		<link rel="manifest" href="/site.webmanifest" />
		<link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5" />
		<meta name="msapplication-TileColor" content="#da532c" />
		<meta name="theme-color" content="#ffffff" />

		{*!--------------------------------------------------------------------- Canopy Typefaces ---------------------------------------------------------------------
			# These are the default Canopy default typefaces. These can obviously be changed-out for others to conform to branding.
			# REMOVE the font-families/typefaces not being used. Below is a breakdown of what these typefaces currently represent:
			# "Montserrat" = "font_family_heading" (currently being used), "Open Sans" = "font_family_body" (currently being used),
			# "Volkhov" = "font_family_serif" (used only on testimonials), "Open Sans Condensed" = "font_family_condensed" (not being used),
			# "Kaushan Script" = "font_family_script" (not being used). # To EDIT these typefaces in the stylesheet, go to:
			# "variables.vendor.min.css", and you will see the existing custom property variables there.
		--------------------------------------------------------------------------------------------------------------------------------------------------------------------!*}
    <!-- Font css -->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2
		?family=Nunito+Sans:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700
		&family=Amatic+SC:wght@400;700
		&family=Volkhov:ital,wght@0,400;0,700;1,400;1,700
		&display=swap" media="print" onload="this.media='all'" />

		{*!----------------------------------------------------------------------- CSS Documentation -----------------------------------------------------------------------
			# Canopy primarily uses CSS "utility" classes. The bulk of it is based on standard Bootstrap (v.4) classes. Many additional
			# utility classes have been added, including classes modified for responsiveness (normally not available in Bootstrap).
			# For documentation on these utility classes, see Google spreadsheet here: http://bit.ly/css_utility_class_documentation
			# There are additional unused css styles/settings that are currently not being linked to in the head section, if there's a need,
			# more css styles can be found in stylesheets located below:
			• "assets/css/backup/bootstrap.components.css"
			• "assets/css/backup/animation.components.css"
			• "assets/css/backup/custom.components.css"
		-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------!*}
    <!-- vendor css -->
		{*!-- The contents of "variables.vendor.min.css" include custom variables, "reboot" settings, bootstrap v4.3.1 --!*}
    <link rel="stylesheet" href="/assets/css/variables.vendor.min.css" media="print" onload="this.onload=null;this.media='all'" />
    <!-- vendor fallback (for browser issues with "onload" attribute) -->
		<noscript><link rel="stylesheet" href="/assets/css/variables.vendor.min.css"></noscript>
    <!-- global css -->
    <link rel="preload" href="/assets/css/global.min.css" as="style" onload="this.rel='stylesheet'" />
    <!-- responsive css - min-width:576px -->
    <link rel="stylesheet" href="/assets/css/responsive/responsive.min.css" media="print" onload="this.onload=null;this.media='(min-width:576px)'" />
    <!-- responsive fallback (for browser issues with "onload" attribute) -->
		<noscript><link rel="stylesheet" href="/assets/css/responsive/responsive.min.css"></noscript>
		{*!----- blocked content -------
    <!-- home page css (currently empty, styles are included "view_header_inline_css" below) -->
		<link rel="stylesheet" href="/assets/css/pages/home.min.css" media="print" onload="this.onload=null;this.media='all'" />
		<noscript><link rel="stylesheet" href="/assets/css/pages/home.min.css"></noscript>
    <!-- custom css (currently empty file, unblock and use if needed) -->
		<link rel="stylesheet" href="/assets/css/custom.min.css" media="print" onload="this.onload=null;this.media='all'" />
		<noscript><link rel="stylesheet" href="/assets/css/custom.min.css"></noscript>
		-------------------------------------*}

    <!-- Inline CSS styles -->
		{literal}
		<style type="text/css">
			#spinner{position:fixed;z-index:-1;top:50vh;left:0;right:0;margin:0 auto}#spinner .spinner-border{position:absolute;left:0;right:0;margin:0 auto;border-width:3px;animation-duration:0.75s}#spinner,#spinner .spinner-border.outside{width:45px;height:45px;animation-delay:.2s}#spinner .spinner-border.middle{top:.5rem;width:35px;height:35px;animation-delay:.1s}#spinner .spinner-border.inside{top:1rem;width:25px;height:25px}
		</style>
		{/literal}

		{include file="custom/front/view_header_inline_css.tpl"}

    <!-- System tools javascript (from admin area) -->
    {$ypixel}

    <!-- Linked javascript -->
		<script type="text/javascript" src="/assets/js/jquery-3.4.1.min.js"></script>

    <!-- Assigned variables for templates -->
		{include file="custom/front/view_page_assigned_variables.tpl"}

    <!-- Structured data markup (for all pages) -->
		{*!-------------------------------------------------------------------------------------------------------------------------------------------------------------------------
			# The scripts for page structured data markup can be modified in each of the respective "included" templates found below.
			# $ScriptSchemaGKG is a separate "organization/business" markup script, found/modified in /config/markup.inc.php.
		-------------------------------------------------------------------------------------------------------------------------------------------------------------------------!*}
    {if $HomePage neq ''}{$ScriptSchemaGKG}{include file="custom/front/markup/view_markup_home_page.tpl"}{/if}
		{if $ContactPage neq ''}{include file="custom/front/markup/view_markup_contact_page.tpl"}{/if}
		{if $StaffPage neq ''}{include file="custom/front/markup/view_markup_staff_page.tpl"}{/if}
		{if $ArticlePage neq ''}{include file="custom/front/markup/view_markup_article_page.tpl"}{/if}
		{if $FoundationPage neq ''}{include file="custom/front/markup/view_markup_foundation_page.tpl"}{/if}
		{if $GeocatPage neq ''}{include file="custom/front/markup/view_markup_geocategory_page.tpl"}{/if}
		{if $TopicPage neq ''}{include file="custom/front/markup/view_markup_topicgroup_page.tpl"}{/if}
		{if $SubtopicPage neq ''}{include file="custom/front/markup/view_markup_subtopic_page.tpl"}{/if}
		{if $AuthorPage neq ''}{include file="custom/front/markup/view_markup_author_page.tpl"}{/if}
		{if ($FeedPage neq '') and $pagetype eq 'Feed Page'}{include file="custom/front/markup/view_markup_feed_page.tpl"}{/if}
		{if ($FeedPage neq '') and $pagetype eq 'Author Feed Page'}{include file="custom/front/markup/view_markup_author_feed_page.tpl"}{/if}
		{if ($FeedPage neq '') and $pagetype eq 'Tag Page'}{include file="custom/front/markup/view_markup_tag_feed_page.tpl"}{/if}

		{*!-- Google analytics script is defined in "config/clientconstants.inc.php"; tracking ID edited in admin. --!*}
    <!-- Google analytics/global site tag -->
    {$GATrackingScript}
	</head>

	<!-- Begin body -->
  <body class="">

		<div id="spinner" class="" role="status">
			<span class="sr-only">Loading...</span>
			<div class="spinner-border outside text-gray"></div>
			<div class="spinner-border middle text-gray-t3"></div>
			<div class="spinner-border inside text-gray-t5"></div>
		</div>
		{literal}<script type="text/javascript">$(window).on("load", function(){$("#spinner").hide();});</script>{/literal}

    <main id="main-container" class="zindex-0 animated fadeIn delay-1s bg-white">

      <!-- Main header -->
      <header class="fixed-top">

		{*!-- Add #header-main bg color in global.min.css --!*}
        <!-- Begin header -->
        <section id="header-main" class="position-relative transition-linear-3 position-relative {if $HomePage neq ''}bg-transparent{else}bg-dark{/if}">
          <div class="container-fluid px-0">
						<div class="container">
							<!-- row -->
							<div class="row align-items-center">
								<!-- column -->
								<div class="col-12">

									<!-- Begin Header navigation -->
									<nav id="header-4" class="navbar navbar-expand-lg transition-linear-3 navbar-dark" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Main navigation" />

										<!-- Navbar brand -->
										<a class="navbar-brand bar-brand mr-auto" href="/" title="branding content">
											<!-- company box logo (lg screen only) -->
											<span class="box-logo d-block d-md-none animated fadeIn delay-5ms">
												<img class="" src="{$BoxLogoColor}" alt="{$CompanyName} logo" />
												<img class="" src="{$BoxLogoWhite}" alt="{$CompanyName} logo" />
											</span>
											<!-- company banner logo -->
											<span class="banner-logo d-none d-md-block animated fadeIn delay-5ms">
												<img class="transition-linear-3" src="{$BannerLogoColor}" alt="{$CompanyName} logo" />
												<img class="transition-linear-3" src="{$BannerLogoWhite}" alt="{$CompanyName} logo" />
											</span>
										</a><!-- /.navbar-brand -->

										<!-- Navbar text (optional call-to-action) -->
										{*!--- <span class="navbar-text d-none d-sm-block ml-15">
											<a class="d-block tap-target-17" href="#" title="call to action">Action item</a>
										</span> ---!*}

										<span class="navbar-text d-block d-lg-none font-14 font-sm-18 ml-15">
											<a class="nav-item phone mr-5 mr-sm-15" href="https://app.bedappr.com/v2/preview/TEhNIsjypMkM3COaAWhM">
												Schedule a Call</a> | <a class="nav-item email ml-5 ml-sm-15" href="#contactModal" data-toggle="modal">Contact</a>
										</span>
										<span class="navbar-text d-none d-lg-block ml-15">
											<a class="btn btn-md btn-outline-white mb-0" href="https://links.soulegria.com/widget/booking/zF2tmX3F2M6BJsqPtHaX" title="call to action" rel="nofollow noopener" target="_blank">Free Consultation</a>
										</span>

										<!-- Menu button -->
										<button class="navbar-toggler ml-auto ml-sm-20 pr-4 pl-20" data-target="#headerNav-4" aria-controls="headerNav-4" data-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation" type="button"><i class="far fa-bars"></i></button>

										<!-- Navbar collapse -->
										<div id="headerNav-4" class="navbar-collapse collapse mt-20 mt-lg-0">

											<!-- Navbar brand (mobile screen only) -->
											{*!--------------------------------------------------------------------------------------------------------------------------------------------
												# optional:
												# mobile: can use "company" (name) or "banner-logo" here (but not both), as part of toggle menu. use
												# "d-inline-block" for company display. be sure to hide (d-none) which ever isn't being used for display.
											--------------------------------------------------------------------------------------------------------------------------------------------!*}
											<a class="navbar-brand menu-brand d-lg-none mb-5" href="/" title="branding content">
												<!-- company name -->
												<span class="company d-inline-block font-heading font-heading--11 py-10">{$CompanyName|replace:' Name':''}</span>
												<!-- company banner logo -->
												<span class="banner-logo d-none animated fadeIn delay-5ms">
													<img class="" src="{$BannerLogoColor}" alt="{$CompanyName} logo" />
													<img class="" src="{$BannerLogoWhite}" alt="{$CompanyName} logo" />
												</span>
											</a><!-- /.navbar-brand -->

											{*!-------------------------------------------------------------------------------------------------------------
												# BEGIN HERE when moving menu content into the "menu.tpl" template.
												# Move the "navbar-nav" container ONLY! (into the menu template)
												# Remember to replace this content with {include file="custom/front/menu.tpl"}
											--------------------------------------------------------------------------------------------------------------!*}
											<!-- Begin navbar -->
											<ul class="navbar-nav mr-auto ml-lg-auto">
												{foreach from=$menuData item=menuItem}
													{assign var="rootID" value=$menuItem.Details.MenuBuilderID}
													{if $menuItem.HasChildren}

														<!-- nav-item dropdown -->
														<li class="nav-item dropdown">
															<a id="dropdown-{$rootID}" class="nav-link dropdown-toggle" href="#" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button">{$menuItem.Details.DisplayText}</a>
															<!-- dropdown-menu -->
															<div class="dropdown-menu" aria-labelledby="dropdown-{$rootID}">

																{foreach from=$menuItem.Children item=menuItemChild}
																	<!-- dropdown-item -->
																	<a class="dropdown-item" href="{$menuItemChild.Details.Link}" title="navigation link">
																		{$menuItemChild.Details.DisplayText}
																	</a>
																{/foreach}<!-- /$menuItem.Children menuItemChild -->

															</div><!-- /.dropdown-menu -->
														</li><!-- /.nav-item.dropdown -->

													{else}{*!-- $menuItem.HasChildren eq false --!*}

														<!-- nav-item -->
														<li class="nav-item">
															<a class="nav-link" href="{$menuItem.Details.Link}" title="navigation link">{$menuItem.Details.DisplayText}</a>
														</li>

													{/if}{*!-- /$menuItem.HasChildren --!*}
												{/foreach}<!-- /$menuData menuItem -->
											</ul><!-- /.navbar-nav -->

											{*!-- # /END menu content for "menu.tpl" template # --!*}

										</div><!-- /.navbar-collapse -->
									</nav><!-- /.navbar -->

								</div><!-- /.col -->
							</div><!-- /.row -->
						</div><!-- /.container -->
					</div><!-- /.container-fluid -->

				{if $HomePage neq ''}
					{literal}
					<script type="text/javascript">
						// Script for header slide up on scroll
						$(window).scroll(function() {
							if ($(window).scrollTop() > 250) {
								$("#header-main").removeClass("bg-transparent");
								$("#header-main").addClass("bg-dark");
							} else {
								$("#header-main").addClass("bg-transparent");
								$("#header-main").removeClass("bg-dark");
							}
						});
					</script>
					{/literal}
				{/if}

        </section><!-- /header -->
      </header><!-- /main header -->
			{*
				!--- # If "fixed-top" header is being used, DO NOT place any elements, styles or scripts between </header> tag and "fixed-spacer" ---!
			*}
			{if ($HomePage neq '') or $FoundationPage neq ''}{else}<div class="fixed-spacer"></div>{/if}
