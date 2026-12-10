<?php /* Smarty version Smarty3-RC3, created on 2023-10-22 06:20:39
         compiled from "/var/www/html/soulegria/views/templates/custom/front/headerdemo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:126533525365351397650a26-02116887%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '86437007aba0fc14d1161bfeb1e4267c036e17c6' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/headerdemo.tpl',
      1 => 1696912505,
    ),
  ),
  'nocache_hash' => '126533525365351397650a26-02116887',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!doctype html><html class="no-js" lang="en-us"><head><!-- Meta tags --><meta charset="utf-8" /><meta http-equiv="x-ua-compatible" content="ie=edge" /><meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes, shrink-to-fit=no" /><meta http-equiv="content-type" content="text/html; charset=utf-8" /><base href="/" /><!-- DNS-prefetch --><meta http-equiv="x-dns-prefetch-control" content="on" /><link href="//www.google.com" rel="dns-prefetch" /><link href="//www.googletagmanager.com" rel="dns-prefetch" /><link href="//fonts.googleapis.com" rel="dns-prefetch" /><link href="//kit.fontawesome.com" rel="dns-prefetch" /><?php if (($_smarty_tpl->getVariable('ArticlePage')->value!='')||$_smarty_tpl->getVariable('TopicPage')->value!=''||$_smarty_tpl->getVariable('SubtopicPage')->value!=''){?><link href="//s7.addthis.com" rel="dns-prefetch" /><?php }?><link href="//schema.org" rel="dns-prefetch" /><!-- Titles, meta descrip's, & meta keywords edited in /controllers/pages/*controller.class.php --><title><?php echo $_smarty_tpl->getVariable('title_append')->value;?>
</title><?php if ($_smarty_tpl->getVariable('meta_desc')->value!=''){?><meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_desc')->value;?>
" /><?php }?><?php if ($_smarty_tpl->getVariable('meta_key')->value!=''){?><meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_key')->value;?>
" /><?php }?><!-- Page canonical --><?php echo $_smarty_tpl->getVariable('canonical')->value;?>
<!-- Google search console/webmaster tools key**key (edited in /config/dev/headerfooter.inc.php)** --><?php echo $_smarty_tpl->getVariable('GoogleSearchConsoleKey')->value;?>
<!-- Favicons (place favicons in the root html directory) --><link rel="icon" id="favicon" type="image/x-icon" href="favicon.ico" /><link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png" /><link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" /><link rel="apple-touch-icon" type="image/png" sizes="180x180" href="/apple-touch-icon.png" /><link rel="icon" type="image/png" sizes="192x192"  href="/android-chrome-192x192.png" /><link rel="icon" type="image/png" sizes="384x384"  href="/android-chrome-384x384.png" /><link rel="mask-icon" color="#5bbad5" href="/safari-pinned-tab.svg" /><link rel="manifest" href="/site.webmanifest" /><meta name="msapplication-TileImage" content="/mstile-150x150.png" /><meta name="msapplication-TileColor" content="#ffffff" /><meta name="theme-color" content="#ffffff" /><!-- Preload js files --><link rel="preload" href="/assets/js/vendor.bundle.head.js" as="script" /><link rel="preload" href="/assets/js/vendor.bundle.footer.js" as="script" /><link rel="preload" href="/assets/js/custom.js" as="script" />
		<style type="text/css">
		@font-face{font-family:'Open Sans','Montserrat','Volkhov','Lusitana','Font Awesome 5 Pro','Font Awesome 5 Brands','Font Awesome 5 Duotone';font-display:auto}
		</style>
		<!-- Linked css --><link media="all" rel="preload stylesheet" href="/assets/css/vendor.bundle.css" as="style" /><link media="all" rel="preload stylesheet" href="/assets/css/global.min.css" as="style" /><link media="all" rel="preload stylesheet" href="/assets/css/custom.min.css" as="style" /><!-- Responsive css --><link media="(min-width:576px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.sm.576.css" as="style" /><link media="(min-width:768px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.md.768.css" as="style" /><link media="(min-width:992px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.lg.992.css" as="style" /><link media="(min-width:1200px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.xl.1200.css" as="style" /><!-- Page templates css --><?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><link rel="preload stylesheet" href="/assets/css/pages/home.min.css" as="style" /><?php }?><?php if ($_smarty_tpl->getVariable('ArticlePage')->value!=''){?><link rel="preload stylesheet" href="/assets/css/pages/article.min.css" as="style" /><?php }?><?php if ($_smarty_tpl->getVariable('AuthorPage')->value!=''){?><link rel="preload stylesheet" href="/assets/css/pages/author.min.css" as="style" /><?php }?><?php if ($_smarty_tpl->getVariable('FeedPage')->value!=''){?><link rel="preload stylesheet" href="/assets/css/pages/feed.min.css" as="style" /><?php }?><?php if ($_smarty_tpl->getVariable('GeocatPage')->value!=''){?><link rel="preload stylesheet" href="/assets/css/pages/geocat.min.css" as="style" /><?php }?><?php if ($_smarty_tpl->getVariable('GlossaryPage')->value!=''){?><link rel="preload stylesheet" href="/assets/css/pages/glossary.min.css" as="style" /><?php }?><?php if ($_smarty_tpl->getVariable('FoundationPage')->value!=''){?><link rel="preload stylesheet" href="/assets/css/pages/pages.min.css" as="style" /><?php }?><?php if (($_smarty_tpl->getVariable('TopicPage')->value!='')||$_smarty_tpl->getVariable('SubtopicPage')->value!=''){?><link rel="preload stylesheet" href="/assets/css/pages/topic.min.css" as="style" /><?php }?><?php if ($_smarty_tpl->getVariable('ContactPage')->value!=''){?><link rel="preload stylesheet" href="/assets/css/pages/contact.min.css" as="style" /><?php }?><!-- System tools css parameters (home page and foundation pages) --><?php if (($_smarty_tpl->getVariable('HomePage')->value!='')||$_smarty_tpl->getVariable('FoundationPage')->value!=''){?><style type="text/css"><?php echo $_smarty_tpl->getVariable('pageDetails')->value['OtherTags'];?>
</style><?php }?><!-- System tools css parameters (from admin area) --><style type="text/css"><?php echo $_smarty_tpl->getVariable('ycss')->value;?>
</style><!-- System tools script parameters (from admin area) --><?php echo $_smarty_tpl->getVariable('ypixel')->value;?>
<!-- Linked javascript --><script type="text/javascript" src="/assets/js/vendor.bundle.head.js"></script><?php if (($_smarty_tpl->getVariable('ArticlePage')->value!='')||$_smarty_tpl->getVariable('TopicPage')->value!=''||$_smarty_tpl->getVariable('SubtopicPage')->value!=''){?><script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-59a6428f14e74fc9"></script><?php }?><!-- Structured data markup (for all pages) --><?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><?php echo $_smarty_tpl->getVariable('ScriptSchemaGKG')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardHome')->value;?>
<?php }?><?php echo $_smarty_tpl->getVariable('ScriptSchemaPages')->value;?>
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
<!-- Google analytics/global site tag**script (defined in config/clientconstants.inc.php)****tracking id (edited in /config/dev/headerfooter.inc.php)** --><?php echo $_smarty_tpl->getVariable('GATrackingScript')->value;?>
</head><!-- for header/menu variations: add class(es) to body tag: "header_dark", "sticky_header_dark",or "header_trans" (+ "light" for white text/logo) --><body class="<?php if ($_smarty_tpl->getVariable('ContactPage')->value!=''){?><?php }else{ ?>header_trans<?php }?>"><div id="main-container"><!-- Main Header --><header itemscope="" itemtype="https://schema.org/WPHeader"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Header" /><!-- Header Bottom --><div id="header"><div class="container"><div class="row align-items-center"><!-- column left --><div class="col-6 col-sm-5 col-md-4 col-lg-3 left"><!-- Logo --><div id="logo"><a href="/"><!-- edited in config/dev/pagedatadev.inc.php --><img class="header_logo lazyload" src="<?php echo $_smarty_tpl->getVariable('CompanyBannerColorSVG')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('CompanyBannerColorSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /><img class="header_logo_light lazyload" src="<?php echo $_smarty_tpl->getVariable('CompanyBannerWhiteSVG')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('CompanyBannerWhiteSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /><img class="header_sticky_logo lazyload" src="<?php echo $_smarty_tpl->getVariable('CompanyBoxLogoSVG')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('CompanyBoxLogoSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /><img class="header_sticky_logo_light lazyload" src="<?php echo $_smarty_tpl->getVariable('CompanyBoxWhiteSVG')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('CompanyBoxWhiteSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /></a></div><!-- contact (sticky) --><a class="sticky_contact" href="#contactModal" data-toggle="modal" title="Contact Us"><i class="fal fa-paper-plane"></i> Contact<span class="shows_768_inline">/Get Help</span></a></div><!-- /col 6 --><!-- column right --><div class="col-6 col-sm-7 col-md-8 col-lg-9 right"><!-- call phone (sticky) --><a class="sticky_phone" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today"><i class="fas fa-mobile-alt"></i><span class="shows_480_inline"> <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</span><span class="hides_480"> Call Us</span></a><!-- main navigation --><?php $_template = new Smarty_Internal_Template("/custom/front/menu.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- /col 9 --></div><!-- /row --></div><!-- /container --></div><!-- /header bottom --></header><!-- /main header --><?php $_template = new Smarty_Internal_Template("/custom/front/view_contact_modal.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>