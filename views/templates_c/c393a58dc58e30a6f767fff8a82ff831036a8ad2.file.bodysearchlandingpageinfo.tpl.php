<?php /* Smarty version Smarty3-RC3, created on 2020-03-11 09:31:18
         compiled from "/var/www/html/canopy/views/templates//core/front/bodysearchlandingpageinfo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11808817805e690446bc4ad1-49741863%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c393a58dc58e30a6f767fff8a82ff831036a8ad2' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodysearchlandingpageinfo.tpl',
      1 => 1583874835,
    ),
  ),
  'nocache_hash' => '11808817805e690446bc4ad1-49741863',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('ListingPagePrem')->value, null, null);?>
<?php $_template = new Smarty_Internal_Template("custom/front/headerlisting.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('ListingPagePrem')->value;?>
 ==--><section id="" class="container-fluid px-0"><div class="row justify-content-center"><div class="col-12 align-self-center"><!-- breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center mb-0"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('listingTitle')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
</span></li></ol></nav></div><!-- /.col --></div><!-- /.row --></section><!-- /.container --><!--== <?php echo $_smarty_tpl->getVariable('ListingPagePrem')->value;?>
 ==--><article id="listing_prem" class="section container-fluid px-0"><div class="row"><div class="col-12"><!-- header/title --><div class="border-bottom border-gray-t5 shadow-sm"><div class="container"><h1 class="mb-0"><a class="" href="<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
"><span class="d-block h3 mb-8"><?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
</span><span class="d-block h6 mb-10 font-600 text-muted"><?php echo $_smarty_tpl->getVariable('listingCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('listingState')->value;?>
</span></a></h1></div><!-- /.container --></div><!-- /header/title --><div class="container"><div class="row gutters-md-0 shadow-sm"><!-- Listing logo --><div class="col-12 col-md-4-half col-xl-4"><img class="lazyload cover-full h-auto h-md-250px h-lg-350px h-xl-375px border border-gray-t5 border-top-0 border-md-right-0" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('listingLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
 logo" /></div><!-- /.col --><!-- Listing map --><div class="col-12 col-md-7-half col-xl-8"><div class="embed-responsive embed-responsive-16by9 h-md-250px h-lg-350px h-xl-375px border border-gray-t5 border-top-0"><iframe class="lazyload embed-responsive-item" data-src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA43LRXJGfjngm9v9uqZAo9LwnhbI3Hbrk&q=<?php echo $_smarty_tpl->getVariable('listingAddress')->value;?>
" allowfullscreen></iframe></div><!-- /.embed-responsive --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><!-- About info --><div class="my-40 py-30 shadow-sm text-center bg-secondary text-white"><div class="container"><p class="mb-0 font-body-8 font-700 letter-spacing-2-0">ABOUT</p><h3 class="h5 mb-0 font-600 italic"><?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
</h3></div><!-- /.container --></div><!-- /header/title --><div class="container"><div class="row"><div class="col-12"><div class="content clearfix"><?php echo $_smarty_tpl->getVariable('listingContent')->value;?>
</div></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><!-- Contact info --><div class="my-40 py-30 shadow-sm text-center bg-primary text-white"><div class="container"><p class="mb-0 font-body-8 font-700 letter-spacing-2-0">CONTACT</p><h3 class="h5 mb-0 font-600 italic"><?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
</h3></div><!-- /.container --></div><!-- /header/title --><div class="container"><div class="row"><div class="col-12"><div class="contact clearfix"><ul class="separator-list list-inline text-center"><li class="font-body-2"><a class="text-secondary-s2" href="tel:+1-<?php echo $_smarty_tpl->getVariable('listingPhone')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
"><i class="fad fa-phone mr-6"></i><?php echo $_smarty_tpl->getVariable('listingPhone')->value;?>
</a></li><li class="font-body-2"><a class="text-secondary-s2" href="<?php echo $_smarty_tpl->getVariable('listingWebsite')->value;?>
" target="_blank"><i class="fad fa-globe-americas mr-6"></i>Website link</a></li></ul><ul class="li-none text-center"><li class="font-body-1"><a class="text-secondary-s2" href="https://www.google.com/maps/place/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('listingStreet')->value,' ','+');?>
,<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('listingCity')->value,' ','+');?>
,<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('listingState')->value,' ','+');?>
+<?php echo $_smarty_tpl->getVariable('listingZip')->value;?>
" target="_blank"><i class="fad fa-map-marker-alt mr-6"></i><?php echo $_smarty_tpl->getVariable('listingStreet')->value;?>
, <br class="" /><?php echo $_smarty_tpl->getVariable('listingCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('listingState')->value;?>
 <?php echo $_smarty_tpl->getVariable('listingZip')->value;?>
</a></li></ul><?php if ($_smarty_tpl->getVariable('hasSocial')->value){?><!-- social icons --><div class="text-center mb-60"><div class="btn-group social" aria-label="social media icons" role="group"><?php if ($_smarty_tpl->getVariable('listingFacebook')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('listingFacebook')->value;?>
" name="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('listingTwitter')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('listingTwitter')->value;?>
" name="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('listingInstagram')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('listingInstagram')->value;?>
" name="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('listingYouTube')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('listingYouTube')->value;?>
" name="youtube link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('listingLinkedIn')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('listingLinkedIn')->value;?>
" name="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a><?php }?></div><!-- /.btn-group.social --></div><?php }?></div><!-- /.contact --></div><!-- /.col --><!-- Request info --><div class="col-12 offset-md-1 col-md-10 offset-lg-2 col-lg-8"><div class="border border-gray-t5"><div id="request_info" class="p-20 pb-30"><span class="btn btn-block bg-secondary text-white mb-20 font-body--1">Request Pricing & Info</span><!-- begin form --><form id="" class="" name="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" action="<?php echo $_smarty_tpl->getVariable('FormActionURL')->value;?>
" method="post" autocomplete><div class="d-none"><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('FormReturnURL')->value;?>
" /><input type="hidden" name="CampaignID" value="<?php echo $_smarty_tpl->getVariable('FormCampaignID')->value;?>
" /><input type="hidden" name="DoRecaptcha" value="<?php echo $_smarty_tpl->getVariable('RecaptchaSecret')->value;?>
" /><input type="hidden" name="pagetype" value="<?php echo $_smarty_tpl->getVariable('pagetype')->value;?>
" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('PageURL')->value;?>
" /></div><div class="row"><div class="col-12 col-md-6"><input class="bg-white" type="text" name="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
" placeholder="First name *" required /></div><!-- /.col --><div class="col-12  col-md-6"><input class="bg-white" type="text" name="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
" placeholder="Last name *" required /></div><!-- /.col --><div class="col-12 col-md-6"><input class="bg-white" type="email" name="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
" placeholder="Email address *" required /></div><!-- /.col --><div class="col-12 col-md-6"><input class="" type="tel" name="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
" placeholder="Phone number" /></div><!-- /.col --><div class="col-12"><input class="" type="number" name="myAge" placeholder="Your age" min="18" max="60" /></div><!-- /.col --><div class="col-12"><select class=" italic" name="myCountry"><option value="">— Choose country —</option><option value="Choice1">United States</option><option value="Choice2">Canada</option><option value="Choice3">Australia</option><option value="Choice4">Great Britain (UK)</option></select></div><!-- /.col --><div class="col-12 col-md-6"><input class="" type="text" name="Street" placeholder="Street address" /></div><!-- /.col --><div class="col-12 col-md-6"><input class="" type="text" name="City" placeholder="City" /></div><!-- /.col --><div class="col-12 col-md-6"><input class="" type="email" name="State" placeholder="State" /></div><!-- /.col --><div class="col-12 col-md-6"><input class="" type="tel" name="Zip" placeholder="Zip code" /></div><!-- /.col --><div class="col-12"><select class=" italic" name="myEducation"><option value="">— Highest level of education —</option><option value="Choice1">High School - Not finished</option><option value="Choice2">High School - Diploma/GED</option><option value="Choice3">Trade/Craft - Certificate</option><option value="Choice4">College - Some college</option><option value="Choice5">College - Associate's Degree</option><option value="Choice6">College - Less than 4 years</option><option value="Choice7">College - Bachelor's Degree</option><option value="Choice8">College - Master's Degree</option><option value="Choice9">College - Doctorate Degree</option></select></div><!-- /.col --><div class="col-12"><textarea class="" name="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
" rows="4" cols="50" placeholder="Tell us about your goals.."></textarea></div><!-- /.col --><div class="col-12"><div class="g-recaptcha" data-sitekey="<?php echo $_smarty_tpl->getVariable('RecaptchaKey')->value;?>
" data-theme="light"></div></div><!-- /.col --><div class="col-12 col-md-6"><button class="btn btn-md btn-block btn-primary mt-30" type="submit" name="Submit">Submit info</button></div><!-- /.col --></div><!-- /.form-row --></form><!-- /form --></div><!-- /#request_info --></div><!-- /.border --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></div><!-- /.col --></div><!-- /.row --></article><!-- /.container-fluid -->
<?php $_template = new Smarty_Internal_Template("custom/front/footerlisting.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>