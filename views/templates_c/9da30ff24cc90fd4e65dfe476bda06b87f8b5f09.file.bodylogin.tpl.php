<?php /* Smarty version Smarty3-RC3, created on 2019-04-11 00:23:19
         compiled from "/var/www/html/cdp/views/templates//core/front/bodylogin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18017417335caedd57396015-01221926%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9da30ff24cc90fd4e65dfe476bda06b87f8b5f09' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/front/bodylogin.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '18017417335caedd57396015-01221926',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/cdp/views/libs/plugins/modifier.date_format.php';
?><!doctype html><html class="js" lang="en-us"><head><!-- Meta Tags --><meta charset="utf-8" /><meta http-equiv="x-ua-compatible" content="ie=edge" /><meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes" /><link href="//www.google-analytics.com" rel="dns-prefetch" /><link rel="icon" id="favicon" type="image/png" href="favicon.ico" /><base href="/" /><meta http-equiv="content-type" content="text/html; charset=utf-8" /><title><?php echo $_smarty_tpl->getVariable('title_append')->value;?>
</title><!-- Page Title --><?php if ($_smarty_tpl->getVariable('meta_desc')->value!=''){?><meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_desc')->value;?>
" /><?php }?><!-- Page Description --><?php if ($_smarty_tpl->getVariable('meta_key')->value!=''){?><meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_key')->value;?>
" /><?php }?><!-- Page Keywords --><?php echo $_smarty_tpl->getVariable('canonical')->value;?>
<!-- Page Canonical URL --><?php echo $_smarty_tpl->getVariable('GoogleSearchConsoleKey')->value;?>
<!-- Google Webmaster Tools --><!--/DO NOT REMOVE--><!-- Place favicon.ico in the root directory --><link rel="icon" type="image/png" href="favicon-32x32.png" sizes="32x32" /><link rel="icon" type="image/png" href="favicon-16x16.png" sizes="16x16" /><link rel="manifest" href="/favicons/manifest.json" /><meta name="msapplication-TileColor" content="#ffffff" /><meta name="msapplication-TileImage" content="/favicons/ms-icon-144x144.png" /><meta name="theme-color" content="#222222" /><!-- CSS - Edited in config/dev/headerfooter.inc.php --><?php echo $_smarty_tpl->getVariable('HeaderLoginCSS')->value;?>
<!-- Javascript - Edited in config/dev/headerfooter.inc.php --><?php echo $_smarty_tpl->getVariable('HeaderLoginJavascript')->value;?>
</head><body><div class="login"><div class="login-body"><div class="login-wrapper"><a class="login-brand" href="/"><!-- Edited in config/dev/pagedatadev.inc.php --><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('CompanyBannerColorSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /></a><h5 class="login-heading">Sign in</h5><div class="login-form"><form action="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
login/" method="post" class="login-form"><div class="form-group"><label for="username" class="control-label">Username</label><input id="username" class="form-control" type="text" name="user" required></div><div class="form-group"><label for="password" class="control-label">Password</label><input id="password" class="form-control" type="password" name="pass" required></div><div class="form-group"><button class="btn btn-primary btn-block" type="submit">Login</button></div></form></div><!-- /form --></div><!-- /wrapper --></div><!-- /body --><div class="login-footer"><ul class="list-inline"><li><a class="link-muted" href="/">Back To Homepage</a></li><li>|</li><li><span class="disp-ib"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 &copy; <?php if ($_smarty_tpl->getVariable('FoundingYear')->value!=''){?><?php echo $_smarty_tpl->getVariable('FoundingYear')->value;?>
-<?php }?><?php echo smarty_modifier_date_format(time(),'%Y');?>
 | All Rights Reserved</span></li><!-- Edited in /config/configs/structureddata.inc.php --></ul></div></div><!-- Javascript - Edited in config/dev/headerfooter.inc.php --><?php echo $_smarty_tpl->getVariable('FooterLoginJavascript')->value;?>
<!-- Google Analytics Tracking Code --><?php echo $_smarty_tpl->getVariable('GATrackingScript')->value;?>
</body></html>