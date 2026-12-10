<?php /* Smarty version Smarty3-RC3, created on 2020-11-13 15:08:22
         compiled from "/var/www/html/canopy/views/templates/custom/front/header.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15925834025faf03d6244928-92844374%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9e8dc06acec6fdae8baabfa2e0e3d70373c0d1b8' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/header.tpl',
      1 => 1605119629,
    ),
  ),
  'nocache_hash' => '15925834025faf03d6244928-92844374',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_regex_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.regex_replace.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
?><!doctype html><html class="no-js" lang="en-us">	<head><!-- Meta tags --><meta charset="UTF-8" /><meta http-equiv="x-ua-compatible" content="ie=edge" /><meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2, user-scalable=yes, shrink-to-fit=no" /><meta http-equiv="content-type" content="text/html; charset=UTF-8" /><link href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
" hreflang="en-us" /><base href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
" /><!-- DNS-prefetch --><meta http-equiv="x-dns-prefetch-control" content="on" /><link rel="dns-prefetch" href="//www.google-analytics.com/analytics.js" /><link rel="dns-prefetch" href="//www.googletagmanager.com/gtag/js?id=<?php echo $_smarty_tpl->getVariable('GATrackingID')->value;?>
" /><link rel="dns-prefetch" href="//fonts.googleapis.com/css2" /><link rel="dns-prefetch" href="//fonts.gstatic.com" /><link rel="dns-prefetch" href="//kit.fontawesome.com/a811e8ed39.js" /><link rel="dns-prefetch" href="//kit-pro.fontawesome.com/releases/latest/css/pro-v4-shims.min.css" /><link rel="dns-prefetch" href="//kit-pro.fontawesome.com/releases/latest/css/pro.min.css" /><link rel="dns-prefetch" href="//kit-pro.fontawesome.com/algo/2/webfonts/" /><link rel="dns-prefetch" href="//kit-free.fontawesome.com/algo/2/webfonts/" /><link rel="dns-prefetch" href="//www.google.com/recaptcha/api.js" /><!-- Remove after site launch --><meta name="robots" content="noindex" /><!-- Page title/meta --><title><?php echo $_smarty_tpl->getVariable('title_append')->value;?>
</title><?php if ($_smarty_tpl->getVariable('meta_desc')->value!=''){?><meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_desc')->value;?>
" /><?php }?><?php if ($_smarty_tpl->getVariable('meta_key')->value!=''){?><meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_key')->value;?>
" /><?php }?><!-- Page canonical --><?php if ($_smarty_tpl->getVariable('FeedPage')->value!=''){?><?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('canonical')->value,'/page\/\d+\//','');?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('canonical')->value;?>
<?php }?><!-- Google search console verification --><?php echo $_smarty_tpl->getVariable('GoogleSearchConsoleKey')->value;?>
<!-- Preload js files --><link rel="preload" href="/assets/js/jquery-3.4.1.min.js" as="script" /><link rel="preload" href="/assets/js/vendor.bundle.min.js" as="script" /><link rel="preload" href="https://www.google-analytics.com/analytics.js" as="script" /><link rel="preload" href="https://www.googletagmanager.com/gtag/js?id=<?php echo $_smarty_tpl->getVariable('GATrackingID')->value;?>
" as="script" /><link rel="preload" href="https://kit.fontawesome.com/a811e8ed39.js" as="script" /><link rel="preload" href="https://www.google.com/recaptcha/api.js" as="script" /><?php if (($_smarty_tpl->getVariable('ArticlePage')->value!='')||$_smarty_tpl->getVariable('SubtopicPage')->value!=''||$_smarty_tpl->getVariable('TopicPage')->value!=''){?><link rel="preload" href="https://platform.twitter.com/widgets.js" as="script" /><link rel="preload" href="//assets.pinterest.com/js/pinit.js" as="script" /><link rel="preload" href="https://swx.cdn.skype.com/shared/v/latest/skypewebsdk.js" as="script" /><?php }?>		<!-- Favicons (place all favicons in the root html directory) --><link rel="icon" href="favicon.ico" type="image/x-icon" /><link rel="icon" href="/favicon-32x32.png" type="image/png" sizes="32x32" /><link rel="icon" href="/favicon-16x16.png" type="image/png" sizes="16x16" /><link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180" /><link rel="manifest" href="/site.webmanifest" /><link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5" /><meta name="msapplication-TileColor" content="#da532c" /><meta name="theme-color" content="#ffffff" />    <!-- Font css --><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&family=Volkhov:ital,wght@0,400;0,700;1,400;1,700&family=Open+Sans+Condensed:wght@300;700&family=Kaushan+Script&display=swap" media="print" onload="this.media='all'" />    <!-- vendor css -->    <link rel="stylesheet" href="/assets/css/variables.vendor.min.css" media="print" onload="this.onload=null;this.media='all'" /><!-- vendor fallback (for browser issues with "onload" attribute) --><noscript><link rel="stylesheet" href="/assets/css/variables.vendor.min.css"></noscript><!-- global css --><link rel="preload" href="/assets/css/global.min.css" as="style" onload="this.rel='stylesheet'" /><!-- responsive css - min-width:576px --><link rel="stylesheet" href="/assets/css/responsive/responsive.min.css" media="print" onload="this.onload=null;this.media='(min-width:576px)'" /><!-- responsive fallback (for browser issues with "onload" attribute) --><noscript><link rel="stylesheet" href="/assets/css/responsive/responsive.min.css"></noscript><!-- Inline CSS styles -->
		<style type="text/css">
			#spinner{position:fixed;z-index:-1;top:50vh;left:0;right:0;margin:0 auto}#spinner .spinner-border{position:absolute;left:0;right:0;margin:0 auto;border-width:3px;animation-duration:0.75s}#spinner,#spinner .spinner-border.outside{width:45px;height:45px;animation-delay:.2s}#spinner .spinner-border.middle{top:.5rem;width:35px;height:35px;animation-delay:.1s}#spinner .spinner-border.inside{top:1rem;width:25px;height:25px}
		</style>
		<?php $_template = new Smarty_Internal_Template("custom/front/view_header_inline_css.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><!-- System tools javascript (from admin area) --><?php echo $_smarty_tpl->getVariable('ypixel')->value;?>
<!-- Linked javascript --><script type="text/javascript" src="/assets/js/jquery-3.4.1.min.js"></script><!-- Assigned variables for templates --><?php $_template = new Smarty_Internal_Template("custom/front/view_page_assigned_variables.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><!-- Structured data markup (for all pages) -->    <?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><?php echo $_smarty_tpl->getVariable('ScriptSchemaGKG')->value;?>
<?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_home_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if ($_smarty_tpl->getVariable('ContactPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_contact_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if ($_smarty_tpl->getVariable('StaffPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_staff_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if ($_smarty_tpl->getVariable('ArticlePage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_article_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if ($_smarty_tpl->getVariable('FoundationPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_foundation_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if ($_smarty_tpl->getVariable('GeocatPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_geocategory_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if ($_smarty_tpl->getVariable('TopicPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_topicgroup_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if ($_smarty_tpl->getVariable('SubtopicPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_subtopic_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if ($_smarty_tpl->getVariable('AuthorPage')->value!=''){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_author_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if (($_smarty_tpl->getVariable('FeedPage')->value!='')&&$_smarty_tpl->getVariable('pagetype')->value=='Feed Page'){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_feed_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if (($_smarty_tpl->getVariable('FeedPage')->value!='')&&$_smarty_tpl->getVariable('pagetype')->value=='Author Feed Page'){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_author_feed_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php if (($_smarty_tpl->getVariable('FeedPage')->value!='')&&$_smarty_tpl->getVariable('pagetype')->value=='Tag Page'){?><?php $_template = new Smarty_Internal_Template("custom/front/markup/view_markup_tag_feed_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>    <!-- Google analytics/global site tag --><?php echo $_smarty_tpl->getVariable('GATrackingScript')->value;?>
</head><!-- Begin body --><body class=""><div id="spinner" class="" role="status"><span class="sr-only">Loading...</span><div class="spinner-border outside text-gray"></div><div class="spinner-border middle text-gray-t3"></div><div class="spinner-border inside text-gray-t5"></div></div><script type="text/javascript">$(window).on("load", function(){$("#spinner").hide();});</script><main id="main-container" class="zindex-0 animated fadeIn delay-1s bg-white"><!-- Main header -->      <header class="">        <!-- Begin header --><section id="header-main" class="position-relative shadow-sm"><div class="container-fluid px-0"><div class="container"><!-- row --><div class="row align-items-center"><!-- column --><div class="col-12"><!-- Tabbed content (for header variations) --><div class="tab-content"><!-- Tab Pane - Header style-1 --><div class="tab-pane fade show active" id="header_tab_1" aria-labelledby="header-tab-1" role="tabpanel"><!-- Begin Header style-1 navigation -->											<nav id="header-1" class="navbar navbar-expand-lg navbar-light" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Main navigation" /><!-- Menu button --><button class="navbar-toggler" data-target="#headerNav-1" aria-controls="headerNav-1" data-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation" type="button"><i class="far fa-bars"></i></button><!-- Navbar brand -->												<a class="navbar-brand bar-brand mr-auto tap-target-15" href="/" title="branding content"><!-- company box logo (lg screen only) --><span class="box-logo animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span><!-- company name --><span class="company d-inline-block font-heading font-heading--12"><?php echo smarty_modifier_replace($_smarty_tpl->getVariable('CompanyName')->value,' Name','');?>
</span><!-- company banner logo --><span class="banner-logo d-none animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span></a><!-- /.navbar-brand --><!-- Navbar text (optional call-to-action) --><span class="navbar-text d-none d-sm-block ml-15"><a class="d-block tap-target-17" href="#" title="call to action">Action item</a></span>												<span class="navbar-text dark-header d-block ml-15"><a class="btn btn-gray btn-sm rounded-pill" href="javascript:void(0)" title="View dark header">View "dark"</a></span><span class="navbar-text light-header d-none ml-15"><a class="btn btn-light btn-sm rounded-pill" href="javascript:void(0)" title="View light header">View "light"</a></span><!-- Navbar collapse --><div id="headerNav-1" class="navbar-collapse collapse mt-20 mt-lg-0"><!-- Navbar brand (mobile screen only) -->													<a class="navbar-brand menu-brand mb-5" href="/" title="branding content"><!-- company name --><span class="company d-none font-heading font-heading--11 py-10"><?php echo smarty_modifier_replace($_smarty_tpl->getVariable('CompanyName')->value,' Name','');?>
</span><!-- company banner logo --><span class="banner-logo animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span></a><!-- /.navbar-brand -->													<!-- Begin navbar --><ul class="navbar-nav mr-auto"><?php  $_smarty_tpl->tpl_vars['menuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuData')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItem']->key => $_smarty_tpl->tpl_vars['menuItem']->value){
?><?php $_smarty_tpl->tpl_vars["rootID"] = new Smarty_variable($_smarty_tpl->tpl_vars['menuItem']->value['Details']['MenuBuilderID'], null, null);?><?php if ($_smarty_tpl->tpl_vars['menuItem']->value['HasChildren']){?><!-- nav-item dropdown --><li class="nav-item dropdown"><a id="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
" class="nav-link dropdown-toggle" href="javascript:void(0)" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a><!-- dropdown-menu --><div class="dropdown-menu" aria-labelledby="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
"><?php  $_smarty_tpl->tpl_vars['menuItemChild'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['menuItem']->value['Children']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItemChild']->key => $_smarty_tpl->tpl_vars['menuItemChild']->value){
?><!-- dropdown-item --><a class="dropdown-item" href="<?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['DisplayText'];?>
</a><?php }} ?><!-- /$menuItem.Children menuItemChild --></div><!-- /.dropdown-menu --></li><!-- /.nav-item.dropdown --><?php }else{ ?><!-- nav-item --><li class="nav-item"><a class="nav-link" href="<?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a></li><?php }?>														<?php }} ?><!-- /$menuData menuItem --></ul><!-- /.navbar-nav --></div><!-- /.navbar-collapse --></nav><!-- /.navbar --></div><!-- /.tab-pane --><!-- Tab Pane - Header style-2 --><div class="tab-pane fade" id="header_tab_2" aria-labelledby="header-tab-2" role="tabpanel"><!-- Begin Header style-2 navigation -->											<nav id="header-2" class="navbar navbar-expand-lg navbar-light" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Main navigation" /><!-- Menu button --><button class="navbar-toggler" data-target="#headerNav-2" aria-controls="headerNav-2" data-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation" type="button"><i class="far fa-bars"></i></button><!-- Navbar brand -->												<a class="navbar-brand bar-brand mr-auto tap-target-15" href="/" title="branding content"><!-- company box logo (lg screen only) --><span class="box-logo d-none animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span><!-- company name --><span class="company d-none font-heading font-heading--12"><?php echo smarty_modifier_replace($_smarty_tpl->getVariable('CompanyName')->value,' Name','');?>
</span><!-- company banner logo --><span class="banner-logo d-block animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span></a><!-- /.navbar-brand --><!-- Navbar text (optional call-to-action) --><span class="navbar-text d-none d-sm-block ml-15"><a class="d-block tap-target-17" href="#" title="call to action">Action item</a></span>												<span class="navbar-text dark-header d-block ml-15"><a class="btn btn-gray btn-sm rounded-pill" href="javascript:void(0)" title="View dark header">View "dark"</a></span><span class="navbar-text light-header d-none ml-15"><a class="btn btn-light btn-sm rounded-pill" href="javascript:void(0)" title="View light header">View "light"</a></span><!-- Navbar collapse --><div id="headerNav-2" class="navbar-collapse collapse mt-20 mt-lg-0"><!-- Navbar brand (mobile screen only) -->													<a class="navbar-brand menu-brand mb-5" href="/" title="branding content"><!-- company name --><span class="company d-inline-block font-heading font-heading--11 py-10"><?php echo smarty_modifier_replace($_smarty_tpl->getVariable('CompanyName')->value,' Name','');?>
</span><!-- company banner logo --><span class="banner-logo d-none animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span></a><!-- /.navbar-brand -->													<!-- Begin navbar --><ul class="navbar-nav mr-auto"><?php  $_smarty_tpl->tpl_vars['menuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuData')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItem']->key => $_smarty_tpl->tpl_vars['menuItem']->value){
?><?php $_smarty_tpl->tpl_vars["rootID"] = new Smarty_variable($_smarty_tpl->tpl_vars['menuItem']->value['Details']['MenuBuilderID'], null, null);?><?php if ($_smarty_tpl->tpl_vars['menuItem']->value['HasChildren']){?><!-- nav-item dropdown --><li class="nav-item dropdown"><a id="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
" class="nav-link dropdown-toggle" href="#" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a><!-- dropdown-menu --><div class="dropdown-menu" aria-labelledby="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
"><?php  $_smarty_tpl->tpl_vars['menuItemChild'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['menuItem']->value['Children']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItemChild']->key => $_smarty_tpl->tpl_vars['menuItemChild']->value){
?><!-- dropdown-item --><a class="dropdown-item" href="<?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['DisplayText'];?>
</a><?php }} ?><!-- /$menuItem.Children menuItemChild --></div><!-- /.dropdown-menu --></li><!-- /.nav-item.dropdown --><?php }else{ ?><!-- nav-item --><li class="nav-item"><a class="nav-link" href="<?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a></li><?php }?>														<?php }} ?><!-- /$menuData menuItem --></ul><!-- /.navbar-nav --></div><!-- /.navbar-collapse --></nav><!-- /.navbar --></div><!-- /.tab-pane --><!-- Tab Pane - Header style-3 --><div class="tab-pane fade" id="header_tab_3" aria-labelledby="header-tab-3" role="tabpanel"><!-- Begin Header style-3 navigation -->											<nav id="header-3" class="navbar navbar-expand-lg navbar-light" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Main navigation" /><!-- Navbar brand -->												<a class="navbar-brand bar-brand mr-auto tap-target-15" href="/" title="branding content"><!-- company box logo (lg screen only) --><span class="box-logo animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span><!-- company name --><span class="company d-inline-block font-heading font-heading--12"><?php echo smarty_modifier_replace($_smarty_tpl->getVariable('CompanyName')->value,' Name','');?>
</span><!-- company banner logo --><span class="banner-logo d-none animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span></a><!-- /.navbar-brand --><!-- Navbar text (optional call-to-action) --><span class="navbar-text d-none d-sm-block ml-15"><a class="d-block tap-target-17" href="#" title="call to action">Action item</a></span>												<span class="navbar-text dark-header d-block ml-15"><a class="btn btn-gray btn-sm rounded-pill" href="javascript:void(0)" title="View dark header">View "dark"</a></span><span class="navbar-text light-header d-none ml-15"><a class="btn btn-light btn-sm rounded-pill" href="javascript:void(0)" title="View light header">View "light"</a></span><!-- Menu button --><button class="navbar-toggler ml-auto ml-sm-20 pr-4 pl-20" data-target="#headerNav-3" aria-controls="headerNav-3" data-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation" type="button"><i class="far fa-bars"></i></button><!-- Navbar collapse --><div id="headerNav-3" class="navbar-collapse collapse mt-20 mt-lg-0"><!-- Navbar brand (mobile screen only) -->													<a class="navbar-brand menu-brand d-lg-none mb-5" href="/" title="branding content"><!-- company name --><span class="company d-none font-heading font-heading--11 py-10"><?php echo smarty_modifier_replace($_smarty_tpl->getVariable('CompanyName')->value,' Name','');?>
</span><!-- company banner logo --><span class="banner-logo animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span></a><!-- /.navbar-brand -->													<!-- Begin navbar --><ul class="navbar-nav mr-auto ml-lg-auto"><?php  $_smarty_tpl->tpl_vars['menuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuData')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItem']->key => $_smarty_tpl->tpl_vars['menuItem']->value){
?><?php $_smarty_tpl->tpl_vars["rootID"] = new Smarty_variable($_smarty_tpl->tpl_vars['menuItem']->value['Details']['MenuBuilderID'], null, null);?><?php if ($_smarty_tpl->tpl_vars['menuItem']->value['HasChildren']){?><!-- nav-item dropdown --><li class="nav-item dropdown"><a id="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
" class="nav-link dropdown-toggle" href="#" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a><!-- dropdown-menu --><div class="dropdown-menu" aria-labelledby="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
"><?php  $_smarty_tpl->tpl_vars['menuItemChild'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['menuItem']->value['Children']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItemChild']->key => $_smarty_tpl->tpl_vars['menuItemChild']->value){
?><!-- dropdown-item --><a class="dropdown-item" href="<?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['DisplayText'];?>
</a><?php }} ?><!-- /$menuItem.Children menuItemChild --></div><!-- /.dropdown-menu --></li><!-- /.nav-item.dropdown --><?php }else{ ?><!-- nav-item --><li class="nav-item"><a class="nav-link" href="<?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a></li><?php }?>														<?php }} ?><!-- /$menuData menuItem --></ul><!-- /.navbar-nav --></div><!-- /.navbar-collapse --></nav><!-- /.navbar --></div><!-- /.tab-pane --><!-- Tab Pane - Header style-4 --><div class="tab-pane fade" id="header_tab_4" aria-labelledby="header-tab-4" role="tabpanel"><!-- Begin Header style-4 navigation -->											<nav id="header-4" class="navbar navbar-expand-lg navbar-light" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Main navigation" /><!-- Navbar brand -->												<a class="navbar-brand bar-brand mr-auto tap-target-15" href="/" title="branding content"><!-- company box logo (lg screen only) --><span class="box-logo d-none animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BoxLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span><!-- company name --><span class="company d-none font-heading font-heading--12"><?php echo smarty_modifier_replace($_smarty_tpl->getVariable('CompanyName')->value,' Name','');?>
</span><!-- company banner logo --><span class="banner-logo d-block animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span></a><!-- /.navbar-brand --><!-- Navbar text (optional call-to-action) --><span class="navbar-text d-none d-sm-block ml-15"><a class="d-block tap-target-17" href="#" title="call to action">Action item</a></span>												<span class="navbar-text dark-header d-block ml-15"><a class="btn btn-gray btn-sm rounded-pill" href="javascript:void(0)" title="View dark header">View "dark"</a></span><span class="navbar-text light-header d-none ml-15"><a class="btn btn-light btn-sm rounded-pill" href="javascript:void(0)" title="View light header">View "light"</a></span><!-- Menu button --><button class="navbar-toggler ml-auto ml-sm-20 pr-4 pl-20" data-target="#headerNav-4" aria-controls="headerNav-4" data-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation" type="button"><i class="far fa-bars"></i></button><!-- Navbar collapse --><div id="headerNav-4" class="navbar-collapse collapse mt-20 mt-lg-0"><!-- Navbar brand (mobile screen only) -->													<a class="navbar-brand menu-brand d-lg-none mb-5" href="/" title="branding content"><!-- company name --><span class="company d-inline-block font-heading font-heading--11 py-10"><?php echo smarty_modifier_replace($_smarty_tpl->getVariable('CompanyName')->value,' Name','');?>
</span><!-- company banner logo --><span class="banner-logo d-none animated fadeIn delay-5ms"><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="" src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></span></a><!-- /.navbar-brand -->													<!-- Begin navbar --><ul class="navbar-nav mr-auto ml-lg-auto"><?php  $_smarty_tpl->tpl_vars['menuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuData')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItem']->key => $_smarty_tpl->tpl_vars['menuItem']->value){
?><?php $_smarty_tpl->tpl_vars["rootID"] = new Smarty_variable($_smarty_tpl->tpl_vars['menuItem']->value['Details']['MenuBuilderID'], null, null);?><?php if ($_smarty_tpl->tpl_vars['menuItem']->value['HasChildren']){?><!-- nav-item dropdown --><li class="nav-item dropdown"><a id="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
" class="nav-link dropdown-toggle" href="#" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a><!-- dropdown-menu --><div class="dropdown-menu" aria-labelledby="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
"><?php  $_smarty_tpl->tpl_vars['menuItemChild'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['menuItem']->value['Children']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItemChild']->key => $_smarty_tpl->tpl_vars['menuItemChild']->value){
?><!-- dropdown-item --><a class="dropdown-item" href="<?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['DisplayText'];?>
</a><?php }} ?><!-- /$menuItem.Children menuItemChild --></div><!-- /.dropdown-menu --></li><!-- /.nav-item.dropdown --><?php }else{ ?><!-- nav-item --><li class="nav-item"><a class="nav-link" href="<?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a></li><?php }?>														<?php }} ?><!-- /$menuData menuItem --></ul><!-- /.navbar-nav --></div><!-- /.navbar-collapse --></nav><!-- /.navbar --></div><!-- /.tab-pane --></div><!-- /.tab-content --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></div><!-- /.container-fluid -->					<?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><!-- Nav Tabs btn-group --><div id="tab-group" class="nav btn-group bottom-n50 bottom-sm-n40 px-5 px-sm-dynamic" aria-label="header options" role="tablist"><a class="btn active" href="#header_tab_1" id="header-tab-1" data-toggle="tab" aria-controls="header-tab-1" aria-selected="true" role="tab">Header 1</a><a class="btn" href="#header_tab_2" id="header-tab-2" data-toggle="tab" aria-controls="header-tab-2" aria-selected="true" role="tab">Header 2</a><a class="btn" href="#header_tab_3" id="header-tab-3" data-toggle="tab" aria-controls="header-tab-3" aria-selected="true" role="tab">Header 3</a><a class="btn" href="#header_tab_4" id="header-tab-4" data-toggle="tab" aria-controls="header-tab-4" aria-selected="true" role="tab">Header 4</a></div><!-- /.btn-group --><?php }?>
					<script type="text/javascript">
						// for header options btn clicks
						$("#tab-group .btn").click(function () {
							$("#header-main").addClass("bg-white");
							$("#header-main").removeClass("bg-dark");
							$(".navbar").addClass("navbar-light");
							$(".navbar").removeClass("navbar-dark");
							$(".navbar-text.dark-header").removeClass("d-none");
							$(".navbar-text.dark-header").addClass("d-block");
							$(".navbar-text.light-header").removeClass("d-block");
							$(".navbar-text.light-header").addClass("d-none")
						});
						$(".navbar-text.dark-header").click(function () {
							$(this).removeClass("d-block");
							$(this).addClass("d-none");
							$(".navbar-text.light-header").removeClass("d-none");
							$(".navbar-text.light-header").addClass("d-block");
							$("#header-main").removeClass("bg-white");
							$("#header-main").addClass("bg-dark");
							$(".navbar").removeClass("navbar-light");
							$(".navbar").addClass("navbar-dark")
						});
						$(".navbar-text.light-header").click(function () {
							$(this).removeClass("d-block");
							$(this).addClass("d-none");
							$(".navbar-text.dark-header").removeClass("d-none");
							$(".navbar-text.dark-header").addClass("d-block");
							$("#header-main").removeClass("bg-dark");
							$("#header-main").addClass("bg-white");
							$(".navbar").removeClass("navbar-dark");
							$(".navbar").addClass("navbar-light")
						});
					</script>
					</section><!-- /header --></header><!-- /main header -->			<div class="fixed-spacer"></div>