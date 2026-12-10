<?php /* Smarty version Smarty3-RC3, created on 2026-10-27 21:07:02
         compiled from "/var/www/html/soulegria/views/templates/custom/front/header.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19060313566ae166d6490753-76114029%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7639e37047465709d403bef3e32aaa418f0a47fe' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/header.tpl',
      1 => 1793156820,
    ),
  ),
  'nocache_hash' => '19060313566ae166d6490753-76114029',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_regex_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.regex_replace.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.replace.php';
?><!doctype html>
<html class="no-js" lang="en-us">
		<head>
		<!-- Meta tags -->
		<meta charset="UTF-8" />
		<meta http-equiv="x-ua-compatible" content="ie=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2, user-scalable=yes, shrink-to-fit=no" />
		<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <link href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
" hreflang="en-us" />
		<base href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
" />
    <!-- DNS-prefetch -->
    <meta http-equiv="x-dns-prefetch-control" content="on" />
    <link rel="dns-prefetch" href="//www.google-analytics.com/analytics.js" />
    <link rel="dns-prefetch" href="//www.googletagmanager.com/gtag/js?id=<?php echo $_smarty_tpl->getVariable('GATrackingID')->value;?>
" />
    <link rel="dns-prefetch" href="//fonts.googleapis.com/css2" />
    <link rel="dns-prefetch" href="//fonts.gstatic.com" />
    <link rel="dns-prefetch" href="//kit.fontawesome.com/a811e8ed39.js" />
    <link rel="dns-prefetch" href="//kit-pro.fontawesome.com/releases/latest/css/pro-v4-shims.min.css" />
    <link rel="dns-prefetch" href="//kit-pro.fontawesome.com/releases/latest/css/pro.min.css" />
    <link rel="dns-prefetch" href="//kit-pro.fontawesome.com/algo/2/webfonts/" />
    <link rel="dns-prefetch" href="//kit-free.fontawesome.com/algo/2/webfonts/" />
    <link rel="dns-prefetch" href="//www.google.com/recaptcha/api.js" />

    <!-- Page title/meta -->
		<title><?php echo $_smarty_tpl->getVariable('title_append')->value;?>
</title>
		<?php if ($_smarty_tpl->getVariable('meta_desc')->value!=''){?><meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_desc')->value;?>
" /><?php }?>
    <?php if ($_smarty_tpl->getVariable('meta_key')->value!=''){?><meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_key')->value;?>
" /><?php }?>
    <!-- Page canonical -->
		<?php if ($_smarty_tpl->getVariable('FeedPage')->value!=''){?>
		<?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('canonical')->value,'/page\/\d+\//','');?>

		<?php }else{ ?>
		<?php echo $_smarty_tpl->getVariable('canonical')->value;?>

		<?php }?>
    <!-- Google search console verification -->
   

    <!-- Preload js files -->
    <link rel="preload" href="/assets/js/jquery-3.4.1.min.js" as="script" />
    <link rel="preload" href="/assets/js/vendor.bundle.min.js" as="script" />
    <link rel="preload" href="https://www.google-analytics.com/analytics.js" as="script" />
    <link rel="preload" href="https://www.googletagmanager.com/gtag/js?id=<?php echo $_smarty_tpl->getVariable('GATrackingID')->value;?>
" as="script" />
    <link rel="preload" href="https://kit.fontawesome.com/a811e8ed39.js" as="script" />
    <link rel="preload" href="https://www.google.com/recaptcha/api.js" as="script" />
		<?php if (($_smarty_tpl->getVariable('ArticlePage')->value!='')||$_smarty_tpl->getVariable('SubtopicPage')->value!=''||$_smarty_tpl->getVariable('TopicPage')->value!=''){?>
		<link rel="preload" href="https://platform.twitter.com/widgets.js" as="script" />
		<link rel="preload" href="//assets.pinterest.com/js/pinit.js" as="script" />
		<link rel="preload" href="https://swx.cdn.skype.com/shared/v/latest/skypewebsdk.js" as="script" />
		<?php }?>

				<!-- Favicons (place all favicons in the root html directory) -->
		<link rel="icon" href="favicon.ico" type="image/x-icon" />
		<link rel="icon" href="/favicon-32x32.png" type="image/png" sizes="32x32" />
		<link rel="icon" href="/favicon-16x16.png" type="image/png" sizes="16x16" />
		<link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180" />
		<link rel="manifest" href="/site.webmanifest" />
		<link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5" />
		<meta name="msapplication-TileColor" content="#da532c" />
		<meta name="theme-color" content="#ffffff" />

		    <!-- Font css -->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2
		?family=Nunito+Sans:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700
		&family=Amatic+SC:wght@400;700
		&family=Volkhov:ital,wght@0,400;0,700;1,400;1,700
		&display=swap" media="print" onload="this.media='all'" />

		    <!-- vendor css -->
		    <link rel="stylesheet" href="/assets/css/variables.vendor.min.css" media="print" onload="this.onload=null;this.media='all'" />
    <!-- vendor fallback (for browser issues with "onload" attribute) -->
		<noscript><link rel="stylesheet" href="/assets/css/variables.vendor.min.css"></noscript>
    <!-- global css -->
    <link rel="preload" href="/assets/css/global.min.css" as="style" onload="this.rel='stylesheet'" />
    <!-- responsive css - min-width:576px -->
    <link rel="stylesheet" href="/assets/css/responsive/responsive.min.css" media="print" onload="this.onload=null;this.media='(min-width:576px)'" />
    <!-- responsive fallback (for browser issues with "onload" attribute) -->
		<noscript><link rel="stylesheet" href="/assets/css/responsive/responsive.min.css"></noscript>
    <!-- Inline CSS styles -->
		
		<style type="text/css">
			#spinner{position:fixed;z-index:-1;top:50vh;left:0;right:0;margin:0 auto}#spinner .spinner-border{position:absolute;left:0;right:0;margin:0 auto;border-width:3px;animation-duration:0.75s}#spinner,#spinner .spinner-border.outside{width:45px;height:45px;animation-delay:.2s}#spinner .spinner-border.middle{top:.5rem;width:35px;height:35px;animation-delay:.1s}#spinner .spinner-border.inside{top:1rem;width:25px;height:25px}
		</style>
		

		<?php $_template = new Smarty_Internal_Template("custom/front/view_header_inline_css.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>

    <!-- System tools javascript (from admin area) -->
    <?php echo $_smarty_tpl->getVariable('ypixel')->value;?>


    <!-- Linked javascript -->
		<script type="text/javascript" src="/assets/js/jquery-3.4.1.min.js"></script>

    <!-- Assigned variables for templates -->
		<?php $_template = new Smarty_Internal_Template("custom/front/view_page_assigned_variables.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>

    <!-- Structured data markup (for all pages) -->
		    <?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><?php echo $_smarty_tpl->getVariable('ScriptSchemaGKG')->value;?>
<?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_home_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if ($_smarty_tpl->getVariable('ContactPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_contact_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if ($_smarty_tpl->getVariable('StaffPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_staff_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if ($_smarty_tpl->getVariable('ArticlePage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_article_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if ($_smarty_tpl->getVariable('FoundationPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_foundation_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if ($_smarty_tpl->getVariable('GeocatPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_geocategory_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if ($_smarty_tpl->getVariable('TopicPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_topicgroup_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if ($_smarty_tpl->getVariable('SubtopicPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_subtopic_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if ($_smarty_tpl->getVariable('AuthorPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_author_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if (($_smarty_tpl->getVariable('FeedPage')->value!='')&&$_smarty_tpl->getVariable('pagetype')->value=='Feed Page'){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_feed_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if (($_smarty_tpl->getVariable('FeedPage')->value!='')&&$_smarty_tpl->getVariable('pagetype')->value=='Author Feed Page'){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_author_feed_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
		<?php if (($_smarty_tpl->getVariable('FeedPage')->value!='')&&$_smarty_tpl->getVariable('pagetype')->value=='Tag Page'){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_tag_feed_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>

		    <!-- Google analytics/global site tag -->
    <?php echo $_smarty_tpl->getVariable('GATrackingScript')->value;?>

	</head>

	<!-- Begin body -->
  <body class="">

		<div id="spinner" class="" role="status">
			<span class="sr-only">Loading...</span>
			<div class="spinner-border outside text-gray"></div>
			<div class="spinner-border middle text-gray-t3"></div>
			<div class="spinner-border inside text-gray-t5"></div>
		</div>
		<script type="text/javascript">$(window).on("load", function(){$("#spinner").hide();});</script>

    <main id="main-container" class="zindex-0 animated fadeIn delay-1s bg-white">

      <!-- Main header -->
      <header class="fixed-top">

		        <!-- Begin header -->
        <section id="header-main" class="position-relative transition-linear-3 position-relative <?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?>bg-transparent<?php }else{ ?>bg-dark<?php }?>">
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
												<img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" />
												<img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" />
											</span>
											<!-- company banner logo -->
											<span class="banner-logo d-none d-md-block animated fadeIn delay-5ms">
												<img class="transition-linear-3" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" />
												<img class="transition-linear-3" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" />
											</span>
										</a><!-- /.navbar-brand -->

										<!-- Navbar text (optional call-to-action) -->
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
																						<a class="navbar-brand menu-brand d-lg-none mb-5" href="/" title="branding content">
												<!-- company name -->
												<span class="company d-inline-block font-heading font-heading--11 py-10"><?php echo smarty_modifier_replace($_smarty_tpl->getVariable('CompanyName')->value,' Name','');?>
</span>
												<!-- company banner logo -->
												<span class="banner-logo d-none animated fadeIn delay-5ms">
													<img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" />
													<img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" />
												</span>
											</a><!-- /.navbar-brand -->

																						<!-- Begin navbar -->
											<ul class="navbar-nav mr-auto ml-lg-auto">
												<?php  $_smarty_tpl->tpl_vars['menuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuData')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItem']->key => $_smarty_tpl->tpl_vars['menuItem']->value){
?>
													<?php $_smarty_tpl->tpl_vars["rootID"] = new Smarty_variable($_smarty_tpl->tpl_vars['menuItem']->value['Details']['MenuBuilderID'], null, null);?>
													<?php if ($_smarty_tpl->tpl_vars['menuItem']->value['HasChildren']){?>

														<!-- nav-item dropdown -->
														<li class="nav-item dropdown">
															<a id="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
" class="nav-link dropdown-toggle" href="#" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a>
															<!-- dropdown-menu -->
															<div class="dropdown-menu" aria-labelledby="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
">

																<?php  $_smarty_tpl->tpl_vars['menuItemChild'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['menuItem']->value['Children']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItemChild']->key => $_smarty_tpl->tpl_vars['menuItemChild']->value){
?>
																	<!-- dropdown-item -->
																	<a class="dropdown-item" href="<?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['Link'];?>
" title="navigation link">
																		<?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['DisplayText'];?>

																	</a>
																<?php }} ?><!-- /$menuItem.Children menuItemChild -->

															</div><!-- /.dropdown-menu -->
														</li><!-- /.nav-item.dropdown -->

													<?php }else{ ?>
														<!-- nav-item -->
														<li class="nav-item">
															<a class="nav-link" href="<?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a>
														</li>

													<?php }?>												<?php }} ?><!-- /$menuData menuItem -->
											</ul><!-- /.navbar-nav -->
										</div><!-- /.navbar-collapse -->
									</nav><!-- /.navbar -->

								</div><!-- /.col -->
							</div><!-- /.row -->
						</div><!-- /.container -->
					</div><!-- /.container-fluid -->

				<?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?>
					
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
					
				<?php }?>

        </section><!-- /header -->
      </header><!-- /main header -->
						<?php if (($_smarty_tpl->getVariable('HomePage')->value!='')||$_smarty_tpl->getVariable('FoundationPage')->value!=''){?><?php }else{ ?><div class="fixed-spacer"></div><?php }?>
