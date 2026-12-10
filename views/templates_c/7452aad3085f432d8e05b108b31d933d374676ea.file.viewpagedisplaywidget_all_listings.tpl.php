<?php /* Smarty version Smarty3-RC3, created on 2018-01-11 14:08:19
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewpagedisplaywidget_all_listings.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3968304185a57d2435dbef6-96409437%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7452aad3085f432d8e05b108b31d933d374676ea' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewpagedisplaywidget_all_listings.tpl',
      1 => 1514385759,
    ),
  ),
  'nocache_hash' => '3968304185a57d2435dbef6-96409437',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
?><!-- display on any page other than parent geopages --><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><!--=== BEGIN LISTINGS ===--><div class="post-wrapper-content" id="page_listings"><div class="searchboxcontent"><!-- display only if any listings/companies exist --><?php if (count($_smarty_tpl->getVariable('resultList')->value)>=1){?><!-- Listings Heading --><div class="listingHeading"><i class="fa fa-angle-double-down"></i> Additional <br class="list_heading_xs" />Topic Resources <i class="fa fa-angle-double-down"></i></div><!-- display loop for each applicable listing/company --><?php  $_smarty_tpl->tpl_vars['myResult'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myResult']->key => $_smarty_tpl->tpl_vars['myResult']->value){
?><!-- display only company page (vs listing) --><?php if ($_smarty_tpl->tpl_vars['myResult']->value['IsLandingPage']==1){?><!-- display only 'premium' company page --><?php if ($_smarty_tpl->tpl_vars['myResult']->value['IsPremium']){?><!--=== PREMIUM COMPANY LISTINGS ===--><div class="companyWrap" id="company_prem"><!-- Featured Image --><a href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
"><img class="listingImg" src="<?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['myResult']->value['FeedImage'],'/rfimg/generic-company-logo.png');?>
" longdesc="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" /></a><!-- Company Title --><div class="listingTitle"><a href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
</a></div><!-- Company Slogan --><div class="listingSubtitle"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['SubTitle'];?>
</div><!-- Company Location --><div class="listingLocation"><i class="fa fa-map-marker"></i><?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyAddress'];?>
, <br class="list_location_xs" /><?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyCity'];?>
, <?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyState'];?>
 <?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyZip'];?>
</div><!-- Company Phone --><div class="listingPhone"><a href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
"><i class="fa fa-phone-square"></i><?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyPhone'];?>
</a></div><a class="visit_profile" href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
">Visit My Profile</a></div><!-- /premium company listings --><?php }else{ ?><!-- #myResult.IsPremium --><!--=== FREE COMPANY LISTINGS ===--><div class="companyWrap" id="company_free"><!-- Featured Image --><a class="logo_anchor" href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
"><img class="listingImg" src="/rfimg/generic-company-logo.png" longdesc="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" /><span class="co_name"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
</span></a><!-- Company Title --><div class="listingTitle"><a href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
</a></div><!-- Company Location --><div class="listingLocation"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyCity'];?>
, <?php echo $_smarty_tpl->tpl_vars['myResult']->value['CompanyState'];?>
</div><!-- Company Description --><div class="listingDescrip"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myResult']->value['ListingDesc']),180);?>
<a class="view_more" href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
">View more</a></div></div><!-- /free company listing --><?php }?><!-- else/not #myResult.IsPremium --><?php }else{ ?><!-- #myResult.IsLandingPage == 1 --><!--=== FREE EXTERNAL LISTINGS ===--><div class="listingWrap" id="external_listing"><!-- Featured Image --><img class="listingImg" src="<?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['myResult']->value['FeedImage'],'/rfimg/generic-company-logo.png');?>
" longdesc="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
" /><!-- Listing Title --><div class="listingTitle"><a href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
"><?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
</a></div><!-- Listing Link --><cite><?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myResult']->value['ListingURL'],'https://','');?>
<i class="caretDown fa-caret-down"></i></cite><!-- Listing Description --><div class="listingDescrip"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myResult']->value['ListingDesc']),160);?>
<a class="read_more" href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
">Read more..</a><a class="view_more" href="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myResult']->value['ListingTitle'];?>
">View more</a></div></div><!-- /free external listing --><?php }?><!-- else/not #myResult.IsLandingPage == 1 --><?php }} ?><!-- #resultList item=myResult --><?php }else{ ?><?php }?><!-- #resultList|count >= 1 --></div><!-- /searchboxcontent --></div><!-- /page_listings --><?php }?><!-- #showStates == false -->