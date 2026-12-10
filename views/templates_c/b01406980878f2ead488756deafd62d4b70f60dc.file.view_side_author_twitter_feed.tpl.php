<?php /* Smarty version Smarty3-RC3, created on 2019-12-02 18:26:43
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_author_twitter_feed.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18770111915de5b9d37a40c3-90178902%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b01406980878f2ead488756deafd62d4b70f60dc' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_author_twitter_feed.tpl',
      1 => 1575336370,
    ),
  ),
  'nocache_hash' => '18770111915de5b9d37a40c3-90178902',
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
<!-- sidebar twitter feed --><?php if ($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL']!=''){?><div class="sidebar-content"><h5 class="title"><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'];?>
" title="Tweets by <?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'],'/htt\w+\:\/\/twitter\.com\//','');?>
" rel="noopener noreferrer" target="_blank">@<?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'],'/htt\w+\:\/\/twitter\.com\//','');?>
</a></h5><!-- Twitter timeline feed --><div class="border"><a class="twitter-timeline" data-width="" data-height="400" data-theme="light" data-link-color="#00aced" data-lang="en"href="https://twitter.com/<?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'],'/htt\w+\:\/\/twitter\.com\//','');?>
?ref_src=twsrc%5Etfw">Tweets by <?php echo smarty_modifier_regex_replace($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'],'/htt\w+\:\/\/twitter\.com\//','');?>
</a></div><!-- /.border --></div><!-- /.sidebar-content --><!-- twitter feed script --><script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script><?php }?>