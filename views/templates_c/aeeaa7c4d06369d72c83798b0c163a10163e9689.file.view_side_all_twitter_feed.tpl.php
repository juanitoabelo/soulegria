<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:15:05
         compiled from "/var/www/html/soulegria/views/templates/custom/front/aside/view_side_all_twitter_feed.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2078513063652c01f924b950-09984122%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'aeeaa7c4d06369d72c83798b0c163a10163e9689' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/aside/view_side_all_twitter_feed.tpl',
      1 => 1696915002,
    ),
  ),
  'nocache_hash' => '2078513063652c01f924b950-09984122',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_regex_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.regex_replace.php';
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