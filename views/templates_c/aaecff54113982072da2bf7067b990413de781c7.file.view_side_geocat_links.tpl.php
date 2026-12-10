<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:14:59
         compiled from "/var/www/html/soulegria/views/templates/custom/front/aside/view_side_geocat_links.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1066928355652c01f315e4c9-10525691%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'aaecff54113982072da2bf7067b990413de781c7' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/aside/view_side_geocat_links.tpl',
      1 => 1696914991,
    ),
  ),
  'nocache_hash' => '1066928355652c01f315e4c9-10525691',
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
@media (min-width:992px) {.sidebar-content .sidebar-categories .list-group-item a{font-size:1.6rem}}
</style>
<?php if (count($_smarty_tpl->getVariable('catGeoList')->value)>=2){?><!-- Sidebar geocat links --><div class="sidebar-content"><h5 class="title"><a href="javascript:void(0)" name="additional page topics">More resources</a></h5><div class="sidebar-categories border-bottom"><ul class="list-group list-group-flush"><?php  $_smarty_tpl->tpl_vars['geoCatItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('catGeoList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['geoCatItem']->key => $_smarty_tpl->tpl_vars['geoCatItem']->value){
?><?php if ($_smarty_tpl->tpl_vars['geoCatItem']->value['CategoryName']!=$_smarty_tpl->getVariable('currentName')->value){?><li class="list-group-item d-flex justify-content-between align-items-center"><a class="hover-arrow truncate" href="/g/<?php echo $_smarty_tpl->tpl_vars['geoCatItem']->value['DomainKey'];?>
/<?php if ($_smarty_tpl->getVariable('region')->value!=''){?><?php echo $_smarty_tpl->getVariable('regionurlpart')->value;?>
/<?php }?>"name="<?php echo $_smarty_tpl->tpl_vars['geoCatItem']->value['CategoryName'];?>
"><?php echo $_smarty_tpl->tpl_vars['geoCatItem']->value['CategoryName'];?>
</a></li><?php }?><?php }} ?></ul></div><!-- /.sidebar-categories --></div><!-- /.sidebar-content --><?php }?>