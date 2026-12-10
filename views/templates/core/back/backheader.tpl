{strip}
<!doctype html>
<html class="no-js" lang="en-us">
  <head>
		{/strip}
    <!---------------------------------------
    ** {$OurCompanyPlatform} - {$OurCompanyCDPVersion} **
    ** {$OurCompanyName} © {$smarty.now|date_format:'%Y'} - All Rights Reserved **
    ---------------------------------------->
		{strip}
		<meta charset="utf-8" />
		<meta http-equiv="x-ua-compatible" content="ie=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes, shrink-to-fit=no" />
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<base href="/" />
    <meta http-equiv="x-dns-prefetch-control" content="on" />
    <link href="//www.google.com" rel="dns-prefetch" />
    <link href="//fonts.googleapis.com" rel="dns-prefetch" />
    <link href="//use.fontawesome.com" rel="dns-prefetch" />

    <title>{$OurCompanyPlatform} - Admin | {$CompanyName}</title><!-- Edited in config.inc.php -->
		<!-- Favicons -->
		<link rel="icon" id="favicon" type="image/x-icon" href="/favicons/favicon.ico" />
		<link rel="icon" type="image/png" sizes="16x16" href="/favicons/favicon-16x16.png" />
		<link rel="icon" type="image/png" sizes="32x32" href="/favicons/favicon-32x32.png" />
		<link rel="apple-touch-icon" type="image/png" sizes="180x180" href="/favicons/apple-touch-icon.png" />
		<link rel="icon" type="image/png" sizes="192x192"  href="/favicons/android-chrome-192x192.png" />
		<link rel="icon" type="image/png" sizes="384x384"  href="/favicons/android-chrome-384x384.png" />
		<meta name="msapplication-TileImage" content="/favicons/mstile-150x150.png" />
    <meta name="msapplication-TileColor" content="#ffffff" />
    <link rel="mask-icon" color="#5bbad5" href="/favicons/safari-pinned-tab.svg" />
    <link rel="manifest" href="/favicons/site.webmanifest" />
    <meta name="theme-color" content="#ffffff" />

		{include file="custom/back/view_lead_assigned_variables.tpl"}

    {*$BackHeaderCSS*}<!-- Edited in headerfooter.inc.php -->
    <!-- Font CSS -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i|Volkhov:400,400i" rel="stylesheet">
    <!-- Critical/Vendor CSS -->
    <link type="text/css" href="/assets/css/admin/reset.min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/assets/css/admin/vendor.min.css" rel="preload stylesheet" as="style" />
    <!-- Global/Theme CSS -->
    <link type="text/css" href="/assets/css/admin/global.min.css" rel="preload stylesheet" as="style" />
    <link type="text/css" href="/assets/css/admin/application.min.css" rel="preload stylesheet" as="style" />
    <!-- Custom CSS -->
    <link type="text/css" href="/assets/css/admin/rf.custom.admin.css" rel="preload stylesheet" as="style" />

    {*$BackHeaderJavascript*}<!-- Edited in headerfooter.inc.php -->
    <!--Javascript-->
    <script type="text/javascript" src="/rf-assets/js/vendor.min.js"></script>
    <script type="text/javascript" src="/js/yunk_jsall_v6.js"></script>
    <script type="text/javascript" src="/assets/js/admin/plugins/tinymce/tinymce.min.js"></script>
    <script type="text/javascript" src="/assets/js/admin/plugins/tinymce/jquery.tinymce.min.js"></script>
    {*<script type="text/javascript" src="/js/tiny_mce/tinymce.min.js"></script>
    <script type="text/javascript" src="/js/tiny_mce/jquery.tinymce.min.js"></script>*}
    <script type="text/javascript" src="/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="/rfjs/yunk_globaljs.php?t=930285cd3af7a516c62755d666ae1358"></script>
    <script type="text/javascript" src="/rfjs/jquery.imgareaselect.min.js"></script>
    <script type="text/javascript" src="/rfjs/SimpleAjaxUploader.js"></script>
    <script type="text/javascript" src="/rfjs/noty/packaged/jquery.noty.packaged.min.js"></script>

    <!-- Preload js files -->
    <link rel="preload" href="/rf-assets/js/vendorfooter.min.js" as="script" />

    {/strip}
    <script type="text/javascript">
    {$headJS}
    </script>
    {strip}
  </head>

  <!--=== Body ===-->
  <body class="layout layout-header-fixed">
    <script type="text/javascript" src="/rfjs/litetooltip.min.js"></script>

    <!--=== BEGIN HEADER ===-->
    <div class="layout-header">
      <div class="navbar navbar-default">

        <div class="navbar-header">
          <a class="navbar-brand navbar-brand-center" href="/">
						<!-- edited in config/dev/pagedatadev.inc.php -->
						<img class="navbar-brand-logo" src="{$BannerLogoWhite}" alt="{$CompanyLogoAlt}" />
          </a>

          <button class="navbar-toggler visible-xs-block collapsed" type="button" data-toggle="collapse" data-target="#sidenav">
            <span class="sr-only">Toggle navigation</span>
            <span class="bars">
            <span class="bar-line bar-line-1 out"></span>
            <span class="bar-line bar-line-2 out"></span>
            <span class="bar-line bar-line-3 out"></span>
            </span>
            <span class="bars bars-x">
            <span class="bar-line bar-line-4"></span>
            <span class="bar-line bar-line-5"></span>
            </span>
          </button>

          <button class="navbar-toggler visible-xs-block collapsed" type="button" data-toggle="collapse" data-target="#navbar">
						<span class="sr-only">Toggle navigation</span>
						<span class="arrow-up"></span>
						<span class="ellipsis ellipsis-vertical">
						<img class="ellipsis-object" width="32" height="32" src="{$userImage|default:'/rfimg/profile-avatar.png'}" alt="{$userName}'s Profile Image">
						</span>
          </button>

        </div><!-- /.navbar-header -->

        <div class="navbar-toggleable">
          <nav id="navbar" class="navbar-collapse collapse">

            <button class="sidenav-toggler hidden-xs mgb0" title="&DoubleLeftArrow; Collapse" aria-expanded="true" type="button">
							<span class="sr-only">Toggle navigation</span>
							<span class="bars">
							<span class="bar-line bar-line-1 out"></span>
							<span class="bar-line bar-line-2 out"></span>
							<span class="bar-line bar-line-3 out"></span>
							<span class="bar-line bar-line-4 in"></span>
							<span class="bar-line bar-line-5 in"></span>
							<span class="bar-line bar-line-6 in"></span>
							</span>
            </button>

            <ul class="nav navbar-nav navbar-right">

              <li class="visible-xs-block">
                <h4 class="navbar-text text-center">Hi, {$userName}</h4>
              </li>

              <li class="dropdown hidden-xs">
                <button class="navbar-account-btn dropdown-toggle" style="margin-bottom: 0px;" data-toggle="dropdown" aria-haspopup="true" ><img class="disp-ib mgr8" style="border-radius:50%" width="30" height="30" src="{$userImage|default:'/rfimg/profile-avatar.png'}" alt="{$userName}'s Profile Image" />
								{$userName} <span class="caret"></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-right" >
                  {if $permissions.searchprofilepage == 1}
                  <li><a href="{$THEFULLURL}LandingPage/{$listingDetails.DomainKey}/">My Profile</a></li>
                  {/if}
                  <li><a href="{$THEFULLURL}login/&logout=1">Sign out</a></li>
                </ul>
              </li>

              {if $permissions.searchprofilepage == 1}
              <li class="visible-xs-block">
                <a href="{$THEFULLURL}LandingPage/{$listingDetails.DomainKey}/">
									<span class="icon icon-user icon-lg icon-fw"></span>
									Profile
                </a>
              </li>
              {/if}

              <li class="visible-xs-block">
                <a href="{$THEFULLURL}login/&logout=1">
                <span class="icon icon-power-off icon-lg icon-fw"></span>
                Sign out
                </a>
              </li>

            </ul><!-- /.navbar-nav -->

          </nav><!-- /.navbar-collapse -->
        </div><!-- /.navbar-toggleable -->

      </div><!-- /.navbar -->
    </div><!-- /.layout-header -->

    {literal}
    <script type='text/javascript'>$(document).ready(function() {$(".dropdown-toggle").dropdown();});</script>
    {/literal}

    <div class="layout-main">
      <div class="layout-sidebar">
				<div class="layout-sidebar-backdrop"></div>
        <div class="layout-sidebar-body">
          <div class="custom-scrollbar">

            <!--=== ADMIN NAVIGATION SIDEBAR ===-->
            <nav id="sidenav" class="sidenav-collapse collapse">
              <ul class="sidenav">

								<li class="sidenav-search hidden-md hidden-lg">
									<form class="sidenav-form" action="/">
										<div class="form-group form-group-sm">
											<div class="input-with-icon">
												<input class="form-control" type="text" placeholder="Search…">
												<span class="icon icon-search input-icon"></span>
											</div>
										</div>
									</form>
								</li>

                <!--=== Begin Admin ===-->
								<li class="sidenav-heading">Admin</li>

								{if $permissions.dashboardpage == 1}
								<!-- Dashboard Admin -->
                <li class="sidenav-item has-subnav{if $dashboardactive == '_active'} open{/if}">
                  <a href="{$DashPage}" aria-haspopup="true">
										<span class="sidenav-icon icon icon-dashboard"></span>
										<span class="sidenav-label">Dashboard</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $dashboardactive == '_active'} in{/if}" {if $dashboardactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Dashboard</li>
                    <li><a href="{$DashPage}">View Dashboard</a></li>
							{*!----- blocked content -------
                    <li>
                      <a href="{$DashPage}&dji=ZG9IZWxwZXIoIlZpZXdUVCIsIlRyb3VibGVUaWNrZXQiLCJvdXRlcl9jb250ZW50IiwxLCIiLDApOw==" >My Tickets</a>
                      <form id='ViewTT' name='ViewTT'>
                        <input type='hidden' id='Action' name='Action' value='search' />
                        <input type='hidden' name='UserID' value='{$userID}' />
                      </form>
                    </li>
                    {if $permissions.ticketrespond == 1}
                    <li>
                      <a href="{$DashPage}&dji=ZG9IZWxwZXIoIlZpZXdUVFIiLCJUcm91YmxlVGlja2V0Iiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=" >Reply to Tickets</a>
                      <form id='ViewTTR' name='ViewTTR'>
                        <input type='hidden' id='Action' name='Action' value='searchrespond' />
                        <input type='hidden' name='UserID' value='{$userID}' />
                      </form>
                    </li>
                    {/if}
							-------------------------------------!*}
                  </ul>
                </li>
                {/if}

                {if $permissions.mycompanypage == 1}
                <!-- MyCompany Admin -->
                <li class="sidenav-item has-subnav">
                  <a href="{$THEFULLURL}mycompany/" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-building fntsz15"></i>
                  <span class="sidenav-label">My Company</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li class="sidenav-subheading">My Company</li>
                    <li><a href="{$THEFULLURL}mycompany/">Edit My Company</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.userpage == 1}
                <!-- User Admin -->
                <li class="sidenav-item has-subnav{if $useractive == '_active'} open{/if}">
                  <a href="{$UserPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-user-circle fntsz15"></i>
                  <span class="sidenav-label">Users</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $useractive == '_active'} in{/if}" {if $useractive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Users</li>
                    <li><a href="{$UserPage}">View Users</a></li>
                    <li><a href="{$UserPage}&dji=ZG9IZWxwZXIoIkFkZFVzZXJGb3JtIiwiVXNlciIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7" >Add New User</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchadminpage == 1}
                <!-- Menu Builder Admin -->
                <li class="sidenav-item has-subnav{if $menuactive == '_active'} open{/if}">
                  <a href="{$MenuAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-bars"></i>
                  <span class="sidenav-label">Menu Builder</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $menuactive == '_active'} in{/if}" {if $menuactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Menu</li>
                    <li><a href="{$MenuAdminPage}">View Menu Items</a></li>
                    <li><a href="{$MenuAdminPage}&dji=ZG9IZWxwZXIoIlZpZXdBZGRNZW51IiwibWVudWJ1aWxkZXIiLCJvdXRlcl9jb250ZW50IiwxLCIiLDApOw==">Add New Menu Item</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.leadpage == 1}
                <!-- Lead Management Admin -->
                <li class="sidenav-item has-subnav{if $leadactive == '_active'} open{/if}">
                  <a href="{$LeadPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-users"></i>
                  <span class="sidenav-label">Lead Management</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $leadactive == '_active'} in{/if}" {if $leadactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Lead Management</li>
                    <li><a href="{$LeadPage}">View Leads</a></li>
                    <li><a href="{$LeadPage}&dji=ZG9IZWxwZXIoIkFkZExlYWRGb3JtIiwiTGVhZCIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New Lead</a></li>
							{*!----- blocked content -------
                    <li><a href="{$LeadPage}&dji=ZG9IZWxwZXIoIkFkZExlYWRNZWRpY2FpZEZvcm0iLCJMZWFkIiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=">Add Medicaid Lead</a></li>
							-------------------------------------!*}
                    <li><a href="{$LeadPage}&dji=ZG9IZWxwZXIoIk5vUmVwRm9ybSIsIkxlYWQiLCJtYWluX3ZpZXciLDEsIiIsMSk7">No Rep List</a></li>
                  </ul>
                </li>
                {/if}

				{*!----- blocked content -------
                {if $permissions.productpage == 1}
                <!-- Products Admin -->
                <li class="sidenav-item has-subnav{if $productactive == '_active'} open{/if}">
                  <a href="{$ProductPage}" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-cart-plus"></span>
                  <span class="sidenav-label">Products/Services</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $productactive == '_active'} in{/if}" {if $productactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Product/Service</li>
                    <li><a href="{$ProductPage}">View Products/Services</a></li>
                    <li>
                      <a href="{$ProductPage}&dji=ZG9IZWxwZXIoIkFkZFByb2R1Y3RGb3JtIiwiUHJvZHVjdCIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New Product/Service</a>
                      <form id='AddProductForm' name='AddProductForm'>
                        <input type='hidden' id='Action' name='Action' value='viewadd' />
                      </form>
                    </li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}


                <!--=== Begin Content ===-->
                <li class="sidenav-heading">Content</li>

                {if $permissions.searchadminpage == 1}
                <!-- Pages Admin -->
                <li class="sidenav-item has-subnav{if $pageactive == '_active'} open{/if}">
                  <a href="{$PageAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-file-text"></i>
                  <span class="sidenav-label">Pages</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $pageactive == '_active'} in{/if}" {if $pageactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Pages</li>
                    <li><a href="{$PageAdminPage}">View Pages</a></li>
                    <li><a href="{$PageAdminPage}&dji=ZG9IZWxwZXIoIlZpZXdBZGRQYWdlIiwiUGFnZSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New Page</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchadminpage == 1}
                <!-- Articles/Posts Admin -->
                <li class="sidenav-item has-subnav{if $searcharticleactive == '_active'} open{/if}">
                  <a href="{$SearchArticleAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-file-text-o"></i>
                  <span class="sidenav-label">Articles/Posts</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $searcharticleactive == '_active'} in{/if}" {if $searcharticleactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Articles</li>
                    <li><a href="{$SearchArticleAdminPage}">View Articles/Posts</a></li>
                    <li><a href="{$SearchArticleAdminPage}&dji=ZG9IZWxwZXIoIlZpZXdBZGRBcnRpY2xlIiwiU2VhcmNoQXJ0aWNsZSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New Article/Post</a></li>
                    <li><a href="{$SearchArticleAdminPage}&dji=ZG9IZWxwZXIoIlZpZXdQZW5kaW5nQXJ0aWNsZSIsIlNlYXJjaEFydGljbGUiLCJvdXRlcl9jb250ZW50IiwxLCIiLDEpOw==">Pending Articles/Posts</a></li>
							{*!----- blocked content -------
                    <li><a href="{$SearchArticleAdminPage}&dji=ZG9IZWxwZXIoIlZpZXdBcHBsaWVkQXJ0aWNsZSIsIlNlYXJjaEFydGljbGUiLCJvdXRlcl9jb250ZW50IiwxLCIiLDEpOw==">Applied Articles/Posts</a></li>
							-------------------------------------!*}
                    <li><a href="{$SearchArticleAdminPage}&dji=ZG9IZWxwZXIoIlZpZXdSZWplY3RBcnRpY2xlIiwiU2VhcmNoQXJ0aWNsZSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMSk7">Rejected Articles/Posts</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchadminpage == 1}
                <!-- Section/Feed Admin -->
                <li class="sidenav-item has-subnav{if $feedactive == '_active'} open{/if}">
                  <a href="{$FeedAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-newspaper-o fntsz15"></i>
                  <span class="sidenav-label">Sections</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $feedactive == '_active'} in{/if}" {if $feedactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Sections</li>
                    <li><a href="{$FeedAdminPage}">View Sections</a></li>
                    <li><a href="{$FeedAdminPage}&dji=ZG9IZWxwZXIoIlZpZXdBZGRGZWVkIiwiRmVlZCIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New Section</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchadminpage == 1}
                <!-- Topic (Group) Admin -->
                <li class="sidenav-item has-subnav{if $searchadmintopicgroupactive == '_active'} open{/if}">
                  <a href="{$SearchAdminPage}topicgroup/" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-lightbulb-o fntsz17"></i>
                  <span class="sidenav-label">Topics</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $searchadmintopicgroupactive == '_active'} in{/if}" {if $searchadmintopicgroupactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Topics</li>
                    <li><a href="{$SearchAdminPage}topicgroup/">View Topics</a></li>
                    <li><a href="{$SearchAdminPage}topicgroup/&dji=ZG9IZWxwZXIoIkFkZFRvcGljR3JvdXBGb3JtIiwiU2VhcmNoTGlzdGluZyIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New Topic</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchadminpage == 1}
                <!-- SubTopic Admin -->
                <li class="sidenav-item has-subnav{if $searchadmintopicactive == '_active'} open{/if}">
                  <a href="{$SearchAdminPage}topic/" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-leanpub"></i>
                  <span class="sidenav-label">SubTopics</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $searchadmintopicactive == '_active'} in{/if}" {if $searchadmintopicactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">SubTopics</li>
                    <li><a href="{$SearchAdminPage}topic/">View SubTopics</a></li>
                    <li><a href="{$SearchAdminPage}topic/&dji=ZG9IZWxwZXIoIkFkZFRvcGljRm9ybSIsIlNlYXJjaExpc3RpbmciLCJvdXRlcl9jb250ZW50IiwxLCIiLDApOw==">Add New SubTopic</a></li>
                  </ul>
                </li>
                {/if}

				{*!----- blocked content -------
                {if $permissions.searchadminpage == 1}
                <!-- Glossary Terms Admin -->
                <li class="sidenav-item has-subnav{if $glossaryactive == '_active'} open{/if}">
                  <a href="{$GlossaryAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-file-word-o"></i>
                  <span class="sidenav-label">Glossary Terms</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $glossaryactive == '_active'} in{/if}" {if $glossaryactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Glossary Terms</li>
                    <li><a href="{$GlossaryAdminPage}">View Glossary Terms</a></li>
                    <li><a href="{$GlossaryAdminPage}&dji=ZG9IZWxwZXIoIkFkZEdsb3NzYXJ5Rm9ybSIsIkdsb3NzYXJ5Iiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=">Add New Glossary Term</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchadminpage == 1}
                <!-- Content Curation -->
                <li class="sidenav-item has-subnav{if $feedcurateadminactive == '_active'} open{/if}">
                  <a href="{$FeedCuratePage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-rss fntsz15"></i>
                  <span class="sidenav-label">Content Curation</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $feedcurateadminactive == '_active'} in{/if}" {if $feedcurateadminactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Content Curation</li>
                    <li><a href="{$FeedCuratePage}">View Curation Feeds</a></li>
                    <li><a href="{$FeedCuratePage}&dji=ZG9IZWxwZXIoIkFkZEN1cmF0ZUZvcm0iLCJGZWVkQ3VyYXRlIiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=">Add New Curate Feed</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchadminpage == 1}
                <!-- Testimonials Admin -->
                <li class="sidenav-item has-subnav{if $searchtestimonialactive == '_active'} open{/if}">
                  <a href="{$SearchTestimonialAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-comments-o fntsz16"></i>
                  <span class="sidenav-label">Testimonials</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $searchtestimonialactive == '_active'} in{/if}" {if $searchtestimonialactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Testimonials</li>
                    <li><a href="{$SearchTestimonialAdminPage}">View Testimonials</a></li>
                    <li><a href="{$SearchTestimonialAdminPage}&dji=ZG9IZWxwZXIoIlZpZXdQZW5kaW5nVGVzdGltb25pYWwiLCJTZWFyY2hMaXN0aW5nVGVzdGltb25pYWwiLCJvdXRlcl9jb250ZW50IiwxLCIiLDApOw==">Pending Testimonials</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}

                <!--=== Begin Geo-targeting ===-->
                <li class="sidenav-heading">Geo-targeting</li>

                {if $permissions.searchadminpage == 1}
                <!-- GeoCategories Admin -->
                <li class="sidenav-item has-subnav{if $categoryadminactive == '_active'} open{/if}">
                  <a href="{$CategoryAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-map-o fntsz13"></i>
                  <span class="sidenav-label">GeoCategory Pages</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $categoryadminactive == '_active'} in{/if}" {if $categoryadminactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">GeoCategories</li>
                    <li><a href="{$CategoryAdminPage}">View GeoCategory Pages</a></li>
                    <li><a href="{$CategoryAdminPage}&dji=ZG9IZWxwZXIoIkFkZENhdEZvcm0iLCJTZWFyY2hDYXRlZ29yeSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New GeoCategory</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchadminpage == 1}
                <!-- GeoCategory Images Admin -->
                <li class="sidenav-item has-subnav{if $seoimageadminactive == '_active'} open{/if}">
                  <a href="{$SEOImageAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-file-image-o fntsz15"></i>
                  <span class="sidenav-label">GeoCategory Images</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $seoimageadminactive == '_active'} in{/if}" {if $seoimageadminactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">GeoCategory Images</li>
                    <li><a href="{$SEOImageAdminPage}">View Images</a></li>
                    <li><a href="{$SEOImageAdminPage}&dji=ZG9IZWxwZXIoIkFkZEltYWdlRm9ybSIsIlNFT0ltYWdlIiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=">Add New Image</a></li>
                    <li><a href="{$SEOImageAdminPage}&dji=ZG9IZWxwZXIoIkFkZEltYWdlQnVsa0Zvcm0iLCJTRU9JbWFnZSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Bulk Add Images</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchadminpage == 1}
                <!-- Region Admin -->
                <li class="sidenav-item has-subnav{if $regionadminactive == '_active'} open{/if}">
                  <a href="{$RegionAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-map-marker fntsz17"></i>
                  <span class="sidenav-label">Regions</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $regionadminactive == '_active'} in{/if}" {if $regionadminactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Regions</li>
                    <li><a href="{$RegionAdminPage}">View Regions</a></li>
                    <li><a href="{$RegionAdminPage}&dji=ZG9IZWxwZXIoIkFkZFJlZ2lvbkZvcm0iLCJSZWdpb24iLCJvdXRlcl9jb250ZW50IiwxLCIiLDApOw==">Add New Region</a></li>
                  </ul>
                </li>
                {/if}

				{*!----- blocked content -------
                {if $permissions.searchadminpage == 1}
                <!-- SubCategories Admin -->
                <li class="sidenav-item has-subnav{if $subcatadminactive == '_active'} open{/if}">
                  <a href="{$SubCategoryAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-map-signs"></i>
                  <span class="sidenav-label">SubCategories</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $subcatadminactive == '_active'} in{/if}" {if $subcatadminactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">SubCategories</li>
                    <li><a href="{$SubCategoryAdminPage}">View SubCategories</a></li>
                    <li><a href="{$SubCategoryAdminPage}&dji=ZG9IZWxwZXIoIkFkZFN1YkNhdEZvcm0iLCJTZWFyY2hTdWJDYXRlZ29yeSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New SubCategory</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}


                <!--=== Begin Ads/Listings ===-->
								<li class="sidenav-heading">Ads/Listings</li>

                {if $permissions.searchadminpage == 1}
                <!-- Widget Builder/Listings -->
                <li class="sidenav-item has-subnav{if $searchadminlistingactive == '_active'} open{/if}">
                  <a href="{$SearchAdminPage}listing/" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-id-card-o fntsz14"></i>
                  <span class="sidenav-label">Widget Builder</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $searchadminlistingactive == '_active'} in{/if}" {if $searchadminlistingactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Widget Builder</li>
                    <li><a href="{$SearchAdminPage}listing/">View Widgets</a></li>
                    <li><a href="{$SearchAdminPage}listing/&dji=ZG9IZWxwZXIoIkFkZExpc3RpbmdGb3JtIiwiU2VhcmNoTGlzdGluZyIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New Widget</a></li>
                  </ul>
                </li>
                {/if}

                 {if $permissions.searchadminpage == 1}
                <!-- Company Listings/Landing Pages -->
                <li class="sidenav-item has-subnav{if $searchadminlandingactive == '_active'} open{/if}">
                  <a href="{$SearchAdminPage}landing/" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-building-o fntsz14"></i>
                  <span class="sidenav-label">Company Listings</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $searchadminlandingactive == '_active'} in{/if}" {if $searchadminlandingactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Company Listings</li>
                    <li><a href="{$SearchAdminPage}landing/">View Company Pages</a></li>
                    <li><a href="{$SearchAdminPage}landing/&dji=ZG9IZWxwZXIoIkFkZExhbmRpbmdGb3JtIiwiU2VhcmNoTGlzdGluZyIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add New Company Page</a></li>
                  </ul>
                </li>
                {/if}

								<!-- — — — — — — — — — — — — — — — — — — — — — — — — — — — —
								Currently, the following ARE DISABLED:
								Clients Admin, Lead Reports Admin, Companies Admin,Merchant Accounts,
								Emails Admin, Landing Admin, Content Admin, Sitemap Admin, Ad Admin.
								— — — — — — — — — — — — — — — — — — — — — — — — — — — — -->

				{*!----- blocked content -------
                {if $permissions.merchantpage == 1}
                <!-- Merchant Accounts -->
                <li class="sidenav-item has-subnav{if $merchantactive == '_active'} open{/if}">
                  <a href="{$MerchantPage}" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-credit-card"></span>
                  <span class="sidenav-label">Merchant Accounts</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $merchantactive == '_active'} in{/if}" {if $merchantactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Merchant Accounts</li>
                    <li><a href="{$MerchantPage}">Search Merchant By Owner</a></li>
                    <li><a href="{$MerchantPage}&dji=ZG9IZWxwZXIoIkFkZEZvcm0iLCJNZXJjaGFudE93bmVyIiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=">Add Merchant</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}

				{*!----- blocked content -------
                {if $permissions.clientpage == 1}
                <!-- Clients Admin -->
                <li class="sidenav-item has-subnav{if $clientactive == '_active'} open{/if}">
                  <a href="{$ClientPage}" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-user"></span>
                  <span class="sidenav-label">Clients</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $clientactive == '_active'} in{/if}" {if $clientactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Clients</li>
                    <li><a href="{$ClientPage}">Search Clients</a></li>
                    <li><a href="{$ClientPage}&dji=ZG9IZWxwZXIoIkFkZENsaWVudEZvcm0iLCJDbGllbnQiLCJvdXRlcl9jb250ZW50IiwxLCIiLDApOw==">Add Clients</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}

				{*!----- blocked content -------
                {if $permissions.reportpage == 1}
                <!-- Lead Reports Admin -->
                <li class="sidenav-item has-subnav{if $reportactive == '_active'} open{/if}">
                  <a href="{$ReportPage}" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-bar-chart"></span>
                  <span class="sidenav-label">Reports</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $reportactive == '_active'} in{/if}" {if $reportactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Reports</li>
                    <li><a href='{$ReportPage}'>Reports</a></li>
                    {if $permissions.backlinklms == 1}
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImJhY2tsaW5rIik7'>Backlink</a></li>
                    {else}
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImJpbGxpbmciKTs='>Billing</a></li>
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImxlYWQiKTs='>Lead</a></li>
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImxlYWRzdGF0dXMiKTs='>Lead by Employee</a></li>
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImxlYWRzb3VyY2UiKTs='>Lead Source</a></li>
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImxlYWRleHBvcnQiKTs='>Lead Export</a></li>
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImxlYWRieWNvIik7'>Lead Source Export</a></li>
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImVtcGxveWVlIik7'>Employee Stats</a></li>
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImNsaWVudGJ5Y28iKTs='>Client Export</a></li>
                    {if $permissions.allcompanies == 1}
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImJhY2tsaW5rIik7'>Backlink</a></li>
                    {/if}
                    {if $permissions.contentpage == 1}
                    <li><a href='{$ReportPage}&dji=cmVwb3J0Q29udHJvbFNob3coImNvbnRlbnQiKTs='>Content</a></li>
                    {/if}
                    {/if}
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}

				{*!----- blocked content -------
                {if $permissions.companypage == 1}
                <!-- Companies Admin -->
                <li class="sidenav-item has-subnav{if $companyactive == '_active'} open{/if}">
                  <a href="{$CompanyPage}" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-building-o"></span>
                  <span class="sidenav-label">Companies</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $companyactive == '_active'} in{/if}" {if $companyactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Companies</li>
                    <li><a href="{$CompanyPage}">Search Companies</a></li>
                    <li><a href="{$CompanyPage}&dji=ZG9IZWxwZXIoIkFkZENvbXBhbnlGb3JtIiwiQ29tcGFueSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add Company</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}

				{*!----- blocked content -------
                {if $permissions.emailresponderpage == 1}
                <!-- Emails (responder) Admin -->
                <li class="sidenav-item has-subnav{if $emailactive == '_active'} open{/if}">
                  <a href="{$EmailPage}" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-envelope"></span>
                  <span class="sidenav-label">Emails</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $emailactive == '_active'} in{/if}" {if $emailactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Emails</li>
                    <li><a href="{$EmailPage}">Search Emails</a></li>
                    <li><a href="{$EmailPage}&dji=ZG9IZWxwZXIoIkFkZEVtYWlsRm9ybSIsIkVtYWlsUmVzcG9uZGVyIiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=">Add Email</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}

				{*!----- blocked content -------
                {if $permissions.searchadminpage == 1}
                <!-- Landing Admin -->
                <li class="sidenav-item has-subnav{if $searchadminlandingactive == '_active'} open{/if}">
                  <a href="{$SearchAdminPage}landing/" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-desktop"></span>
                  <span class="sidenav-label">Landing</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $searchadminlandingactive == '_active'} in{/if}" {if $searchadminlandingactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Landing</li>
                    <li><a href="{$SearchAdminPage}landing/">Search Landing</a></li>
                    <li><a href="{$SearchAdminPage}landing/&dji=ZG9IZWxwZXIoIkFkZExhbmRpbmdGb3JtIiwiU2VhcmNoTGlzdGluZyIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add Company Page</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}

				{*!----- blocked content -------
                {if $permissions.contentpage == 1}
                <!-- Content Admin -->
                <li class="sidenav-item has-subnav{if $contentactive == '_active'} open{/if}">
                  <a href="{$ContentPage}" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-file"></span>
                  <span class="sidenav-label">Content</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $contentactive == '_active'} in{/if}" {if $contentactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Content</li>
                    <li><a href="{$ContentPage}">Search Content</a></li>
                    <li><a href="{$ContentPage}&dji=ZG9IZWxwZXIoIkFkZENvbnRlbnRGb3JtIiwiQ29udGVudCIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7">Add Content</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}


                <!--=== Begin System Tools ===-->
                <li class="sidenav-heading">System Tools</li>

                {if $permissions.searchadminpage == 1}
                <!-- Header Options (CSS/JS) -->
                <li class="sidenav-item has-subnav{if $systemactive == '_active'} open{/if}">
                  <a href="{$SystemPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-pencil-square-o"></i>
                  <span class="sidenav-label">Header Options</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $systemactive == '_active'} in{/if}" {if $systemactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Header Options</li>
                    <li><a href="{$SystemPage}">Add New Scripts/Styles</a></li>
                  </ul>
                </li>
								
                <!-- Sitemap Admin -->
                <li class="sidenav-item has-subnav">
                  <a href="/generator/" aria-haspopup="true">
                  <i class="sidenav-icon icon icon-desktop"></i>
                  <span class="sidenav-label">Sitemap Options</span>
                  </a>
                  <ul class="sidenav-subnav collapse" >
                    <li class="sidenav-subheading">Sitemap Options</li>
                    <li><a href="/generator/" target="_blank">Generate Sitemap</a></li>
                    <li><a href="{$SitemapURL}" target="_blank">View Sitemap</a></li>
                  </ul>
                </li>
                {/if}

				{*!----- blocked content -------
                {if $permissions.searchadminpage == 1}
                <!-- Ad Admin -->
                <li class="sidenav-item has-subnav{if $adadminactive == '_active'} open{/if}">
                  <a href="{$AdAdminPage}" aria-haspopup="true">
                  <i class="sidenav-icon fa fa-audio-description"></i>
                  <span class="sidenav-label">Ad Admin</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $adadminactive == '_active'} in{/if}" {if $adadminactive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Ad Admin</li>
                    <li><a href="{$AdAdminPage}">Ad Admin</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}

				{*!----- blocked content -------
                {if $permissions.publisherpage == 1}
                <!-- Publishers Admin -->
                <li class="sidenav-item has-subnav{if $publisheractive == '_active'} open{/if}">
                  <a href="{$PublisherPage}" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-envelope"></span>
                  <span class="sidenav-label">Publishers</span>
                  </a>
                  <ul class="sidenav-subnav collapse{if $publisheractive == '_active'} in{/if}" {if $publisheractive == '_active'}aria-expanded="true"{/if}>
                    <li class="sidenav-subheading">Publishers</li>
                    <li><a href="{$PublisherPage}">Publishers</a></li>
                  </ul>
                </li>
                {/if}
				-------------------------------------!*}

                {if $permissions.searchprofilepage == 1}
                <!-- Company listing - Profile -->
                <li class="sidenav-item has-subnav">
                  <a href="{$SearchProfilePage}" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-desktop"></span>
                  <span class="sidenav-label">Edit Profile</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li class="sidenav-subheading">Edit Profile</li>
                    <li><a href="{$SearchProfilePage}">Edit Profile</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchprofilepage == 1}
                <!-- Company listing - Micro-site -->
                <li class="sidenav-heading">Micro-site</li>
                <li class="sidenav-item has-subnav">
                  <a href="{$THEFULLURL}mycompany/" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-desktop"></span>
                  <span class="sidenav-label">Profile</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li class="sidenav-subheading">Profile</li>
                    <li><a href="{$SearchProfilePage}image/">Add New Photo/Logo</a></li>
                    <li><a href="{$SearchProfilePage}personal/">Name and Program</a></li>
                    <li><a href="{$SearchProfilePage}location/">Primary Location</a></li>
                    {if $permissions.searchsocialpage == 1}
                    <li><a href='{$SearchSocialPage}'>Social Networks</a></li>
                    {/if}
                    <li><a href="{$SearchProfilePage}pass/">Reset Password</a></li>
                  </ul>
                </li>
                {/if}

                {if $permissions.searchregionpage == 1}
                <!-- Company listing - Areas -->
                <li class="sidenav-item has-subnav">
                  <a href="#" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-desktop"></span>
                  <span class="sidenav-label">Search</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li class="sidenav-subheading">Search</li>
                    <li><a href="{$SearchRegionPage}">Nearby Areas</a></li>
                    {if $permissions.searchcategorypage == 1}
                    <li><a href="{$SearchCategoryPage}">Specialties</a></li>
                    {/if}
                  </ul>
                </li>
                {/if}

                {if $permissions.searchaboutpage == 1}
                <!-- Company listing - About -->
                <li class="sidenav-item has-subnav">
                  <a href="#" aria-haspopup="true">
                  <span class="sidenav-icon icon icon-desktop"></span>
                  <span class="sidenav-label">About</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li class="sidenav-subheading">About</li>
                    <li><a href="{$SearchCredentialPage}">Credentials</a></li>
                    <li><a href="{$SearchAboutPage}clientfocus/">Client Focus</a></li>
                    <li><a href="{$SearchAboutPage}insurance/">Finances/Insurance</a></li>
                    <li><a href='{$SearchAboutPage}description/'>Marketing Statement</a></li>
                    <li><a href="{$SearchStaffPage}">Staff</a></li>
                    <li><a href="{$SearchGroupPage}">Groups</a></li>
                    <li><a href="{$SearchTestimonialPage}">Reviews</a></li>
                  </ul>
                </li>
                {/if}

              </ul><!-- /.sidenav -->
            </nav><!-- /#sidenav -->

          </div><!-- /.custom-scrollbar -->
        </div><!-- /.layout-sidebar-body -->
      </div><!-- /.layout-sidebar -->

      <div class="layout-content">
        <div class="layout-content-body">
    {/strip}