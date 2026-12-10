<?php /* Smarty version Smarty3-RC3, created on 2018-11-05 11:56:44
         compiled from "/var/www/html/canopy/views/templates//custom/front/headerfront.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16537355175be0926c5f5ea7-50809343%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c5b08070985f445d916ea8ee0a590f1a60576ddd' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/headerfront.tpl',
      1 => 1541440411,
    ),
  ),
  'nocache_hash' => '16537355175be0926c5f5ea7-50809343',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!doctype html><html class="no-js" lang="en-us"><head><!-- Meta Tags --><meta charset="utf-8"/><meta http-equiv="x-ua-compatible" content="ie=edge"/><meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes"/><!--==Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('DNSPrefetch')->value;?>
<base href="/" /><meta http-equiv="content-type" content="text/html; charset=utf-8" /><!--==Titles, Meta Descrip's, & Meta Keywords Edited in /controllers/pages/*controller.class.php==--><title><?php echo $_smarty_tpl->getVariable('title_append')->value;?>
</title><?php if ($_smarty_tpl->getVariable('meta_desc')->value!=''){?><meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_desc')->value;?>
" /><?php }?><?php if ($_smarty_tpl->getVariable('meta_key')->value!=''){?><meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_key')->value;?>
" /><?php }?><!-- Page Canonical URL --><?php echo $_smarty_tpl->getVariable('canonical')->value;?>
<!--== Google Analytics | Global Site Tag**Script defined in config/clientconstants.inc.php****Tracking ID edited in /config/dev/headerfooter.inc.php** ==--><?php echo $_smarty_tpl->getVariable('GATrackingScript')->value;?>
<!-- Google Search Console/Webmaster Tools Key**Key edited in /config/dev/headerfooter.inc.php** --><?php echo $_smarty_tpl->getVariable('GoogleSearchConsoleKey')->value;?>
<!--Place favicon.ico in the root html directory--><link rel="icon" id="favicon" type="image/x-icon" href="favicon.ico" /><!--== FAVICONS - Place the following icons in root /html/ directory ==--><link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png" /><link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" /><link rel="apple-touch-icon" type="image/png" sizes="180x180" href="/apple-touch-icon.png" /><link rel="icon" type="image/png" sizes="192x192"  href="/android-chrome-192x192.png" /><link rel="icon" type="image/png" sizes="384x384"  href="/android-chrome-384x384.png" /><meta name="msapplication-TileImage" content="/mstile-150x150.png" /><meta name="msapplication-TileColor" content="#ffffff" /><link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5" /><link rel="manifest" href="/site.webmanifest" /><meta name="theme-color" content="#ffffff" /><!--==System Tools CSS Parameters (From Admin Area)==--><?php echo $_smarty_tpl->getVariable('ycss')->value;?>
<!--==CSS Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('HeaderFrontCSS')->value;?>
<!--==Inline CSS | Home Page Styles==--><style type="text/css"><?php echo $_smarty_tpl->getVariable('HomePageCSS')->value;?>
</style><!--==System Tools Script Parameters (From Admin Area)==--><?php echo $_smarty_tpl->getVariable('ypixel')->value;?>
<!--==Javascript Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('HeaderFrontJavascript')->value;?>
<!--==Structured Data Markup (Schema) for All Pages==--><?php echo $_smarty_tpl->getVariable('ScriptSchemaGKG')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardHome')->value;?>
<!-- /schema --></head><body class=""><!--[if lt IE 10]><p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p><![endif]--><div id="main-container"><!-- Main Header --><header itemscope="" itemtype="https://schema.org/WPHeader"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Header" /><!--=== HEADER TOP ===--><div id="header-top"><div class="container"><div class="row"><!-- Col 8 --><div class="col-sm-12 col-md-8"><div class="widget widget-contact"><ul><!-- Company Name - Slogan --><li class="company"><span><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</span><i class="hidden-md"><?php echo $_smarty_tpl->getVariable('CompanySlogan')->value;?>
</i></li><!-- Contact Info --><li class="phone"><span class="hidden-xs hidden-sm"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</span><a class="visible-xs visible-sm" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="email"><a href="#contactModal" data-toggle="modal">Contact Us/Get Help</a></li></ul></div></div><!-- /col 8 --><!-- Col 4 --><div class="col-sm-12 col-md-4"><!-- Social Media Icons --><div class="widget widget-social"><div class="social-media"><!-- Facebook --><?php if ($_smarty_tpl->getVariable('SocMedFacebookFull')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
" rel="nofollow" target="_blank" class="facebook"><i class="fa fa-facebook"></i></a><?php }?><!-- Twitter --><?php if ($_smarty_tpl->getVariable('SocMedTwitterFull')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
" rel="nofollow" target="_blank" class="twitter"><i class="fa fa-twitter"></i></a><?php }?><!-- Instagram --><?php if ($_smarty_tpl->getVariable('SocMedInstagram')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedInstagram')->value;?>
" rel="nofollow" target="_blank" class="instagram"><i class="fa fa-instagram"></i></a><?php }?><!-- YouTube --><?php if ($_smarty_tpl->getVariable('SocMedYouTube')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedYouTube')->value;?>
" rel="nofollow" target="_blank" class="youtube"><i class="fa fa-youtube-play"></i></a><?php }?><!-- Google+ --><?php if ($_smarty_tpl->getVariable('SocMedGoogle')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedGoogle')->value;?>
" rel="publisher nofollow" target="_blank" class="google"><i class="fa fa-google-plus"></i></a><?php }?><!-- Linkedin --><?php if ($_smarty_tpl->getVariable('SocMedLinkedin')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedLinkedin')->value;?>
" rel="nofollow" target="_blank" class="linkedin"><i class="fa fa-linkedin"></i></a><?php }?></div></div><!-- /social icons --></div><!-- /col 4 --></div><!-- /row --></div><!-- /container --></div><!-- /header top --><!--=== HEADER BOTTOM ===--><div id="header"><div class="container"><div class="row"><!-- Column Left --><div class="col-xs-6 col-md-3 left"><!-- Logo --><div id="logo"><a href="/"><!-- Edited in config/dev/pagedatadev.inc.php --><img class="header_logo" src="<?php echo $_smarty_tpl->getVariable('CompanyBannerColorSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /><img class="sticky_header_logo" src="<?php echo $_smarty_tpl->getVariable('CompanyBoxLogoSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /></a></div><!-- Contact (Sticky) --><a class="sticky_contact" href="#contactModal" data-toggle="modal" title="Contact Us">Contact Us</a></div><!-- /col 6 --><!-- Column Right --><div class="col-xs-6 col-md-9 right"><!-- Call Phone (Sticky) --><a class="sticky_phone" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today">Call</a><!-- Main Navigation --><?php $_template = new Smarty_Internal_Template("/custom/front/menu.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- /col 9 --></div><!-- /row --></div><!-- /container --></div><!-- /header bottom --></header><!-- /main header --><!--== Begin #contactModal ==--><div class="modal fade" id="contactModal" aria-labelledby="myModalLabel" tabindex="-1" role="dialog"><div class="modal-dialog"><div class="modal-content"><!-- Modal Header --><div class="modal-header"><!-- close x --><button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times" aria-hidden="true"></i></button><!-- title --><h4 class="modal-title" id="myModalLabel">Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</h4><p>Get Help Now!</p></div><!-- /modal-header --><!-- Modal Body --><div class="modal-body"><!--=== CONTACT FORM ===--><div id="contact_form"><form id="contact-us" name="contact-us" action="/api/newleadform/" method="post"><div class="disp-n"><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
thanks/" /><input type="hidden" name="pagetype" value="home" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
" /></div><!--== Form Wrapper ==--><div class="form_wrapper"><!-- First Name --><label class="one_half" for="first-name"><input type="text" id="first-name" name="first-name" value="" placeholder="First Name" required /></label><!-- Last Name --><label class="one_half last" for="last-name"><input type="text" id="last-name" name="last-name" value="" placeholder="Last Name" required /></label><!-- Email --><label class="one_half" for="email"><input type="email" id="email" name="email" value="" placeholder="Email Address" required /></label><!-- Telephone --><label class="one_half last" for="HomePhone"><input type="tel" id="HomePhone" name="HomePhone" value="" placeholder="Telephone" required /></label><!-- Comment --><label class="full" for="comment"><textarea id="comment" name="comment" rows="3" cols="" placeholder="How can we help?"></textarea></label><!-- Submit --><input type="submit" id="submit" name="submit" value="Submit" /></div><!-- /form_wrapper --></form><!-- script for phone # format (form input) -->
                <script type="text/javascript">
                  $('input[type="tel"]').keyup(function() {
                    $(this).val(function(i, val) {
                      return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
                    });
                  }).trigger('keyup');
                </script>
                </div><!-- /#contact_form --></div><!-- /modal-body --><!-- Modal Footer --><div class="modal-footer"><!-- close button --><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button></div><!-- /modal-footer --></div></div></div><!-- /modal -->