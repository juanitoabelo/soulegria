<?php /* Smarty version Smarty3-RC3, created on 2019-12-16 17:53:59
         compiled from "/var/www/html/canopy/views/templates/custom/front/aside/view_side_article_carousel.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1854469895df827277d7331-54189667%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '36895af9c8a4e7426f3a41d92bf09aad95554786' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/aside/view_side_article_carousel.tpl',
      1 => 1576542845,
    ),
  ),
  'nocache_hash' => '1854469895df827277d7331-54189667',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- carousel top widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselTopID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselTopID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselTopID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselTopID')->value]['name'];?>
</a></h5><div id="sidebarCarousel-<?php echo $_smarty_tpl->getVariable('ArticleCarouselTopID')->value;?>
" class="carousel slide mb-70" data-ride="carousel" data-interval="<?php echo $_smarty_tpl->getVariable('ArticleCarouselTopSpeed')->value;?>
"><!-- carousel indicators --><ol class="carousel-indicators bottom-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselTopID')->value][$_smarty_tpl->getVariable('ArticleCarouselTopType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#sidebarCarousel-<?php echo $_smarty_tpl->getVariable('ArticleCarouselTopID')->value;?>
" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselTopID')->value][$_smarty_tpl->getVariable('ArticleCarouselTopType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- carousel middle widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselMidID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselMidID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselMidID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselMidID')->value]['name'];?>
</a></h5><div id="sidebarCarousel-<?php echo $_smarty_tpl->getVariable('ArticleCarouselMidID')->value;?>
" class="carousel slide mb-70" data-ride="carousel" data-interval="<?php echo $_smarty_tpl->getVariable('ArticleCarouselMidSpeed')->value;?>
"><!-- carousel indicators --><ol class="carousel-indicators bottom-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselMidID')->value][$_smarty_tpl->getVariable('ArticleCarouselMidType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#sidebarCarousel-<?php echo $_smarty_tpl->getVariable('ArticleCarouselMidID')->value;?>
" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselMidID')->value][$_smarty_tpl->getVariable('ArticleCarouselMidType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- carousel bottom widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselBotID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselBotID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselBotID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselBotID')->value]['name'];?>
</a></h5><div id="sidebarCarousel-<?php echo $_smarty_tpl->getVariable('ArticleCarouselBotID')->value;?>
" class="carousel slide mb-70" data-ride="carousel" data-interval="<?php echo $_smarty_tpl->getVariable('ArticleCarouselBotSpeed')->value;?>
"><!-- carousel indicators --><ol class="carousel-indicators bottom-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselBotID')->value][$_smarty_tpl->getVariable('ArticleCarouselBotType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#sidebarCarousel-<?php echo $_smarty_tpl->getVariable('ArticleCarouselBotID')->value;?>
" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleCarouselBotID')->value][$_smarty_tpl->getVariable('ArticleCarouselBotType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 -->