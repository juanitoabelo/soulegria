<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:13
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewpagedisplaywidget_listings.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6096710585c3af7f47d1e66-98206507%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0e349130808a03598bb3b38d473bd9b8c5dcfdb7' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewpagedisplaywidget_listings.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '6096710585c3af7f47d1e66-98206507',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><!-- Listings page post/widgets --><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><div class="post-wrapper-content" id="page_listings"><div class="searchboxcontent"><?php if (count($_smarty_tpl->getVariable('resultList')->value)==0){?><!----><?php }else{ ?><!-- Listings Heading --><h3>Additional Topic Resources</h3><?php  $_smarty_tpl->tpl_vars['myResult'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myResult']->key => $_smarty_tpl->tpl_vars['myResult']->value){
?><?php if ($_smarty_tpl->tpl_vars['myResult']->value['ListingTitle']!=''){?><?php if ($_smarty_tpl->tpl_vars['myResult']->value['IsLandingPage']==1){?><?php if ($_smarty_tpl->tpl_vars['myResult']->value['IsPremium']){?><div class="container"><div class="row"><div class="col-md-12"><div class="row facility-info"><div class="col-12 col-md-6"><div><a class="landing-title" href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
"><h4><?php echo substr($_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'],0,60);?>
</h4></a></div></div><div class="right40 col-12 col-md-6"></div></div></div></div><div class="space-90-listing col-md-12"></div><div class="row mgl0 mgr0"><div class="col-md-3 pdl0"><div id="facility-summary"><div><img class="profile-image" src="<?php if ($_smarty_tpl->tpl_vars['myResult']->value['FeedImage']!=''){?><?php echo $_smarty_tpl->tpl_vars['myResult']->value['FeedImage'];?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/profiles/profile-avatar.svg<?php }?>" alt="profile image of business" title="company profile image" /></div></div></div><div class="col-md-9"><div class="col-md-12 wdtp97-5 fntsz16"><div class="lnhgt5 mgt-5"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['SubTitle'];?>
</div><div class="fntsz16 mgt6 vertalignm lnhgt5"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyAddress'];?>
, <?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyCity'];?>
, <?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyState'];?>
 <?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyZip'];?>
<br /><span class="fas fa-phone-square clr-dgry pdrp1 ltrsp2"></span><?php if ($_smarty_tpl->tpl_vars['myResult']->value['CompanyPhone']==''){?>N/A<?php }?><?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyPhone'];?>
<br /><span class="fas fa-external-link-square-alt clr-dgry pdrp1 ltrsp2"></span><span class="textdec-n clr-lochmara"><?php if ($_smarty_tpl->tpl_vars['myResult']->value['CompanyURL']==''){?>N/A<?php }else{ ?><?php echo substr($_smarty_tpl->tpl_vars['myResult']->value['CompanyURL'],0,50);?>
<?php }?></span></div><div class="mgt20 mgb20"><a href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" class="btn btn-primary claim">Visit My Profile</a></div></div></div></div></div><?php }else{ ?><div class="container"><div class="row"><div class="col-md-12"><div class="row facility-info"><div class="col-12 col-md-12"><div><a href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" class="my-result"><h4><?php echo substr($_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'],0,60);?>
</h4></a></div></div></div></div></div><div class="space-90-listing col-md-12"></div><div class="row"><div class="col-md-2"><div id="facility-summary"><div><img src="/img/profiles/profile-avatar.svg" class="profile-image" alt="generic avatar" title="avatar image" /></div></div></div><div class="col-md-9"><div class="pos-rel fntsz15"><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myResult']->value['ListingDesc']),0,170);?>
...</div></div></div></div><?php }?><!-- /if $myResult.IsPremium --><?php }else{ ?><!-- Free Listings Wrapper --><div class="subtopWrap"><!-- Listings Featured Image --><?php if ($_smarty_tpl->tpl_vars['myResult']->value['FeedImage']!=''){?><img class="subtopImg" src="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['FeedImage'];?>
" longdesc="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" /><?php }else{ ?><img class="subtopImg" src="/local/rfimg/image-placeholder.png" longdesc="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" /><?php }?><!-- /if $myResult.FeedImage != '' --><!-- Listings Title --><div class="subtopTitle"><a href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
</a></div><!-- Listings Link --><cite><?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myResult']->value['ListingURL'],'http://','');?>
<i class="caretDown fa-caret-down"></i></cite><!-- Listings Description --><div class="subtopDescrip"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myResult']->value['ListingDesc']),138);?>
</div><a class="read_more" href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
">Read more..</a></div><!-- /free listings wrapper --><?php }?><!-- /if $myResult.IsLandingPage == 1 --><?php }?><!-- /if $myResult.ListingTitle != '' --><?php }} ?><?php }?><!-- /if $resultList|count == 0 --></div></div><?php }?><!-- /if $showStates == false -->