<?php /* Smarty version Smarty3-RC3, created on 2019-12-02 19:47:44
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_all_twitter_feed.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5164791615de5ccd0d25861-81086094%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '18c6339ef290a75ac57d8233b883aa74bfb1d5ee' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_all_twitter_feed.tpl',
      1 => 1575341262,
    ),
  ),
  'nocache_hash' => '5164791615de5ccd0d25861-81086094',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_regex_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.regex_replace.php';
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