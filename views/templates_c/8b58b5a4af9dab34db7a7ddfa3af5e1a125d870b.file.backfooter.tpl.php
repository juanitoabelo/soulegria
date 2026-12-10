<?php /* Smarty version Smarty3-RC3, created on 2023-10-24 09:39:49
         compiled from "/var/www/html/soulegria/views/templates//core/back/backfooter.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19210652446537e545b2baa5-32197675%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8b58b5a4af9dab34db7a7ddfa3af5e1a125d870b' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/backfooter.tpl',
      1 => 1696912403,
    ),
  ),
  'nocache_hash' => '19210652446537e545b2baa5-32197675',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
?></div></div><!--=== BEGIN LAYOUT FOOTER ===--><div class="layout-footer"><div class="layout-footer-body"><div class="row"><div class="col-xs-12"><!-- Copyright - Edited in /config/backheaderfooter.inc.php --><p><span><?php echo $_smarty_tpl->getVariable('OurCompanyPlatform')->value;?>
</span><span>&nbsp;-&nbsp;Powered by&nbsp;<a href="<?php echo $_smarty_tpl->getVariable('OurCompanyURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('OurCompanyPlatform')->value;?>
 | <?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
" target="_blank"><?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
</a>&nbsp;-&nbsp;</span><span class="disp-ib">&copy; 2012 - <?php echo smarty_modifier_date_format(time(),'%Y');?>
</span></p><!-- Version - Edited in /config/backheaderfooter.inc.php --><span class="version"><?php echo $_smarty_tpl->getVariable('OurCompanyCDPVersion')->value;?>
</span></div><!-- /col --></div><!-- /row --></div><!-- /layout-footer-body --></div><!-- /layout-footer --></div><div class="theme"><div class="theme-panel theme-panel-collapsed"><div class="theme-panel-controls"></div><div class="theme-panel-body"><div class="custom-scrollbar"><div class="custom-scrollbar-inner"><ul class="theme-settings"><li class="theme-settings-item"><div class="theme-settings-label"></div><div class="theme-settings-switch"><label class="switch switch-primary"><input class="switch-input" type="checkbox" name="layout-sidebar-fixed" data-sync="true"><span class="switch-track"></span><span class="switch-thumb"></span></label></div></li></ul><hr class="theme-divider"><ul class="theme-variants"></ul></div></div></div></div></div><!-- Edited in /config/backheaderfooter.inc.php --><!-- FontAwesome JS --><script src="https://use.fontawesome.com/3effd3ce4e.js"></script><!-- Javascript --><script type="text/javascript" src="/rf-assets/js/vendorfooter.min.js"></script><script type="text/javascript"><?php echo $_smarty_tpl->getVariable('footJS')->value;?>
</script></body></html>