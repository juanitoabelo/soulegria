<?php /* Smarty version Smarty3-RC3, created on 2019-12-11 01:29:34
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_topic_card_sm_fallback.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14907893595df0a8ee2771e9-42920082%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'aafcde1c499b69e94f52cf61aa3232730910c1c7' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_topic_card_sm_fallback.tpl',
      1 => 1576052971,
    ),
  ),
  'nocache_hash' => '14907893595df0a8ee2771e9-42920082',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
?><div class="card card-sm"><div class="row gutters-0"><div class="col-4 col-md-3 col-lg-3-half"><a class="position-relative d-block h-lg-80px" href="<?php echo $_smarty_tpl->getVariable('blogPostItem')->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('blogPostItem')->value['FeedItemTitle'];?>
"><img class="lazyload cover-full h-100px h-lg-100"<?php if ($_smarty_tpl->getVariable('blogPostItem')->value['FeedImage']!=''){?>src="<?php echo $_smarty_tpl->getVariable('blogPostItem')->value['FeedThumb'];?>
" data-src="<?php echo $_smarty_tpl->getVariable('blogPostItem')->value['FeedImage'];?>
"<?php }else{ ?>src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"<?php }?> alt="<?php echo $_smarty_tpl->getVariable('blogPostItem')->value['FeedItemTitle'];?>
" /></a></div><!-- /.col-auto --><div class="col-8 col-md-9 col-lg-8-half align-self-center"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('blogPostItem')->value['FeedItemURL'];?>
" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->getVariable('blogPostItem')->value['FeedItemTitle']),50);?>
</a></h6><ul class="separator-list  separator-lg-list-none mb-0"><li class="card-text author"><i class="fad fa-user-edit mr-4"></i><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('blogPostItem')->value['AuthorURL'];?>
" name="author link"><?php echo $_smarty_tpl->getVariable('blogPostItem')->value['AuthorName'];?>
</a></li><li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-4"></i><a class="text-muted" href="javascript:void(0)" name="disabled link"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('blogPostItem')->value['CreatedDate'],'%b %d');?>
</a></li></ul></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-sm -->