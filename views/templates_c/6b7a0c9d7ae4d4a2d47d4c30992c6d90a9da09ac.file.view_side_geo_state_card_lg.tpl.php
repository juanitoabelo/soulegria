<?php /* Smarty version Smarty3-RC3, created on 2019-12-02 20:21:53
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_geo_state_card_lg.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2105793465de5d4d183baa2-26707183%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6b7a0c9d7ae4d4a2d47d4c30992c6d90a9da09ac' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_geo_state_card_lg.tpl',
      1 => 1575336371,
    ),
  ),
  'nocache_hash' => '2105793465de5d4d183baa2-26707183',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
?>
<style type="text/css">
.sidebar-content .card.card-lg{margin-bottom:1.5rem}
@media (min-width:768px) and (max-width:991.98px) {
.sidebar-content .date{left:-.1rem;bottom:-.1rem}
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 14px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 2px)}
}
@media (min-width:992px) {
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 13px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 1px)}
}
</style>
<!-- Sidebar card-lg (top) --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgTopID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgTopID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgTopID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgTopID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgTopID')->value][$_smarty_tpl->getVariable('GeoStateCardLgTopType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']!=$_smarty_tpl->getVariable('currentName')->value){?><div class="card card-lg"><div class="row gutters-0"><div class="col-12 col-md-4 col-lg-12"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px"<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage']!=''){?>src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedThumb'];?>
" data-src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'];?>
"<?php }else{ ?>src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"<?php }?> alt="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
" /><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate']!=''){?><div class="date"><span class="day"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'],'%d');?>
</span><span class="month"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'],'%B');?>
</span></div><?php }?></a></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']),50);?>
</a></h6><p class="card-text"><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['MetaDesc']!=''){?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['blogPostItem']->value['MetaDesc']),140);?>
<?php }else{ ?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemDesc'])),140);?>
<?php }?></p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-lg --><?php }?><!-- /neq $currentName --><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- Sidebar card-lg (middle) --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgMidID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgMidID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgMidID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgMidID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgMidID')->value][$_smarty_tpl->getVariable('GeoStateCardLgMidType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']!=$_smarty_tpl->getVariable('currentName')->value){?><div class="card card-lg"><div class="row gutters-0"><div class="col-12 col-md-4 col-lg-12"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px"<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage']!=''){?>src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedThumb'];?>
" data-src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'];?>
"<?php }else{ ?>src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"<?php }?> alt="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
" /><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate']!=''){?><div class="date"><span class="day"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'],'%d');?>
</span><span class="month"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'],'%B');?>
</span></div><?php }?></a></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']),50);?>
</a></h6><p class="card-text"><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['MetaDesc']!=''){?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['blogPostItem']->value['MetaDesc']),140);?>
<?php }else{ ?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemDesc'])),140);?>
<?php }?></p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-lg --><?php }?><!-- /neq $currentName --><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- Sidebar card-lg (bottom) --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgBotID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgBotID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgBotID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgBotID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoStateCardLgBotID')->value][$_smarty_tpl->getVariable('GeoStateCardLgBotType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']!=$_smarty_tpl->getVariable('currentName')->value){?><div class="card card-lg"><div class="row gutters-0"><div class="col-12 col-md-4 col-lg-12"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px"<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage']!=''){?>src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedThumb'];?>
" data-src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'];?>
"<?php }else{ ?>src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"<?php }?> alt="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
" /><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate']!=''){?><div class="date"><span class="day"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'],'%d');?>
</span><span class="month"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'],'%B');?>
</span></div><?php }?></a></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']),50);?>
</a></h6><p class="card-text"><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['MetaDesc']!=''){?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['blogPostItem']->value['MetaDesc']),140);?>
<?php }else{ ?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemDesc'])),140);?>
<?php }?></p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-lg --><?php }?><!-- /neq $currentName --><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 -->