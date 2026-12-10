<?php /* Smarty version Smarty3-RC3, created on 2019-07-26 18:54:59
         compiled from "/var/www/html/canopy/views/templates//core/front/bodysearchlandingpagetestimonial.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6390245565c3af9807ff833-72710728%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '13579fa03c1c94b172e72747733b1adf065745d1' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodysearchlandingpagetestimonial.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '6390245565c3af9807ff833-72710728',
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
 Reviews</h1>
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
														<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Social/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">My Social Media</a>
							<a class="btn btn-primary info active" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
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
					<h3 class="insurance">Reviews</h3>
					<?php if ($_smarty_tpl->getVariable('countTest')->value==0){?>
					<div class="col-sm-12 review">Be the first to leave a review for <?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
!</div>
					<?php }else{ ?>
					<?php  $_smarty_tpl->tpl_vars['myTest'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('testList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTest']->key => $_smarty_tpl->tpl_vars['myTest']->value){
?>
					<?php if ($_smarty_tpl->tpl_vars['myTest']->value['IsRejected']==0){?>
					<div class="col-sm-12 review">
						<div style="margin-bottom: 20px;" class="col-sm-3">
							<h3 class="profile fntsz17 mgt2"><?php echo $_smarty_tpl->tpl_vars['myTest']->value['TestimonialSubject'];?>
:</h3>
              <?php if ($_smarty_tpl->tpl_vars['myTest']->value['Stars']==1){?>
							<i class="fa fa-star"></i>
              <?php }?>
              <?php if ($_smarty_tpl->tpl_vars['myTest']->value['Stars']==2){?>
							<i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <?php }?>
              <?php if ($_smarty_tpl->tpl_vars['myTest']->value['Stars']==3){?>
							<i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <?php }?>
              <?php if ($_smarty_tpl->tpl_vars['myTest']->value['Stars']==4){?>
							<i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <?php }?>
              <?php if ($_smarty_tpl->tpl_vars['myTest']->value['Stars']==5){?>
							<i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
							<?php }?>
							<?php if ($_smarty_tpl->tpl_vars['myTest']->value['Stars']==0){?>
              <?php }?>
						</div>
						<div class="col-sm-9">
							<p><?php echo $_smarty_tpl->tpl_vars['myTest']->value['TestimonialText'];?>
</p>
						</div>
					</div>
					<?php }?>
					<?php }} ?>
					<?php }?>
				</div>
			</div>
		</div>
		
		<style>
			.rating > span.active:before,
			.rating > span.active ~ span:before {
			content: "\2605";
			position: absolute;
			}
		</style>
		
		<div class="col-sm-12 review">
			<div class="col-xs-12 col-sm-4">
				<h3 class="fntsz32">Leave Your Review</h3>
				<div class="rating">
					<span id='ratestar5' onclick="jQuery('#StarsSet').val('5');jQuery('#ratestar5').addClass('active');jQuery('#ratestar4').removeClass('active');jQuery('#ratestar3').removeClass('active');jQuery('#ratestar2').removeClass('active');jQuery('#ratestar1').removeClass('active');return false;">☆</span>
          <span id='ratestar4' onclick="jQuery('#StarsSet').val('4');jQuery('#ratestar5').removeClass('active');jQuery('#ratestar4').addClass('active');jQuery('#ratestar3').removeClass('active');jQuery('#ratestar2').removeClass('active');jQuery('#ratestar1').removeClass('active');return false;">☆</span>
          <span id='ratestar3' onclick="jQuery('#StarsSet').val('3');jQuery('#ratestar5').removeClass('active');jQuery('#ratestar4').removeClass('active');jQuery('#ratestar3').addClass('active');jQuery('#ratestar2').removeClass('active');jQuery('#ratestar1').removeClass('active');return false;">☆</span>
          <span id='ratestar2' onclick="jQuery('#StarsSet').val('2');jQuery('#ratestar5').removeClass('active');jQuery('#ratestar4').removeClass('active');jQuery('#ratestar3').removeClass('active');jQuery('#ratestar2').addClass('active');jQuery('#ratestar1').removeClass('active');return false;">☆</span>
          <span id='ratestar1' onclick="jQuery('#StarsSet').val('1');jQuery('#ratestar5').removeClass('active');jQuery('#ratestar4').removeClass('active');jQuery('#ratestar3').removeClass('active');jQuery('#ratestar2').removeClass('active');jQuery('#ratestar1').addClass('active');return false;">☆</span>
				</div>
			</div>
			<div class="col-xs-12 col-sm-8">
				<form action="/api/newtestimonial/" method="post" name="prof_register" enctype="multipart/form-data" autocomplete="on">
					<input type="hidden" id="StarsSet" name="Stars" value="0" />
					<input type="hidden" name="SearchListingID" value="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SearchListingID'];?>
" />
					<input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Reviews/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/" />
					<div class="form-group">
						<input type="text" name="Subject" placeholder="Name" class="form-control" />
					</div>
					<div class="form-group">
						<textarea placeholder="Review" name="Testimonial" class="form-control"></textarea>
					</div>
					<div class="col-xs-12 col-sm-9 privacy">This communication is 100% private and protected. <br />Your information will not be shared with anyone. <i class="fa fa-lock"></i> </div>
					<div class="form-group col-xs-12 col-sm-3">
						<input type="submit" value="Submit Review" class="btn btn-primary" />
					</div>
				</form>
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