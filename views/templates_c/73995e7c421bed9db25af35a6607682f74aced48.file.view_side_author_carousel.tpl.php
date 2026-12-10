<?php /* Smarty version Smarty3-RC3, created on 2023-10-16 02:39:15
         compiled from "/var/www/html/soulegria/views/templates/custom/front/aside/view_side_author_carousel.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1543815033652cf6b315d821-04351200%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '73995e7c421bed9db25af35a6607682f74aced48' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/aside/view_side_author_carousel.tpl',
      1 => 1696915004,
    ),
  ),
  'nocache_hash' => '1543815033652cf6b315d821-04351200',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- Sidebar carousel --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('AuthorCarouselID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('AuthorCarouselID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('AuthorCarouselID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('AuthorCarouselID')->value]['name'];?>
</a></h5><div id="sidebarCarousel-<?php echo $_smarty_tpl->getVariable('AuthorCarouselID')->value;?>
" class="carousel slide mb-70" data-ride="carousel"><!-- carousel indicators --><ol class="carousel-indicators bottom-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('AuthorCarouselID')->value][$_smarty_tpl->getVariable('AuthorCarouselType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#sidebarCarousel-<?php echo $_smarty_tpl->getVariable('AuthorCarouselID')->value;?>
" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('AuthorCarouselID')->value][$_smarty_tpl->getVariable('AuthorCarouselType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 -->