<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:15:02
         compiled from "/var/www/html/soulegria/views/templates/custom/front/aside/view_side_all_section_categories.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1568826866652c01f67cabc0-29625873%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6e09c35c0cc507a3097af8cb5ceb59b1e30382ea' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/aside/view_side_all_section_categories.tpl',
      1 => 1696914998,
    ),
  ),
  'nocache_hash' => '1568826866652c01f67cabc0-29625873',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<style type="text/css">
.sidebar-categories .list-group-item,
.sidebar-categories .badge{-webkit-transition:all .3s linear;-o-transition:all .3s linear;transition:all .3s linear}
.sidebar-content .sidebar-categories .list-group-item{padding:0 0.8rem}
.sidebar-content .sidebar-categories .list-group-item a{padding:1.2rem 0}
.sidebar-content .sidebar-categories .list-group-item a,
.sidebar-content .sidebar-categories .list-group-item a:hover{text-transform:none;color:var(--text)}
.sidebar-content .sidebar-categories .list-group-item .hover-arrow::after{top:0.1rem}
.sidebar-content .sidebar-categories .list-group-item:hover{background-color:var(--light)}
@media (min-width:576px) and (max-width:767.98px) {
.sidebar-content .sidebar-categories .list-group-item{padding:1.2rem 2.5rem}
}
@media (min-width:768px) and (max-width:991.98px) {
.sidebar-content .sidebar-categories .list-group-item{padding:1.2rem 3rem}
}
</style>
<!-- Sidebar article feeds --><div class="sidebar-content"><h5 class="title"><a href="javascript:void(0)" name="Blog post categories">Blog categories</a></h5><div class="sidebar-categories border-bottom"><ul class="list-group list-group-flush"><?php  $_smarty_tpl->tpl_vars['feedSubnav'] = new Smarty_Variable;
 $_from = array_slice($_smarty_tpl->getVariable('sectionLists')->value,0,8); if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['feedSubnav']->key => $_smarty_tpl->tpl_vars['feedSubnav']->value){
?><?php $_smarty_tpl->tpl_vars["feedID"] = new Smarty_variable($_smarty_tpl->tpl_vars['feedSubnav']->value['id'], null, null);?><?php $_smarty_tpl->tpl_vars["feedName"] = new Smarty_variable($_smarty_tpl->tpl_vars['feedSubnav']->value['name'], null, null);?><?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->tpl_vars['feedSubnav']->value['url'], null, null);?><?php if (($_smarty_tpl->getVariable('feedID')->value!=3)&&count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('feedID')->value]['articleListRecentFive'])>=1){?><li class="list-group-item d-flex justify-content-between align-items-center"><a class="hover-arrow" href="/Feed/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/" name="<?php echo $_smarty_tpl->getVariable('feedName')->value;?>
"><?php echo $_smarty_tpl->getVariable('feedName')->value;?>
</a><span class="badge badge-gray badge-pill"><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('feedID')->value]['articleListRecentFive'])>=5){?>6+<?php }else{ ?><?php echo count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('feedID')->value]['articleListRecentFive']);?>
<?php }?></span></li><?php }?><?php }} ?></ul></div><!-- /.sidebar-categories --></div><!-- /.sidebar-content -->