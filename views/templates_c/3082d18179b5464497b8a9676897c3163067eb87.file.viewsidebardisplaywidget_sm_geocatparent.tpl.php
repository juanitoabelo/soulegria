<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:48
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_sm_geocatparent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15230263775c3ec00394b152-30952734%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3082d18179b5464497b8a9676897c3163067eb87' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_sm_geocatparent.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '15230263775c3ec00394b152-30952734',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntTopSecListNum')->value]['articleList'])==0){?><?php }else{ ?><!--== Top Sectionlist Widget ==--><div id="sm_widget" class="widget widget-recent-posts animated fadeInUp delay_5ms"><h6 class="widget-title" itemprop="name"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntTopSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntTopSecListNum')->value]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntTopSecListNum')->value]['name'];?>
</a></h6><div class="row"><div class="col-12"><ul><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntTopSecListNum')->value][$_smarty_tpl->getVariable('GeoCatPrntTopSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row no-gutters"><div class="col-4 left"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><img class="img_object_fit_widget_side lazyload" src="/images/placeholder.svg" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /></a></div><!-- /.col --><div class="col-8 right"><h4><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><span class="hide_576 hide_768"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],48);?>
</span><span class="show_576_inline"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],56);?>
</span><span class="show_768_inline"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</span></a></h4><?php if ($_smarty_tpl->getVariable('articleDetails')->value['PostDate']==''){?><?php }else{ ?><div class="pub_date">Published: <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B %e, %Y");?>
</div><?php }?></div><!-- /.col --></div><!-- /.row --></li><?php }} ?></ul></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-recent-posts --><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntMidSecListNum')->value]['articleList'])==0){?><?php }else{ ?><!--== Middle Sectionlist Widget ==--><div id="sm_widget" class="widget widget-recent-posts wow fadeInUp"><h6 class="widget-title" itemprop="name"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntMidSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntMidSecListNum')->value]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntMidSecListNum')->value]['name'];?>
</a></h6><div class="row"><div class="col-12"><ul><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntMidSecListNum')->value][$_smarty_tpl->getVariable('GeoCatPrntMidSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row no-gutters"><div class="col-4 left"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><img class="img_object_fit_widget_side lazyload" src="/images/placeholder.svg" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /></a></div><!-- /.col --><div class="col-8 right"><h4><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><span class="hide_576 hide_768"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],48);?>
</span><span class="show_576_inline"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],56);?>
</span><span class="show_768_inline"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</span></a></h4><?php if ($_smarty_tpl->getVariable('articleDetails')->value['PostDate']==''){?><?php }else{ ?><div class="pub_date">Published: <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B %e, %Y");?>
</div><?php }?></div><!-- /.col --></div><!-- /.row --></li><?php }} ?></ul></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-recent-posts --><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntBotSecListNum')->value]['articleList'])==0){?><?php }else{ ?><!--== Bottom Sectionlist Widget ==--><div id="sm_widget" class="widget widget-recent-posts wow fadeInUp"><h6 class="widget-title" itemprop="name"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntBotSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntBotSecListNum')->value]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntBotSecListNum')->value]['name'];?>
</a></h6><div class="row"><div class="col-12"><ul><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoCatPrntBotSecListNum')->value][$_smarty_tpl->getVariable('GeoCatPrntBotSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row no-gutters"><div class="col-4 left"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><img class="img_object_fit_widget_side lazyload" src="/images/placeholder.svg" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /></a></div><!-- /.col --><div class="col-8 right"><h4><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><span class="hide_576 hide_768"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],48);?>
</span><span class="show_576_inline"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],56);?>
</span><span class="show_768_inline"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</span></a></h4><?php if ($_smarty_tpl->getVariable('articleDetails')->value['PostDate']==''){?><?php }else{ ?><div class="pub_date">Published: <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B %e, %Y");?>
</div><?php }?></div><!-- /.col --></div><!-- /.row --></li><?php }} ?></ul></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-recent-posts --><?php }?>