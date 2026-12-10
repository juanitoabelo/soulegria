<?php /* Smarty version Smarty3-RC3, created on 2019-12-13 13:47:05
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_topic_subtopic_resultlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15645144505df3f8c9ac9309-09790400%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2414f751e61d9edf90c3a2868c739b627a53b1f3' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_topic_subtopic_resultlist.tpl',
      1 => 1576270020,
    ),
  ),
  'nocache_hash' => '15645144505df3f8c9ac9309-09790400',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
?><div class="card card-sm<?php if ($_smarty_tpl->getVariable('subTopics')->index>=6){?> d-none<?php }?>"><div class="row gutters-0"><div class="col-4 col-md-3 col-lg-3-half"><a class="position-relative d-block h-lg-80px" href="/SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('subTopics')->value['TopicName'],' ','-');?>
/" title="<?php echo $_smarty_tpl->getVariable('subTopics')->value['TopicName'];?>
"><img class="lazyload cover-full h-100px h-lg-100" src="<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp1=ob_get_clean();?><?php echo smarty_modifier_default($_smarty_tpl->getVariable('subTopics')->value['FeedThumb'],$_tmp1);?>
" data-src="<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp2=ob_get_clean();?><?php echo smarty_modifier_default($_smarty_tpl->getVariable('subTopics')->value['FeedImage'],$_tmp2);?>
" alt="<?php echo $_smarty_tpl->getVariable('subTopics')->value['TopicName'];?>
" /></a></div><!-- /.col-auto --><div class="col-8 col-md-9 col-lg-8-half align-self-center"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="/SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('subTopics')->value['TopicName'],' ','-');?>
/" name="blog post link"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->getVariable('subTopics')->value['TopicName']),50);?>
</a></h6><ul class="separator-list separator-lg-list-none mb-0"><li class="card-text author"><i class="fad fa-user-edit mr-3"></i><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('subTopics')->value['FeedItem']['AuthorURL'];?>
" name="author link"><?php echo $_smarty_tpl->getVariable('subTopics')->value['AuthorName'];?>
</a></li><li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-3"></i><a class="text-muted" href="javascript:void(0)" name="disabled link"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('subTopics')->value['CreatedDate'],'%b %d');?>
</a></li></ul></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-sm -->