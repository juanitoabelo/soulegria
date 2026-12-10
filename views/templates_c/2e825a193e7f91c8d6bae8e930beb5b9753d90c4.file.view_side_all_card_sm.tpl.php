<?php /* Smarty version Smarty3-RC3, created on 2019-12-16 10:19:46
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_all_card_sm.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5373993335df7bcb204c683-03541929%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2e825a193e7f91c8d6bae8e930beb5b9753d90c4' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_all_card_sm.tpl',
      1 => 1576516783,
    ),
  ),
  'nocache_hash' => '5373993335df7bcb204c683-03541929',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_function_counter')) include '/var/www/html/canopy/views/libs/plugins/function.counter.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
?><!-- card-sm <?php echo smarty_function_counter(array(),$_smarty_tpl->smarty,$_smarty_tpl);?>
 --><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->getVariable('blogPostItem')->value['FeedItemTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->getVariable('blogPostItem')->value['FeedItemURL'], null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedImage'],$_tmp1), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedThumb'],$_tmp2), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('blogPostItem')->value['CreatedDate'];?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDate"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedItem']['PostDate'],$_tmp3), null, null);?><div class="card card-sm"><div class="row gutters-0"><div class="col-4 col-md-3 col-lg-3-half"><a class="position-relative d-block h-lg-80px" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
"><img class="lazyload cover-full h-100px h-lg-100" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('postItemThumb')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /></a></div><!-- /.col-auto --><div class="col-8 col-md-9 col-lg-8-half align-self-center"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->getVariable('postItemTitle')->value),50);?>
</a></h6><ul class="separator-list  separator-lg-list-none mb-0"><li class="card-text author"><i class="fad fa-user-edit mr-3"></i><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('blogPostItem')->value['FeedItem']['AuthorURL'];?>
" name="author link"><?php echo $_smarty_tpl->getVariable('blogPostItem')->value['FeedItem']['AuthorName'];?>
</a></li><li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-3"></i><a class="text-muted" href="javascript:void(0)" name="disabled link"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%b %d');?>
</a></li></ul></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-sm -->