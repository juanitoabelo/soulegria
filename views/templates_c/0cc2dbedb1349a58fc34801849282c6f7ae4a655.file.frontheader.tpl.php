<?php /* Smarty version Smarty3-RC3, created on 2018-03-05 14:03:16
         compiled from "/var/www/html/canopy/views/templates//custom/front/frontheader.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16033506825a9db09448eaf7-13426888%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0cc2dbedb1349a58fc34801849282c6f7ae4a655' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/frontheader.tpl',
      1 => 1520283760,
    ),
  ),
  'nocache_hash' => '16033506825a9db09448eaf7-13426888',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
?><!doctype html><html class="no-js" lang="en-us"><head><!-- Meta Tags --><meta charset="utf-8"/><meta http-equiv="x-ua-compatible" content="ie=edge"/><meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes"/><?php echo $_smarty_tpl->getVariable('DNSPrefetch')->value;?>
<!--==Edited in /config/dev/headerfooter.inc.php==--><base href="/" /><meta http-equiv="content-type" content="text/html; charset=utf-8" /><!--==Titles, Meta Descrip's, & Meta Keywords Edited in /controllers/pages/*controller.class.php==--><title><?php echo $_smarty_tpl->getVariable('title_append')->value;?>
</title><!-- Page Title --><?php if ($_smarty_tpl->getVariable('meta_desc')->value!=''){?><meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_desc')->value;?>
" /><?php }?><!-- Meta Description --><?php if ($_smarty_tpl->getVariable('meta_key')->value!=''){?><meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_key')->value;?>
" /><?php }?><!-- Meta Keywords --><?php echo $_smarty_tpl->getVariable('canonical')->value;?>
<!-- Page Canonical URL --><!--Place favicon.ico in the root html directory--><link rel="icon" id="favicon" type="image/x-icon" href="favicon.ico" /><!--==Inline CSS==-->
    <style type="text/css">

    </style>
    
    <!-- HOME PAGE STYLES -->
    <style type="text/css">

    </style>
    <!--==System Tools CSS Parameters (From Admin Area)==--><?php echo $_smarty_tpl->getVariable('ycss')->value;?>
<!--==CSS Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('HeaderFrontCSS')->value;?>
<!--==FAVICONS==--><!--Place the following icons in /html/favicons/ directory--><link rel="icon" type="image/png" sizes="16x16" href="/favicons/favicon-16x16.png" /><link rel="icon" type="image/png" sizes="32x32" href="/favicons/favicon-32x32.png" /><link rel="icon" type="image/png" sizes="96x96" href="/favicons/favicon-96x96.png" /><link rel="icon" type="image/png" sizes="192x192"  href="/favicons/android-icon-192x192.png" /><link rel="apple-touch-icon" sizes="57x57" href="/favicons/apple-icon-57x57.png" /><link rel="apple-touch-icon" sizes="72x72" href="/favicons/apple-icon-72x72.png" /><link rel="apple-touch-icon" sizes="76x76" href="/favicons/apple-icon-76x76.png" /><link rel="apple-touch-icon" sizes="114x114" href="/favicons/apple-icon-114x114.png" /><link rel="apple-touch-icon" sizes="120x120" href="/favicons/apple-icon-120x120.png" /><link rel="apple-touch-icon" sizes="144x144" href="/favicons/apple-icon-144x144.png" /><link rel="apple-touch-icon" sizes="152x152" href="/favicons/apple-icon-152x152.png" /><link rel="apple-touch-icon" sizes="180x180" href="/favicons/apple-icon-180x180.png" /><link rel="mask-icon" href="/favicons/safari-pinned-tab.svg" color="#5bbad5" /><link rel="manifest" href="/favicons/manifest.json" /><meta name="msapplication-TileColor" content="#ffffff" /><meta name="msapplication-TileImage" content="/favicons/ms-icon-144x144.png" /><meta name="theme-color" content="#222222" /><!-- Android 5.0 Tab Color --><!--==System Tools Script Parameters (From Admin Area)==--><?php echo $_smarty_tpl->getVariable('ypixel')->value;?>
<!--==Javascript Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('HeaderFrontJavascript')->value;?>
<!--==Webmaster Tools Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('GoogleSearchConsoleKey')->value;?>
<!--==Structured Data Markup (Schema) for All Pages==--><?php echo $_smarty_tpl->getVariable('ScriptSchemaGKG')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaPages')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGPages')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardPages')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaArticle')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGArticle')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardArticle')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaGeoCat')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGGeoCat')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardGeoCat')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaTopicGroup')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGTopicGroup')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardTopicGroup')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaTopic')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGTopic')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardTopic')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGFeed')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardFeed')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaGlossary')->value;?>
<!-- /schema --></head><!-- ================================================== * ================================================== ///*** FOR ANY INSTANCE OF CLIENT NAME, PHONE#, EMAIL, OR STREET ADDRESS - PLEASE USE THE FOLLOWING DATA TAGS ***<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
/// =================================================== * ================================================= --><body class=""><!--[if lt IE 10]><p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p><![endif]--><div id="main-container"><!-- Main Header --><header itemscope="" itemtype="https://schema.org/WPHeader"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Header" /><!--=== HEADER TOP ===--><div id="header-top"><div class="container"><div class="row"><!-- Col 8 --><div class="col-sm-12 col-md-8"><div class="widget widget-contact"><ul><!-- Company Name - Slogan --><li class="company"><span><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</span><i><?php echo $_smarty_tpl->getVariable('CompanySlogan')->value;?>
</i></li><!-- Contact Info --><li class="phone"><span class="hidden-xs hidden-sm"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</span><a class="visible-xs visible-sm" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="email"><a href="mailto:<?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
"><?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
</a></li></ul></div></div><!-- /col 8 --><!-- Col 4 --><div class="col-sm-12 col-md-4"><!-- Social Media Icons --><div class="widget widget-social"><div class="social-media"><a href="<?php echo smarty_modifier_default($_smarty_tpl->getVariable('SocMedFacebookFull')->value,'');?>
" rel="nofollow" target="_blank" class="facebook"><i class="fa fa-facebook"></i></a><a href="<?php echo smarty_modifier_default($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'');?>
" rel="nofollow" target="_blank" class="twitter"><i class="fa fa-twitter"></i></a><a href="<?php echo smarty_modifier_default($_smarty_tpl->getVariable('SocMedGoogle')->value,'');?>
" rel="nofollow" target="_blank" class="google"><i class="fa fa-google-plus"></i></a><a href="<?php echo smarty_modifier_default($_smarty_tpl->getVariable('SocMedYouTube')->value,'');?>
" rel="nofollow" target="_blank" class="youtube"><i class="fa fa-youtube-play"></i></a><a href="<?php echo smarty_modifier_default($_smarty_tpl->getVariable('SocMedLinkedin')->value,'');?>
" rel="nofollow" target="_blank" class="linkedin"><i class="fa fa-linkedin"></i></a></div></div><!-- /social icons --></div><!-- /col 4 --></div><!-- /row --></div><!-- /container --></div><!-- /header top --><!--=== HEADER BOTTOM ===--><div id="header"><div class="container"><div class="row"><!-- Column Left --><div class="col-xs-6 col-sm-6 col-md-3 col-lg-3"><!-- Logo --><div id="logo"><a href="/"><img class="header_logo" src="<?php echo $_smarty_tpl->getVariable('HeaderLogoLG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('HeaderLogoAlt')->value;?>
" /><img class="sticky_header_logo" src="/img/logo-header-sticky.svg" alt="<?php echo $_smarty_tpl->getVariable('HeaderLogoAlt')->value;?>
" /></a></div><!-- Contact (Sticky) --><a class="sticky_contact" href="/about" title="Contact Us">Contact Us</a></div><!-- /col 6 --><!-- Column Right --><div class="col-xs-6 col-sm-6 col-md-9 col-lg-9"><!-- Call Phone (Sticky) --><a class="sticky_phone" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today">Call</a><!-- Main Navigation --><?php $_template = new Smarty_Internal_Template("/custom/front/menu.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- /col 9 --></div><!-- /row --></div><!-- /container --></div><!-- /header bottom --></header><!-- /main header -->