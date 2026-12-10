<?php /* Smarty version Smarty3-RC3, created on 2025-01-11 22:19:17
         compiled from "/var/www/html/soulegria/views/templates/custom/front/aside/view_side_topic_subtopic_resultlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:656419163678350d5aeb9b2-04620112%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e3ae5dca74a81157bdd2a484e457f96b1f318d6f' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/aside/view_side_topic_subtopic_resultlist.tpl',
      1 => 1696914990,
    ),
  ),
  'nocache_hash' => '656419163678350d5aeb9b2-04620112',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/soulegria/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
?><?php $_smarty_tpl->tpl_vars["subtopicTitle"] = new Smarty_variable($_smarty_tpl->getVariable('subTopics')->value['TopicName'], null, null);?><?php $_smarty_tpl->tpl_vars["subtopicURL"] = new Smarty_variable(smarty_modifier_replace($_smarty_tpl->getVariable('subTopics')->value['TopicName'],' ','-'), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["subtopicImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('subTopics')->value['FeedImage'],$_tmp1), null, null);?><?php $_smarty_tpl->tpl_vars["subtopicDate"] = new Smarty_variable($_smarty_tpl->getVariable('subTopics')->value['PostDate'], null, null);?><?php $_smarty_tpl->tpl_vars["subtopicDescription"] = new Smarty_variable(smarty_modifier_replace(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('subTopics')->value['TopicDesc']),false),'"','&quot;'), null, null);?><?php $_smarty_tpl->tpl_vars["subtopicAuthor"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('subTopics')->value['AuthorName'],'Admin User'), null, null);?><?php $_smarty_tpl->tpl_vars["subtopicAuthorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('subTopics')->value['AuthorURL'],'/Author/Admin-User-99/'), null, null);?><div class="card card-sm<?php if ($_smarty_tpl->getVariable('subTopics')->index>=6){?> d-none<?php }?>"><div class="row gutters-0"><div class="col-4 col-md-3 col-lg-3-half"><a class="position-relative d-block h-lg-80px" href="/SearchResult/q/<?php echo $_smarty_tpl->getVariable('subtopicURL')->value;?>
/" title="<?php echo $_smarty_tpl->getVariable('subtopicTitle')->value;?>
"><img class="lazyload cover-full h-100px h-lg-100" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('subtopicImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('subtopicTitle')->value;?>
" /></a></div><div class="col-8 col-md-9 col-lg-8-half align-self-center"><div class="card-body"><h6 class="card-title"><a class="d-block tap-target-12" href="/SearchResult/q/<?php echo $_smarty_tpl->getVariable('subtopicURL')->value;?>
/" name="<?php echo $_smarty_tpl->getVariable('subtopicTitle')->value;?>
 post link"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('subtopicTitle')->value,50);?>
</a></h6><ul class="separator-list separator-lg-list-none mb-0"><li class="card-text author"><i class="fad fa-user-edit mr-4"></i><a class="d-sm-none text-muted" href="<?php echo $_smarty_tpl->getVariable('subtopicAuthorURL')->value;?>
" name="author link"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('subtopicAuthor')->value,14,'..',true);?>
</a><a class="d-none d-sm-inline d-lg-none text-muted" href="<?php echo $_smarty_tpl->getVariable('subtopicAuthorURL')->value;?>
" name="author link"><?php echo $_smarty_tpl->getVariable('subtopicAuthor')->value;?>
</a><a class="d-none d-lg-inline text-muted" href="<?php echo $_smarty_tpl->getVariable('subtopicAuthorURL')->value;?>
" name="author link"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('subtopicAuthor')->value,19,'..',true);?>
</a></li><li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-4"></i><a class="d-sm-none text-muted" href="javascript:void(0)" name="disabled link"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('subtopicDate')->value,'%b %d');?>
</a><a class="d-none d-sm-inline text-muted" href="javascript:void(0)" name="disabled link"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('subtopicDate')->value,'%b %d, %Y');?>
</a></li></ul>				</div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card.card-sm -->