<?php /* Smarty version Smarty3-RC3, created on 2021-01-06 12:18:33
         compiled from "/srv/www/soulegria/views/templates//core/back/bodydashboard.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8970261225ff60d090d9b06-35323893%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6c1bcadfd8b094650af176cd39cdae50a14f2919' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/bodydashboard.tpl',
      1 => 1608605623,
    ),
  ),
  'nocache_hash' => '8970261225ff60d090d9b06-35323893',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/srv/www/soulegria/views/libs/plugins/modifier.date_format.php';
?><?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Image/Quote Of The Day ==--><div class="profile-wrapper"><div class="profile"><div class="profile-header"><div class="profile-cover"><div class="full-section-overlay-color"></div><div class="profile-container"><div class="profile-card"><div class="profile-overview"><h1 class="profile-name fntsz32"><span class="disp-b mgb10"><?php echo smarty_modifier_date_format(time(),'%B %e');?>
</span><span class="disp-b pos-rel fntsz38 texttrans-l mgb15" style="left:-3px"><?php echo smarty_modifier_date_format(time(),'%l:%M%p');?>
</span><i><!-- AM Settings --><?php if ((smarty_modifier_date_format(time(),'%p')=='AM')&&smarty_modifier_date_format(time(),'%l')>='1'&&smarty_modifier_date_format(time(),'%l')<='4'){?>Good Morning <?php echo $_smarty_tpl->getVariable('userName')->value;?>
, Working Late? or Early?<?php }elseif((smarty_modifier_date_format(time(),'%p')=='AM')&&smarty_modifier_date_format(time(),'%l')>='5'){?>Good Morning <?php echo $_smarty_tpl->getVariable('userName')->value;?>
<?php }elseif((smarty_modifier_date_format(time(),'%p')=='AM')&&smarty_modifier_date_format(time(),'%l')=='12'){?>Good Morning <?php echo $_smarty_tpl->getVariable('userName')->value;?>
.. Or Evening..??<!-- PM Settings --><?php }elseif((smarty_modifier_date_format(time(),'%p')=='PM')&&smarty_modifier_date_format(time(),'%l')=='12'){?>Good Afternoon <?php echo $_smarty_tpl->getVariable('userName')->value;?>
<?php }elseif((smarty_modifier_date_format(time(),'%p')=='PM')&&smarty_modifier_date_format(time(),'%l')<='5'){?>Good Afternoon <?php echo $_smarty_tpl->getVariable('userName')->value;?>
<?php }elseif((smarty_modifier_date_format(time(),'%p')=='PM')&&smarty_modifier_date_format(time(),'%l')>='6'&&smarty_modifier_date_format(time(),'%l')<='8'){?>Good Evening <?php echo $_smarty_tpl->getVariable('userName')->value;?>
<?php }elseif((smarty_modifier_date_format(time(),'%p')=='PM')&&smarty_modifier_date_format(time(),'%l')>='9'&&smarty_modifier_date_format(time(),'%l')<='11'){?>Good Evening <?php echo $_smarty_tpl->getVariable('userName')->value;?>
, Working Late?<?php }else{ ?>Hello <?php echo $_smarty_tpl->getVariable('userName')->value;?>
<?php }?></i></h1><hr /><div class="dailyQuote"><script type="text/javascript" src="https://www.brainyquote.com/link/quotebr.js"></script></div></div></div></div></div></div></div></div><!-- /image/quote --><!--== Begin Dashboard Page ==--><div id="outer_content" class="mgb100"><?php $_template = new Smarty_Internal_Template("/core/back/viewdashwelcome.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>