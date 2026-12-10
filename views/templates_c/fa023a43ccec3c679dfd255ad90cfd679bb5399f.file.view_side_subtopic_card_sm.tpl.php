<?php /* Smarty version Smarty3-RC3, created on 2019-12-03 11:41:17
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_subtopic_card_sm.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8114450395de6ac4d42dae8-00239025%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'fa023a43ccec3c679dfd255ad90cfd679bb5399f' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_subtopic_card_sm.tpl',
      1 => 1575336371,
    ),
  ),
  'nocache_hash' => '8114450395de6ac4d42dae8-00239025',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
?>
<style type="text/css">
.sidebar-content .card.card-sm{margin-bottom:1.5rem}
.sidebar-content .card.card-sm .card-body{padding:0 1.5rem}
.sidebar-content .card.card-sm .card-title{font-size:calc(var(--heading_font_size) - 15px)}
.sidebar-content .card.card-sm .card-text{font-size:calc(var(--body_font_size) - 3px)}
@media (min-width:992px) {
.sidebar-content .card.card-sm .card-title{overflow:hidden;max-height:38px;margin-bottom:0.5rem;font-size:calc(var(--heading_font_size) - 16px)}
}
</style>
<!-- Sidebar card-sm (top) --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value][$_smarty_tpl->getVariable('SubtopicCardSmTopType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']!=$_smarty_tpl->getVariable('currentName')->value){?><div class="card card-sm"><div class="row gutters-0"><div class="col-4 col-md-3 col-lg-3-half"><a class="position-relative d-block h-lg-80px" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
"><img class="lazyload cover-full h-100px h-lg-100"<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage']!=''){?>src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedThumb'];?>
" data-src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'];?>
"<?php }else{ ?>src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"<?php }?> alt="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
" /></a></div><!-- /.col-auto --><div class="col-8 col-md-9 col-lg-8-half align-self-center"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']),50);?>
</a></h6><ul class="separator-list  separator-lg-list-none mb-0"><li class="card-text author"><i class="fad fa-user-edit mr-3"></i><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" name="author link"><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</a></li><li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-3"></i><a class="text-muted" href="javascript:void(0)" name="disabled link"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'],'%b %d');?>
</a></li></ul></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-sm --><?php }?><!-- /neq $currentName --><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- Sidebar card-sm (middle) --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value][$_smarty_tpl->getVariable('SubtopicCardSmMidType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']!=$_smarty_tpl->getVariable('currentName')->value){?><div class="card card-sm"><div class="row gutters-0"><div class="col-4 col-md-3 col-lg-3-half"><a class="position-relative d-block h-lg-80px" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
"><img class="lazyload cover-full h-100px h-lg-100"<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage']!=''){?>src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedThumb'];?>
" data-src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'];?>
"<?php }else{ ?>src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"<?php }?> alt="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
" /></a></div><!-- /.col-auto --><div class="col-8 col-md-9 col-lg-8-half align-self-center"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']),50);?>
</a></h6><ul class="separator-list  separator-lg-list-none mb-0"><li class="card-text author"><i class="fad fa-user-edit mr-3"></i><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" name="author link"><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</a></li><li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-3"></i><a class="text-muted" href="javascript:void(0)" name="disabled link"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'],'%b %d');?>
</a></li></ul></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-sm --><?php }?><!-- /neq $currentName --><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- Sidebar card-sm (bottom) --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value][$_smarty_tpl->getVariable('SubtopicCardSmBotType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']!=$_smarty_tpl->getVariable('currentName')->value){?><div class="card card-sm"><div class="row gutters-0"><div class="col-4 col-md-3 col-lg-3-half"><a class="position-relative d-block h-lg-80px" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
"><img class="lazyload cover-full h-100px h-lg-100"<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage']!=''){?>src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedThumb'];?>
" data-src="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'];?>
"<?php }else{ ?>src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"<?php }?> alt="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'];?>
" /></a></div><!-- /.col-auto --><div class="col-8 col-md-9 col-lg-8-half align-self-center"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle']),50);?>
</a></h6><ul class="separator-list  separator-lg-list-none mb-0"><li class="card-text author"><i class="fad fa-user-edit mr-3"></i><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" name="author link"><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</a></li><li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-3"></i><a class="text-muted" href="javascript:void(0)" name="disabled link"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'],'%b %d');?>
</a></li></ul></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-sm --><?php }?><!-- /neq $currentName --><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 -->