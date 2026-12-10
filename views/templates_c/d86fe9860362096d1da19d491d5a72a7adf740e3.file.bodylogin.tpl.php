<?php /* Smarty version Smarty3-RC3, created on 2021-01-06 12:18:27
         compiled from "/srv/www/soulegria/views/templates/core/front/bodylogin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2663783515ff60d036e1ae1-63028952%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd86fe9860362096d1da19d491d5a72a7adf740e3' => 
    array (
      0 => '/srv/www/soulegria/views/templates/core/front/bodylogin.tpl',
      1 => 1608605627,
    ),
  ),
  'nocache_hash' => '2663783515ff60d036e1ae1-63028952',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("custom/front/headerlogin.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!-- Login wrapper --><div class="login-wrapper"><div class="row no-gutters align-items-center"><div class="col-12"><div class="login-body rounded"><div class="login-wrap rounded"><a class="login-brand" href="/" title="Go to home page"><img src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /></a><h3 class="login-heading"><span class="d-block text-uppercase">Sign in</span><span class="d-block admin text-uppercase">To <?php echo $_smarty_tpl->getVariable('OurCompanyPlatform')->value;?>
 Admin</span></h3><div class="login-form"><form id="login_form" class="login-form" action="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
login/" method="post"><div class="form-group position-relative"><label class="control-label" for="username">Username</label><input class="form-control" id="username" name="user" type="text" required /><i class="fas fa-user"></i></div><div class="form-group position-relative"><label class="control-label" for="password">Password</label><input class="form-control" id="password" name="pass" type="password" required /><i class="fas fa-lock-alt"></i></div><div class="form-group"><button class="btn btn-success btn-block hover-arrow-center" type="submit">Login</button></div></form><!-- /form --><p class="forgot mb-0"><a class="font-400" href="/recoverpass/" title="Recover your password">Forgot your password?</a></p></div><!-- /.login-form --></div><!-- /.login-wrapper --></div><!-- /.login-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.login-wrapper --><?php $_template = new Smarty_Internal_Template("custom/front/footerlogin.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>