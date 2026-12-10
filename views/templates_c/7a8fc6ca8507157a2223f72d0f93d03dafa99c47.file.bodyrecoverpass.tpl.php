<?php /* Smarty version Smarty3-RC3, created on 2019-11-02 23:26:19
         compiled from "/var/www/html/canopy/views/templates//core/front/bodyrecoverpass.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4611598055dbe64fbcc37d7-70503206%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7a8fc6ca8507157a2223f72d0f93d03dafa99c47' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodyrecoverpass.tpl',
      1 => 1572275507,
    ),
  ),
  'nocache_hash' => '4611598055dbe64fbcc37d7-70503206',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/custom/front/headerlogin.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!-- Recover Password --><div id="recover_pass" class="login-wrapper"><div class="row no-gutters align-items-center"><div class="col-12"><div class="login-body rounded"><div class="login-wrap rounded"><a class="login-brand" href="/" title="Go to home page"><img src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /></a><h3 class="login-heading">Reset My Password</h3><div class="login-form"><p class="reset">Complete the form below to receive an email to verify the reset of your password.</p><p class="reset">Once you receive the email, follow the instructions provided. Thank you!</p><form id="loginform2" class="login-form" action="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
recoverpass/" method="post"><?php echo $_smarty_tpl->getVariable('viewstuff')->value;?>
</form></div><!-- /.login-form --></div><!-- /.login-wrapper --></div><!-- /.login-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /#recover_pass.login-wrapper --><?php $_template = new Smarty_Internal_Template("/custom/front/footerlogin.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>