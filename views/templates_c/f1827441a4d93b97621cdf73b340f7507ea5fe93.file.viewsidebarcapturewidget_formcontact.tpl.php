<?php /* Smarty version Smarty3-RC3, created on 2019-10-09 04:23:50
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebarcapturewidget_formcontact.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4555673345d9db53640e722-90446416%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f1827441a4d93b97621cdf73b340f7507ea5fe93' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebarcapturewidget_formcontact.tpl',
      1 => 1570562429,
    ),
  ),
  'nocache_hash' => '4555673345d9db53640e722-90446416',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!--== Sidebar Form Widget ==--><div class="widget widget-form posts animated fadeInUp delay_5ms"><h6 itemprop="name" class="widget-title"><?php echo $_smarty_tpl->getVariable('WidgFormTitle')->value;?>
</h6><div class="row"><div class="col-12"><form class="" action="/api/newleadform/" method="post" role="form" autocomplete="on" novalidate><div class="disp-n"><input name="CampaignID" type="hidden" value="1" /><input name="PublisherID" type="hidden" value="0" /><input name="SubID" type="hidden" value="formpage" /><input name="LandingPageID" type="hidden" value="0" /><input name="ReturnURL" type="hidden" value="<?php echo $_smarty_tpl->getVariable('WidgFormThanksURL')->value;?>
" /><input name="DoRecaptcha" type="hidden" value="<?php echo $_smarty_tpl->getVariable('WidgFormRecaptchaSecKey')->value;?>
" /></div><div class="form_wrapper"><!-- First Name --><label class="full" for="FirstName">First Name<input type="text" name="FirstName" value="" placeholder="" required /></label><!-- Last Name --><label class="full" for="LastName">Last Name<input type="text" name="LastName" value="" placeholder="" required /></label><!-- Email Address --><label class="full" for="inputName">Email Address<input type="email" name="EmailAddress" value="" placeholder="" required /></label><!-- Phone --><label class="full" for="HomePhone">Phone Number<input type="tel" name="HomePhone" value="" placeholder="" required /></label><!-- Message --><label class="full" for="comment">Message<textarea name="comment" rows="4" placeholder="Message..."></textarea></label><!-- Recaptcha --><div class="g-recaptcha" data-sitekey="<?php echo $_smarty_tpl->getVariable('WidgFormRecaptchaKey')->value;?>
" data-size="normal" data-theme="light"></div><!-- inputName --><button class="btn btn-primary" type="submit" name="Submit" value="Submit" title="Submit">Send Message</button></div><!-- /.form_wrapper --></form><!-- /form --></div><!-- /.col --></div><!-- /.row --><script type="text/javascript" src="https://www.google.com/recaptcha/api.js" async="" defer=""></script></div><!-- /.widget-form -->