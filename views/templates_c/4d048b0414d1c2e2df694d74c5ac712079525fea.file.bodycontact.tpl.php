<?php /* Smarty version Smarty3-RC3, created on 2019-04-15 14:53:52
         compiled from "/var/www/html/cdp/views/templates/custom/front/bodycontact.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20587716725cb4ef60abd891-45334411%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4d048b0414d1c2e2df694d74c5ac712079525fea' => 
    array (
      0 => '/var/www/html/cdp/views/templates/custom/front/bodycontact.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '20587716725cb4ef60abd891-45334411',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/custom/front/headercontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<main id="page-content" class="pages contact"><!-- Page Header --><div id="page-header" class="pages contact parallax lazyBack" style="background-image:url(<?php if ($_smarty_tpl->getVariable('HeaderImgPages')->value!=''){?><?php echo $_smarty_tpl->getVariable('HeaderImgPages')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('HeaderImgAll')->value;?>
<?php }?>)"><div class="full-section-overlay-color animated fadeInOpaque5 duration_1_5"></div><div class="container"><div class="row"><div class="col-12 animated fadeInUp delay_5ms duration_1_5"><h1><a href="/Contact/" title="Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
">Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</a></h1></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><a class="go-to-section" href="javascript:void(0)"><i class="fal fa-angle-down"></i></a></div><!-- /#page-header --><!--== Contact Us ==--><section class="container"><div class="row"><div class="col-12 col-md-7 col-lg-8 left"><!-- title --><div class="title"><h4>Contact Form</h4></div><form id="contact-us" name="contact-us" action="/api/newleadform/" method="post"><div class="disp-n"><input type="hidden" name="CampaignID" value="1" /><input type="hidden" name="pagetype" value="contact" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Contact/" /><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
" /></div><div class="form_wrapper"><!-- first name --><label class="one_half" for="first-name"><input type="text" id="first-name" name="FirstName" value="" placeholder="First Name" required /></label><!-- last name --><label class="one_half last" for="last-name"><input type="text" id="last-name" name="LastName" value="" placeholder="Last Name" required /></label><!-- email --><label class="one_half" for="email"><input type="email" id="email" name="EmailAddress" value="" placeholder="Email Address" required /></label><!-- telephone --><label class="one_half last" for="HomePhone"><input type="tel" id="HomePhone" name="HomePhone" value="" placeholder="Telephone" required /></label><!-- comment --><label class="full" for="comment"><textarea id="comment" name="comment" rows="3" cols="" placeholder="How can we help?"></textarea></label><!-- google recaptcha --><div class="g-recaptcha" data-sitekey="<?php echo $_smarty_tpl->getVariable('WidgFormRecaptchaKey')->value;?>
" data-size="normal" data-theme="light"></div><!-- submit --><button class="btn btn-primary" type="submit" name="Submit" value="Submit">Submit</button></div><!-- /.form_wrapper --></form><!-- /form --></div><!-- /.col --><!--== Sidebar ==--><aside class="col-12 col-md-5 col-lg-4 right" itemscope="" itemtype="https://schema.org/WPSideBar"><!-- title --><div class="title"><h4>Contact Information</h4></div><div class="widget widget-contact"><ul><li class="phone"><span><i class="fas fa-mobile-alt hides_992"></i><i class="fal fa-phone shows_992_inlineblock"></i> Phone</span><a href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="email"><span><i class="fal fa-paper-plane"></i> Email</span><a href="mailto:<?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
"><?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
</a></li><li class="address"><span><i class="fal fa-map-marker-alt"></i> Address</span><a href="javascript:void(0)"><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
<br /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</a></li></ul></div><!-- /.widget-contact --><!-- social media icons --><div class="widget widget-social"><div class="social-media"><!-- facebook --><?php if ($_smarty_tpl->getVariable('SocMedFacebookFull')->value!=''){?><a class="facebook" href="<?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-facebook-f"></i></a><?php }?><!-- twitter --><?php if ($_smarty_tpl->getVariable('SocMedTwitterFull')->value!=''){?><a class="twitter" href="<?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-twitter"></i></a><?php }?><!-- instagram --><?php if ($_smarty_tpl->getVariable('SocMedInstagram')->value!=''){?><a class="instagram" href="<?php echo $_smarty_tpl->getVariable('SocMedInstagram')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-instagram"></i></a><?php }?><!-- pinterest --><?php if ($_smarty_tpl->getVariable('SocMedPinterest')->value!=''){?><a class="pinterest" href="<?php echo $_smarty_tpl->getVariable('SocMedPinterest')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-pinterest-p"></i></a><?php }?><!-- youtube --><?php if ($_smarty_tpl->getVariable('SocMedYouTube')->value!=''){?><a class="youtube" href="<?php echo $_smarty_tpl->getVariable('SocMedYouTube')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-youtube"></i></a><?php }?><!-- linkedin --><?php if ($_smarty_tpl->getVariable('SocMedLinkedin')->value!=''){?><a class="linkedin" href="<?php echo $_smarty_tpl->getVariable('SocMedLinkedin')->value;?>
" rel="nofollow" target="_blank"><i class="fab fa-linkedin-in"></i></a><?php }?></div><!-- /.social-media --></div><!-- /.widget-social --></aside></div><!-- /.row --></section><!-- /.container --><!-- full-width map --><section id="map" class="container-fluid px-0"><div class="row no-gutters"><div class="col-12"><!-- map widget --><div class="google_map"><iframe class="lazy" data-src="<?php echo $_smarty_tpl->getVariable('CompanyMap')->value;?>
" name="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Google Map" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe></div></div><!-- /col --></div><!-- /row --></section><!-- /container-fluid --></main><!-- /#page-content --><script type="text/javascript" src="https://www.google.com/recaptcha/api.js" async="" defer=""></script>
<?php $_template = new Smarty_Internal_Template("/custom/front/footercontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>