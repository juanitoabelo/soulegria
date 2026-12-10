<?php /* Smarty version Smarty3-RC3, created on 2019-12-09 19:14:26
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_geo_parent_carousel.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12418830005deeff821dc868-19674761%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '07d4fd407a1afe42568a51ca3bfb69b6430d94ec' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_geo_parent_carousel.tpl',
      1 => 1575944001,
    ),
  ),
  'nocache_hash' => '12418830005deeff821dc868-19674761',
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
<!-- Sidebar carousel (top) --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselTopID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselTopID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselTopID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselTopID')->value]['name'];?>
</a></h5><div id="sidebarCarousel-1" class="carousel slide mb-70" data-ride="carousel" data-interval="<?php echo $_smarty_tpl->getVariable('GeoParentCarouselTopSpeed')->value;?>
"><!-- carousel indicators --><ol class="carousel-indicators bottom-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselTopID')->value][$_smarty_tpl->getVariable('GeoParentCarouselTopType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#sidebarCarousel-1" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselTopID')->value][$_smarty_tpl->getVariable('GeoParentCarouselTopType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><!-- carousel item --><div class="carousel-item<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?> active<?php }?>"><div class="card card-lg"><div class="row gutters-0"><div class="col-12 col-md-4 col-lg-12"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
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
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-lg --></div><!-- /.carousel-item --><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- Sidebar carousel (middle) --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselMidID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselMidID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselMidID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselMidID')->value]['name'];?>
</a></h5><div id="sidebarCarousel-1" class="carousel slide mb-70" data-ride="carousel" data-interval="<?php echo $_smarty_tpl->getVariable('GeoParentCarouselMidSpeed')->value;?>
"><!-- carousel indicators --><ol class="carousel-indicators bottom-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselMidID')->value][$_smarty_tpl->getVariable('GeoParentCarouselMidType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#sidebarCarousel-1" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselMidID')->value][$_smarty_tpl->getVariable('GeoParentCarouselMidType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><!-- carousel item --><div class="carousel-item<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?> active<?php }?>"><div class="card card-lg"><div class="row gutters-0"><div class="col-12 col-md-4 col-lg-12"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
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
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-lg --></div><!-- /.carousel-item --><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- Sidebar carousel (bottom) --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselBotID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselBotID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselBotID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselBotID')->value]['name'];?>
</a></h5><div id="sidebarCarousel-1" class="carousel slide mb-70" data-ride="carousel" data-interval="<?php echo $_smarty_tpl->getVariable('GeoParentCarouselBotSpeed')->value;?>
"><!-- carousel indicators --><ol class="carousel-indicators bottom-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselBotID')->value][$_smarty_tpl->getVariable('GeoParentCarouselBotType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#sidebarCarousel-1" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('GeoParentCarouselBotID')->value][$_smarty_tpl->getVariable('GeoParentCarouselBotType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><!-- carousel item --><div class="carousel-item<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?> active<?php }?>"><div class="card card-lg"><div class="row gutters-0"><div class="col-12 col-md-4 col-lg-12"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'];?>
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
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-lg --></div><!-- /.carousel-item --><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 -->