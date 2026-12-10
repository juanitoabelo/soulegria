<?php /* Smarty version Smarty3-RC3, created on 2019-08-23 16:37:21
         compiled from "/var/www/html/canopy/views/templates//core/front/bodychangepass.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15765347455d606aa1732545-50649673%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '70498b33b233257377cafaa8b4e5ade6e2926bff' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodychangepass.tpl',
      1 => 1566599839,
    ),
  ),
  'nocache_hash' => '15765347455d606aa1732545-50649673',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/custom/front/headerlogin.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!-- Recover Password --><div id="recover_pass" class="login-wrapper"><div class="row no-gutters align-items-center"><div class="col-12"><div class="login-body rounded"><div class="login-wrap rounded"><a class="login-brand" href="/" title="Go to home page"><img src="<?php echo $_smarty_tpl->getVariable('CompanyBannerColorSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /></a><h3 class="login-heading">Change My Password</h3><div class="login-form"><p class="reset fntsz17">Complete the form below to<br />change your password.</p><form id="loginform2" class="login-form" action="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
changepass/" method="post"><input type="hidden" name="ui" value="<?php echo $_smarty_tpl->getVariable('ui')->value;?>
" /><input type="hidden" name="sp" value="<?php echo $_smarty_tpl->getVariable('sp')->value;?>
" /><?php echo $_smarty_tpl->getVariable('viewstuff')->value;?>
</form></div><!-- /.login-form --></div><!-- /.login-wrapper --></div><!-- /.login-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /#recover_pass.login-wrapper --><?php $_template = new Smarty_Internal_Template("/custom/front/footerlogin.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>