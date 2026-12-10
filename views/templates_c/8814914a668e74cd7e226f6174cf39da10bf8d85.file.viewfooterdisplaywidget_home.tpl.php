<?php /* Smarty version Smarty3-RC3, created on 2019-07-25 22:37:40
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewfooterdisplaywidget_home.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5742887595c87f2ede015a5-34043939%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8814914a668e74cd7e226f6174cf39da10bf8d85' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewfooterdisplaywidget_home.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '5742887595c87f2ede015a5-34043939',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['articleList'])==0){?><?php }else{ ?><div class="widget widget-recent-posts animated fadeInUp"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['name'];?>
"><h5 class="widget-title" itemprop="name"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['name'];?>
</h5></a><ul id="footer_slider" class="owl-carousel latest-posts-slider"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value][$_smarty_tpl->getVariable('FooterSliderSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><figure><img class="lazyOwl img_object_fit_widget_side" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B");?>
</small></div></figure><h4 class=""><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</a></h4><p class=""><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemDesc']),0,165);?>
..</p><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
">Read more</a></li><?php }} ?></ul><!-- slider nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fa fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fa fa-chevron-right"></i></span></div></div><!-- /.widget-recent-posts --><?php }?><!-- /footer widget -->