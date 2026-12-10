<?php /* Smarty version Smarty3-RC3, created on 2019-12-16 10:19:45
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_all_carousel.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8722294285df7bcb1ed2829-02639773%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b29a6f5746d1421e05f7bb48c2723bd87bb88922' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_all_carousel.tpl',
      1 => 1576516783,
    ),
  ),
  'nocache_hash' => '8722294285df7bcb1ed2829-02639773',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_function_counter')) include '/var/www/html/canopy/views/libs/plugins/function.counter.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip.php';
?><!-- carousel item <?php echo smarty_function_counter(array(),$_smarty_tpl->smarty,$_smarty_tpl);?>
 --><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->getVariable('blogPostItem')->value['FeedItemTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->getVariable('blogPostItem')->value['FeedItemURL'], null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedImage'],$_tmp1), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedThumb'],$_tmp2), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('blogPostItem')->value['CreatedDate'];?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDate"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedItem']['PostDate'],$_tmp3), null, null);?><?php ob_start();?><?php echo smarty_modifier_strip_tags($_smarty_tpl->getVariable('blogPostItem')->value['FeedItemDesc'],false);?>
<?php $_tmp4=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDescription"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('blogPostItem')->value['FeedItem']['MetaDesc'],$_tmp4), null, null);?><div class="carousel-item<?php if ($_smarty_tpl->getVariable('blogPostItem')->first){?> active<?php }?>"><div class="card card-lg"><div class="row gutters-0"><div class="col-12 col-md-4 col-lg-12"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px" src="<?php echo $_smarty_tpl->getVariable('postItemThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('postItemImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /><div class="date"><span class="day"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%d');?>
</span><span class="month"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%B');?>
</span></div></a></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->getVariable('postItemTitle')->value),50);?>
</a></h6><p class="card-text"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip($_smarty_tpl->getVariable('postItemDescription')->value)),140);?>
</p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-lg --></div><!-- /.carousel-item -->