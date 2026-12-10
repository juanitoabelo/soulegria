<?php /* Smarty version Smarty3-RC3, created on 2017-10-09 09:20:51
         compiled from "/var/www/html/canopy/views/templates//core/front/bodyexpire.tpl" */ ?>
<?php /*%%SmartyHeaderCode:176374323459db93d3571533-47783221%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd8fee67e49654e98c6e51642b78019332a41fd52' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodyexpire.tpl',
      1 => 1506120378,
    ),
  ),
  'nocache_hash' => '176374323459db93d3571533-47783221',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Session Expired</title>

</head>
<body>
Your session has expired due to inactivity, <a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
login/'>Login</a> to return to your account.
</body>
</html>