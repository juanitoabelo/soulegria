<?php /* Smarty version Smarty3-RC3, created on 2017-12-27 13:34:49
         compiled from "/var/www/html/canopy/views/templates/headersignup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:7216312465a4403e9df3772-35277153%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'af900ef74507aacfe0d2643b44f94218a3a5691d' => 
    array (
      0 => '/var/www/html/canopy/views/templates/headersignup.tpl',
      1 => 1514406145,
    ),
  ),
  'nocache_hash' => '7216312465a4403e9df3772-35277153',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en-us">
	<head>
		<meta charset="ISO-8859-1">
		<meta name="viewport" content="width=1024">
		<link href="//www.google-analytics.com" rel="dns-prefetch">

		<base href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
" />
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<?php if ($_smarty_tpl->getVariable('meta_key')->value!=''){?>
		<meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_key')->value;?>
" />
		<?php }?>
		<?php if ($_smarty_tpl->getVariable('meta_desc')->value!=''){?>
		<meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_desc')->value;?>
" />
		<?php }?>
		<title><?php echo $_smarty_tpl->getVariable('title_append')->value;?>
</title>
		<?php echo $_smarty_tpl->getVariable('canonical')->value;?>

		<?php echo $_smarty_tpl->getVariable('YExtraMeta')->value;?>

		<meta name="robots" content="index,follow">
		<!-- <link type="text/css" rel="stylesheet" href="css/style3.css"> -->
		<link rel="stylesheet" href="/css/bootstrap.css"/>
		<link rel='icon' id='favicon' type='image/png' href='/images/favicon.ico'>
		<link rel="shortcut icon" href="/images/favicon.ico" type="image/x-icon">
		<link rel="apple-touch-icon" href="/images/favicon.ico">
		<link rel="P3Pv1" href="/w3c/p3p.xml">
		<link href='https://fonts.googleapis.com/css?family=Muli:400,300,300italic,400italic' rel='stylesheet' type='text/css'>

		<link href="https://plus.google.com/+MasternetOrg" rel="publisher" />

		<link href="//netdna.bootstrapcdn.com/font-awesome/4.0.0/css/font-awesome.css" rel="stylesheet">
		<script type="text/javascript" src="js/jquery-1.11.1.min.js"></script>
		<script type="text/javascript" src="js/bootstrap.min.js"></script>

		<script type="text/javascript">
			<?php echo $_smarty_tpl->getVariable('headJS')->value;?>

		</script>
    
		<style>			
      .navbar{margin-bottom:5px}
      .navbar-toggle .icon-bar{background-color:#00AEEF}
      .navbar-toggle{border:1px solid #00AEEF}
      body{background-color:#eee}
		</style>
    
	</head>

	<body id="signup">
		<div style="background-color:#191919; padding-top:10px;">
			<div class="container" style="padding-bottom:5px;">
				<nav class="navbar nav-pills" role="navigation">
				  <div class="container-fluid">
				    <!-- Brand and toggle get grouped for better mobile display -->
				    <div class="navbar-header">
				      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-signup-nav">
				        <span class="sr-only">Toggle navigation</span>
				        <span class="icon-bar"></span>
				        <span class="icon-bar"></span>
				        <span class="icon-bar"></span>
				      </button>
				      <a class="hidden-xs" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
"><img class="img-responsive" style='height:50px;' src="img/logo.svg"></a>
				      <a class="visible-xs" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
"><img class="img-responsive" src="img/MstrNt-StraightLogo.png" style="width:190px; padding-top:4px;"></a>
				    </div>
				
				    <!-- Collect the nav links, forms, and other content for toggling -->
				    <div class="collapse navbar-collapse" id="bs-signup-nav" >
				      <ul class="nav navbar-nav" style="margin-left:40px;">
				        <li><a href="/SignupHowItWorks/" style="font-family: 'Muli',Arial,serif;text-transform: uppercase;">How It Works</a></li>
				        				        <li><a href="/SignupLearnMore/" style="font-family: 'Muli',Arial,serif;text-transform: uppercase;">Learn More</a></li>
				      </ul>
				      <ul class="nav navbar-nav navbar-right" style="margin-left:40px;">
				        <li><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Signup/" style="font-family: 'Muli',Arial,serif;text-transform: uppercase;">Sign Up</a></li>
				        <li><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
login/" style="font-family: 'Muli',Arial,serif;text-transform: uppercase;">Log In</a></li>
				      </ul>
				    </div><!-- /.navbar-collapse -->
				  </div><!-- /.container-fluid -->
				</nav>
			</div>
		</div>

		<div id="main">
			<div class="outerWrapper" id="pageWrapper" style="width:100%; margin-top:0px;">
				<div class="pageInner" style="width:100%">

