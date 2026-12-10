<?php /* Smarty version Smarty3-RC3, created on 2023-10-31 12:21:34
         compiled from "/var/www/html/soulegria/views/templates//core/front/bodyexpire.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1506704449654145ae1d13c2-06493943%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ab69948025d5612fef0238a6ee0886996d119bbb' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/front/bodyexpire.tpl',
      1 => 1696912474,
    ),
  ),
  'nocache_hash' => '1506704449654145ae1d13c2-06493943',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!doctype html>
<html class="no-js" lang="en-us">
	<head>
		<meta charset="utf-8" />
		<meta http-equiv="x-ua-compatible" content="ie=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes, shrink-to-fit=no" />
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<base href="/" />
		<title><?php echo $_smarty_tpl->getVariable('OurCompanyPlatform')->value;?>
 Admin Session Expired | <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</title>
		<link type="image/x-icon" href="favicon.ico" rel="icon" />
		<link type="image/png" sizes="32x32" href="/favicon-32x32.png" rel="icon" />
		<link type="image/png" sizes="16x16" href="/favicon-16x16.png" rel="icon" />
		<link sizes="180x180" href="/apple-touch-icon.png" rel="apple-touch-icon" />
		<link href="/site.webmanifest" rel="manifest" />
		<link href="/safari-pinned-tab.svg" color="#5bbad5" rel="mask-icon" />
		<meta name="msapplication-TileColor" content="#da532c" />
		<meta name="theme-color" content="#ffffff" />
    <!-- Linked css -->
    <link rel="preload stylesheet" href="/assets/css/variables.vendor.min.css" as="style" />
    <link rel="preload stylesheet" href="/assets/css/global.min.css" as="style" />
	</head>

	<body>
		<p class="">Your <?php echo $_smarty_tpl->getVariable('OurCompanyPlatform')->value;?>
 admin session has expired due to inactivity.</p>
		<p class="mb-0">Here you can <a href="/login/">login</a> to return to your session. Thank you.</p>
	</body>

</html>