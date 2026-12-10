<?php /* Smarty version Smarty3-RC3, created on 2021-01-06 12:34:14
         compiled from "/srv/www/soulegria/views/templates/custom/front/aside/view_side_all_twitter_feed.tpl" */ ?>
<?php /*%%SmartyHeaderCode:17687678835ff610b674a6d7-45387245%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '004ca85124e342a8d168d9a8818fcaaf619247ff' => 
    array (
      0 => '/srv/www/soulegria/views/templates/custom/front/aside/view_side_all_twitter_feed.tpl',
      1 => 1608605628,
    ),
  ),
  'nocache_hash' => '17687678835ff610b674a6d7-45387245',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_regex_replace')) include '/srv/www/soulegria/views/libs/plugins/modifier.regex_replace.php';
?>
<style type="text/css">
.sidebar-content .twitter-timeline{width:100%!important}
@media (min-width:576px) and (max-width:767.98px) {
.sidebar-content .twitter-timeline{padding-right:3rem!important;padding-left:3rem!important}
}
@media (min-width:768px) and (max-width:991.98px) {
.sidebar-content .twitter-timeline{padding-right:6rem!important;padding-left:6rem!important}
}
</style>
<!-- Sidebar twitter feed --><?php if ($_smarty_tpl->getVariable('SocMedTwitterFull')->value!=''){?><div class="sidebar-content"><h5 class="title"><a href="<?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
" title="Tweets by <?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'/htt\w+\:\/\/twitter\.com\//','');?>
" rel="noopener noreferrer" target="_blank">@<?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'/htt\w+\:\/\/twitter\.com\//','');?>
</a></h5><!-- Twitter timeline feed --><div class="border"><a class="twitter-timeline" data-width="" data-height="600" data-theme="light" data-link-color="#00aced" data-lang="en"href="https://twitter.com/<?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'/htt\w+\:\/\/twitter\.com\//','');?>
?ref_src=twsrc%5Etfw">Tweets by <?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'/htt\w+\:\/\/twitter\.com\//','');?>
</a></div><!-- /.border --></div><!-- /.sidebar-content --><script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script><?php }?>