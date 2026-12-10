<?php /* Smarty version Smarty3-RC3, created on 2019-01-13 01:35:04
         compiled from "/var/www/html/canopy/views/templates//core/front/bodysearchlandingpagegroup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3104402825c3af8385e6fa1-58573939%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '551e350d9fd9afffb4022d037b0858e1b79bf57b' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodysearchlandingpagegroup.tpl',
      1 => 1506120379,
    ),
  ),
  'nocache_hash' => '3104402825c3af8385e6fa1-58573939',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/custom/front/headerlisting.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<div class="mh-el page-sidebar">
	<div class="container pdt50 pdb50">
		<div class="row">
			<div class="col-sm-12">
				<h1 class="title"><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 Groups</h1>
				<div class="row facility-info">
					<div class="col-xs-12 col-sm-6 listing-subtitle">
						<div>
							<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SubTitle'];?>
<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SubTitle']!=''){?>,&nbsp;<?php }?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyCity'];?>
, <?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyState'];?>

						</div>
					</div>
					<div class="col-xs-6 col-sm-3">
						<p class="tc-phone"><i class="fa fa-phone" aria-hidden="true"></i> <?php if ($_smarty_tpl->getVariable('phone')->value!=''){?><?php echo $_smarty_tpl->getVariable('phone')->value;?>
<?php }?></p>
					</div>
					<div class="col-xs-6 col-sm-3"><img class="verified" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" src="<?php echo $_smarty_tpl->getVariable('CompanyLogo')->value;?>
" /></div>
				</div>
			</div>
		</div>
		<div class="space-90"></div>
		<div class="row">
			<div class="col-sm-12">
				<div class="col-sm-4">
					<div id="facility-summary">
						<?php if ($_smarty_tpl->getVariable('listingDetails')->value['CompanyImage']!=''){?>
            <figure>
              <img src="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
" class="img_object_fit_landing_profile"/>
            </figure>
						<?php }else{ ?>
						<div><img src="/img/search/profile-avatar.png" alt="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 avatar image" class="img_object_fit_landing_profile"/></div>
						<?php }?>
						<div class="mb mt">
							<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
LandingPage/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">About Me</a>
							<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Articles/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">My Articles</a>
							<a class="btn btn-primary info active" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Groups/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">Groups</a>
							<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Social/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">My Social Media</a>
							<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Reviews/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">Reviews</a>
							<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Locations/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">Add'l Locations</a>
						</div>
						<div class="mb mt">
							<!-- AddThis Button BEGIN -->
							<a class="btn btn-info info addthis_button" href="https://www.addthis.com/bookmark.php?v=300&amp;pubid=xa-51416432529359d9">Share This Page</a>
							<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=xa-51416432529359d9"></script>
							<!-- AddThis Button END -->
							<?php if ($_smarty_tpl->getVariable('listingDetails')->value['CompanyURL']!=''){?><a class="btn btn-info info" href="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyURL'];?>
">Visit My Website</a><?php }?>
						</div>
					</div>
				</div>
        
				<div class="col-sm-8">
					<div class="col-sm-12">
						<h3 class="insurance">My Groups</h3>
					</div>
					<?php if ($_smarty_tpl->getVariable('countGroup')->value==0){?>
					<div style='position:relative;font-size:16px;text-align:center;width:100%;top:30px;'><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 does not have any groups listed.</div>
					<?php }else{ ?>
					<?php  $_smarty_tpl->tpl_vars['myGroup'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('groupList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGroup']->key => $_smarty_tpl->tpl_vars['myGroup']->value){
?>
					<!-- Group Details -->
					<div class="col-sm-6">
						<h4 class="profile"><?php echo $_smarty_tpl->tpl_vars['myGroup']->value['GroupName'];?>
</h4>
						<p>
							<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['Summary'];?>

						</p>
					</div>
					<div class="col-sm-6">
						<h4 class="profile">Group Details</h4>
						<p>
							<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['Address'];?>
<br />
							<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['City'];?>
, <?php echo $_smarty_tpl->tpl_vars['myGroup']->value['State'];?>
 <?php echo $_smarty_tpl->tpl_vars['myGroup']->value['Zip'];?>
<br />
							<br />
							<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['GroupDate'];?>
<br />
							<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['GroupTime'];?>
<br />
							<br />
							<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['Attendees'];?>

						</p>
					</div>
					<!-- End Group Details -->
					<div class="container clearfix"></div>
					<?php }} ?>
					<?php }?>
				</div>
			</div>
		</div>
    
    <!--**REQUIRED FOR RED FROG CDP FUNCTIONALITY**
    **Auto Structured Data Markup**-->
    <div style="display:none">
      <?php echo $_smarty_tpl->getVariable('ScriptSchemaLandingPrem')->value;?>

    </div><!--/structured data markup-->
	</div>
</div>
</div>
<?php $_template = new Smarty_Internal_Template("/custom/front/footerlisting.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>