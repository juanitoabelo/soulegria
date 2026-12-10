<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:13
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_listings.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11559013925c4175f88dd4b0-55395430%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'adae68fcc1733576882dc098417d6b14bf1250ff' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_listings.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '11559013925c4175f88dd4b0-55395430',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
?><!-- Listings page post/widgets --><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><?php if (count($_smarty_tpl->getVariable('resultList')->value)==0){?><?php }else{ ?><?php if ($_smarty_tpl->getVariable('myResult')->value['ListingTitle']!=''){?><!-- Listings Heading --><div class="widget widget-recent-posts animated fadeInUp delay_5ms"><h6 class="widget-title" itemprop="name">Additional Topic Resources</h6><div class="row"><div class="col-12"><!-- Free Listings Wrapper --><ul class=""><?php  $_smarty_tpl->tpl_vars['myResult'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myResult']->key => $_smarty_tpl->tpl_vars['myResult']->value){
?><?php if ($_smarty_tpl->tpl_vars['myResult']->value['IsLandingPage']==1){?><?php }else{ ?><li class=""><div class="row"><div class="col-12 col-md-4 col-lg-12"><!-- Listings Featured Image --><?php if ($_smarty_tpl->tpl_vars['myResult']->value['FeedImage']!=''){?><img class="img_object_fit_widget_side bdr1-lgry lazyload" data-src="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" /><?php }else{ ?><img class="img_object_fit_widget_side lazyload" data-src="/local/rfimg/image-placeholder.png" alt="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" /><?php }?><!-- /if $myResult.FeedImage != '' --></div><div class="col-12 col-md-8 col-lg-12"><!-- Listings Title --><h4 class=""><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
</a></h4><p class=""><?php echo substr(smarty_modifier_strip_tags(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myResult']->value['ListingDesc'])),0,165);?>
..</p></div></div><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
">Read more..</a></li><?php }?><!-- /if $myResult.IsLandingPage == 1 --><?php }} ?></ul></div><!-- /col --></div><!-- /row --></div><?php }?><!-- /if $myResult.ListingTitle != '' --><?php }?><!-- /if $resultList|count == 0 --><?php }?><!-- /if $showStates == false -->