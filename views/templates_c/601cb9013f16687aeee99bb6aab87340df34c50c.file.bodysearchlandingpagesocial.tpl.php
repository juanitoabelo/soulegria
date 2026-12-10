<?php /* Smarty version Smarty3-RC3, created on 2019-07-31 12:31:22
         compiled from "/var/www/html/canopy/views/templates//core/front/bodysearchlandingpagesocial.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16735851775c3af96db656d8-14727901%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '601cb9013f16687aeee99bb6aab87340df34c50c' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodysearchlandingpagesocial.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '16735851775c3af96db656d8-14727901',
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
 Social Media</h1>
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
						<h3 class="insurance">My Social Media</h3>
						<div class="lp_main_div">
							<div style="position:relative;top:40px;">
								<p data-plugin="cr-tracking-ext" class="meta clearfix">
									<a href="<?php if ($_smarty_tpl->getVariable('listingDetails')->value['FBURL']!=''){?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['FBURL'];?>
<?php }else{ ?>http://www.facebook.com<?php }?>" target="_blank"><i class="social-icon sicon-facebook"></i></a>
									<a href="<?php if ($_smarty_tpl->getVariable('listingDetails')->value['TWURL']!=''){?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['TWURL'];?>
<?php }else{ ?>http://www.twitter.com<?php }?>" target="_blank"><i class="social-icon sicon-twitter"></i></a>
									<a href="<?php if ($_smarty_tpl->getVariable('listingDetails')->value['GPURL']!=''){?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['GPURL'];?>
<?php }else{ ?>http://plus.google.com<?php }?>" target="_blank"><i class="social-icon sicon-gplus"></i></a>
									<a href="<?php if ($_smarty_tpl->getVariable('listingDetails')->value['YTURL']!=''){?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['YTURL'];?>
<?php }else{ ?>http://www.youtube.com<?php }?>" target="_blank"><i class="social-icon sicon-play"></i></a>
																		<a href="<?php if ($_smarty_tpl->getVariable('listingDetails')->value['LIURL']!=''){?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['LIURL'];?>
<?php }else{ ?>http://www.linkedin.com<?php }?>" target="_blank"><i class="social-icon sicon-linkedin"></i></a>
								</p>
							</div>
						</div>
					</div>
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