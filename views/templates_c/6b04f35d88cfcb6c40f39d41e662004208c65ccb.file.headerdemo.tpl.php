<?php /* Smarty version Smarty3-RC3, created on 2019-07-10 11:55:08
         compiled from "/var/www/html/cdp/views/templates//custom/front/headerdemo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14570660555d26267c17b038-12359289%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6b04f35d88cfcb6c40f39d41e662004208c65ccb' => 
    array (
      0 => '/var/www/html/cdp/views/templates//custom/front/headerdemo.tpl',
      1 => 1562781294,
    ),
  ),
  'nocache_hash' => '14570660555d26267c17b038-12359289',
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
<!-- Favicons (place favicons in the root html directory) --><link rel="icon" id="favicon" type="image/x-icon" href="favicon.ico" /><link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png" /><link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" /><link rel="apple-touch-icon" type="image/png" sizes="180x180" href="/apple-touch-icon.png" /><link rel="icon" type="image/png" sizes="192x192"  href="/android-chrome-192x192.png" /><link rel="icon" type="image/png" sizes="384x384"  href="/android-chrome-384x384.png" /><meta name="msapplication-TileImage" content="/mstile-150x150.png" /><meta name="msapplication-TileColor" content="#ffffff" /><link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5" /><link rel="manifest" href="/site.webmanifest" /><meta name="theme-color" content="#ffffff" /><!-- Preload js files --><link rel="preload" href="/assets/js/vendor.bundle.head.js" as="script" /><link rel="preload" href="/assets/js/vendor.bundle.footer.js" as="script" /><link rel="preload" href="/assets/js/custom.js" as="script" />
		<style type="text/css">
		@font-face{font-family:'Open Sans','Montserrat','Volkhov','Lusitana','Font Awesome 5 Pro','Font Awesome 5 Brands';font-display:auto}
		</style>
		<!-- Linked css --><link media="all" rel="preload stylesheet" href="/assets/css/vendor.bundle.css" as="style" /><link media="all" rel="preload stylesheet" href="/assets/css/global.min.css" as="style" /><link media="all" rel="preload stylesheet" href="/assets/css/custom.min.css" as="style" /><link media="screen and (min-width:576px) and (max-width:767.98px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.sm.576.css" as="style" /><link media="screen and (min-width:768px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.md.768.css" as="style" /><link media="screen and (min-width:992px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.lg.992.css" as="style" /><link media="screen and (min-width:1200px)" rel="preload stylesheet" href="/assets/css/responsive/responsive.xl.1200.css" as="style" /><!-- Page template css --><link rel="preload stylesheet" href="/assets/css/pages/home.min.css" as="style" /><link rel="preload stylesheet" href="/assets/css/pages/demo.min.css" as="style" /><!-- System tools css parameters (home page and foundation pages) --><?php if (($_smarty_tpl->getVariable('HomePage')->value!='')||$_smarty_tpl->getVariable('FoundationPage')->value!=''){?><style type="text/css"><?php echo $_smarty_tpl->getVariable('pageDetails')->value['OtherTags'];?>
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
</head><!-- for header/menu variations: add class(es) to body tag: header_dark, header_trans menu_trans, menu_radius --><body class=""><div id="main-container"><!-- Main Header --><header itemscope="" itemtype="https://schema.org/WPHeader"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Header" /><!-- Header Top | to make header-top light, add class: light --><div id="header-top" class=""><div class="container"><div class="row align-items-center"><!-- Col left --><div class="col-12 col-lg-9 left"><div class="widget widget-contact"><ul><!-- company name - slogan --><li class="company"><span><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</span>                    </li><!-- contact info --><li class="email"><a href="#contactModal" data-toggle="modal"><i class="fal fa-paper-plane shows_992_inlineblock"></i> Contact Us<span class="show_576_inline show_768_inline">/Get Help</span></a></li><li class="phone"><a href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today"><i class="fal fa-phone shows_992_inlineblock"></i> <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li></ul></div></div><!-- /col left --><!-- Col right --><div class="col-12 col-lg-3 right"><!-- Social Media Icons --><div class="widget widget-social"><!-- login button --><div class="login_wrap shows_992"><a class="login" href="/login/" target="_blank"><i class="far fa-sign-in"></i> LOGIN</a></div><!-- Social Icons List --><div class="social-media hides_992"><!-- facebook --><?php if ($_smarty_tpl->getVariable('SocMedFacebookFull')->value!=''){?><a class="facebook" href="<?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-facebook-f"></i></a><?php }?><!-- twitter --><?php if ($_smarty_tpl->getVariable('SocMedTwitterFull')->value!=''){?><a class="twitter" href="<?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-twitter"></i></a><?php }?><!-- instagram --><?php if ($_smarty_tpl->getVariable('SocMedInstagram')->value!=''){?><a class="instagram" href="<?php echo $_smarty_tpl->getVariable('SocMedInstagram')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-instagram"></i></a><?php }?><!-- pinterest --><?php if ($_smarty_tpl->getVariable('SocMedPinterest')->value!=''){?><a class="pinterest" href="<?php echo $_smarty_tpl->getVariable('SocMedPinterest')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-pinterest-p"></i></a><?php }?><!-- youtube --><?php if ($_smarty_tpl->getVariable('SocMedYouTube')->value!=''){?><a class="youtube" href="<?php echo $_smarty_tpl->getVariable('SocMedYouTube')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-youtube"></i></a><?php }?><!-- linkedin --><?php if ($_smarty_tpl->getVariable('SocMedLinkedin')->value!=''){?><a class="linkedin" href="<?php echo $_smarty_tpl->getVariable('SocMedLinkedin')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-linkedin-in"></i></a><?php }?></div><!-- /.social-media --><!-- Social Dropdown Button --><div class="dropdown shows_992"><a class="dropdown-toggle" id="dropdownMenuLink" href="javascript:void(0)" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Follow Us</a><div class="dropdown-menu" aria-labelledby="dropdownMenuLink"><!-- facebook --><?php if ($_smarty_tpl->getVariable('SocMedFacebookFull')->value!=''){?><a class="facebook dropdown-item" href="<?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-facebook-f"></i> Facebook</a><?php }?><!-- twitter --><?php if ($_smarty_tpl->getVariable('SocMedTwitterFull')->value!=''){?><a class="twitter dropdown-item" href="<?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-twitter"></i> Twitter</a><?php }?><!-- instagram --><?php if ($_smarty_tpl->getVariable('SocMedInstagram')->value!=''){?><a class="instagram dropdown-item" href="<?php echo $_smarty_tpl->getVariable('SocMedInstagram')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-instagram"></i> Instagram</a><?php }?><!-- pinterest --><?php if ($_smarty_tpl->getVariable('SocMedPinterest')->value!=''){?><a class="pinterest dropdown-item" href="<?php echo $_smarty_tpl->getVariable('SocMedPinterest')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-pinterest-p"></i> Pinterest</a><?php }?><!-- youtube --><?php if ($_smarty_tpl->getVariable('SocMedYouTube')->value!=''){?><a class="youtube dropdown-item" href="<?php echo $_smarty_tpl->getVariable('SocMedYouTube')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-youtube"></i> YouTube</a><?php }?><!-- linkedin --><?php if ($_smarty_tpl->getVariable('SocMedLinkedin')->value!=''){?><a class="linkedin dropdown-item" href="<?php echo $_smarty_tpl->getVariable('SocMedLinkedin')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-linkedin-in"></i> Linkedin</a><?php }?></div><!-- /.dropdown-menu --></div><!-- /.dropdown --></div><!-- /.widget-social --></div><!-- /col right --></div><!-- /row --></div><!-- /container --></div><!-- /header top --><!-- Header Bottom --><div id="header"><div class="container"><div class="row align-items-center"><!-- column left --><div class="col-6 col-sm-5 col-md-4 col-lg-3 left"><!-- Logo --><div id="logo"><a href="/"><!-- edited in config/dev/pagedatadev.inc.php --><img class="header_logo lazyload" src="<?php echo $_smarty_tpl->getVariable('CompanyBannerColorSVG')->value;?>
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
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- /col 9 --></div><!-- /row --></div><!-- /container --></div><!-- /header bottom --></header><!-- /main header --><!-- Begin #contactmodal --><div class="modal fade" id="contactModal" aria-labelledby="myModalLabel" tabindex="-1" role="dialog"><div class="modal-dialog"><div class="modal-content"><!-- modal header --><div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fal fa-times" aria-hidden="true"></i></button><h4 class="modal-title" id="myModalLabel">Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</h4><p>Get Help</p></div><!-- /modal-header --><!-- modal body --><div class="modal-body"><!-- contact form --><div id="contact_form"><form id="contact-us" name="contact-us" action="/api/newleadform/" method="post"><div class="disp-n"><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
" /><input type="hidden" name="pagetype" value="home" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
" /><input type="hidden" name="CampaignID" value="1" /></div><div class="form_wrapper"><!-- first name --><label class="one_half" for="first-name"><input type="text" id="first-name" name="FirstName" value="" placeholder="First Name" required /></label><!-- last name --><label class="one_half last" for="last-name"><input type="text" id="last-name" name="LastName" value="" placeholder="Last Name" required /></label><!-- email --><label class="one_half" for="email"><input type="email" id="email" name="EmailAddress" value="" placeholder="Email Address" required /></label><!-- telephone --><label class="one_half last" for="HomePhone"><input type="tel" id="HomePhone" name="HomePhone" value="" placeholder="Telephone" required /></label><!-- comment --><label class="full" for="comment"><textarea id="comment" name="comment" rows="3" cols="" placeholder="How can we help?"></textarea></label><!-- submit --><input type="submit" id="submit" name="submit" value="Submit" /></div></form></div><!-- /#contact_form --></div><!-- /modal-body --><!-- modal footer --><div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button></div></div></div></div><!-- /modal -->