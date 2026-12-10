<?php /* Smarty version Smarty3-RC3, created on 2023-10-16 02:31:21
         compiled from "/var/www/html/soulegria/views/templates/custom/front/aside/view_side_all_card_lg.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1406828164652cf4d94829a6-57629004%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '90b13e1a0b95a2ce582c1ae02d8692fce9aa96fe' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/aside/view_side_all_card_lg.tpl',
      1 => 1696914999,
    ),
  ),
  'nocache_hash' => '1406828164652cf4d94829a6-57629004',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_function_counter')) include '/var/www/html/soulegria/views/libs/plugins/function.counter.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/soulegria/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/soulegria/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
?><!-- card-lg <?php echo smarty_function_counter(array(),$_smarty_tpl->smarty,$_smarty_tpl);?>
 --><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->getVariable('blogPostItem')->value['FeedItemTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->getVariable('blogPostItem')->value['FeedItemURL'], null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedImage'],$_tmp1), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('blogPostItem')->value['CreatedDate'];?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDate"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedItem']['PostDate'],$_tmp2), null, null);?><?php ob_start();?><?php echo smarty_modifier_strip_tags($_smarty_tpl->getVariable('blogPostItem')->value['FeedItemDesc'],false);?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDescription"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedItem']['MetaDesc'],$_tmp3), null, null);?><?php $_smarty_tpl->tpl_vars["author"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['AuthorName'],'Admin User'), null, null);?><?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['AuthorURL'],'javascript:void(0)'), null, null);?><div class="card card-lg"><div class="row gutters-0"><div class="col-12 col-md-4 col-lg-12"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('postItemImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /><div class="date"><span class="day"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%d');?>
</span><span class="month"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%B');?>
</span></div></a></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip($_smarty_tpl->getVariable('postItemTitle')->value)),50);?>
</a></h6><p class="d-md-none-only card-text italic">By: <a class="" href="<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
"><?php echo $_smarty_tpl->getVariable('author')->value;?>
</a></p><p class="card-text"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip($_smarty_tpl->getVariable('postItemDescription')->value)),140);?>
</p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-lg -->