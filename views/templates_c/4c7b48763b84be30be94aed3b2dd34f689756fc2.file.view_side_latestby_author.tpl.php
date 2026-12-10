<?php /* Smarty version Smarty3-RC3, created on 2019-12-11 18:03:58
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_latestby_author.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5030306415df191fe218128-00036987%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4c7b48763b84be30be94aed3b2dd34f689756fc2' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_latestby_author.tpl',
      1 => 1576112635,
    ),
  ),
  'nocache_hash' => '5030306415df191fe218128-00036987',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?>
<style type="text/css">
.sidebar-content .card.card-lg{margin-bottom:1.5rem}
@media (min-width:768px) and (max-width:991.98px) {
.sidebar-content .date{left:-.1rem;bottom:-.1rem}
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 14px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 2px)}
}
@media (min-width:992px) {
.sidebar-content .carousel-item .card.card-lg .card-body{height:245px}
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 13px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 1px)}
}
.sidebar-content .sidebar-author-latest .card-title a{color:var(--light)}
.sidebar-content .sidebar-author-latest .card-title a:hover,
.sidebar-content .sidebar-author-latest [class*="btn-link"],
.sidebar-content .sidebar-author-latest [class*="btn-link"]:hover{color:var(--white)}
.sidebar-content .sidebar-author-latest .card-text{color:var(--gray_t5)}
</style>
<!-- Sidebar latest by author (carousel, card-lg) --><?php if ((count($_smarty_tpl->getVariable('authorList')->value)>=1)&&$_smarty_tpl->getVariable('authorDetails')->value['FirstName']!=''){?><div class="sidebar-content"><h5 class="title"><a href="<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
Articles/" name="Latest by <?php echo $_smarty_tpl->getVariable('authorName')->value;?>
">Latest by <?php echo $_smarty_tpl->getVariable('authorName')->value;?>
</a></h5><div id="sidebarLatest" class="carousel slide mb-70" data-ride="carousel"><!-- carousel indicators --><ol class="carousel-indicators bottom-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('authorList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#sidebarLatest" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('authorList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'], null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'],$_tmp1), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedThumb'],$_tmp2), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'];?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDate"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItem']['PostDate'],$_tmp3), null, null);?><?php ob_start();?><?php echo smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemDesc'],false);?>
<?php $_tmp4=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDescription"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItem']['MetaDesc'],$_tmp4), null, null);?><!-- carousel item --><div class="carousel-item<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?> active<?php }?>"><div class="card card-lg"><div class="row gutters-0"><div class="col-12 col-md-4 col-lg-12"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px" src="<?php echo $_smarty_tpl->getVariable('postItemThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('postItemImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /><div class="date"><span class="day"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%d');?>
</span><span class="month"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%B');?>
</span></div></a></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip($_smarty_tpl->getVariable('postItemTitle')->value)),50);?>
</a></h6><p class="card-text"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip($_smarty_tpl->getVariable('postItemDescription')->value)),140);?>
</p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-lg --></div><!-- /.carousel-item --><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.sidebar-content --><?php }?><!-- /$authorList|count gte 1 -->