<?php /* Smarty version Smarty3-RC3, created on 2023-11-06 16:13:59
         compiled from "/var/www/html/soulegria/views/templates/custom/front/aside/view_side_all_form.tpl" */ ?>
<?php /*%%SmartyHeaderCode:673804116654973377da2d7-96080067%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7ae8fcfae39dfdfb763c26fb293f91c660fee3b8' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/aside/view_side_all_form.tpl',
      1 => 1699312437,
    ),
  ),
  'nocache_hash' => '673804116654973377da2d7-96080067',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<style type="text/css">
	.sidebar-content .sidebar-form{padding:2.5rem 2rem}
	@media (min-width:768px) and (max-width:991.98px) {
		.sidebar-content .sidebar-form{padding:3rem 4rem}
	}
	@media (min-width:992px) {
		.sidebar-content .sidebar-form{padding:2.5rem 1.5rem}
		.sidebar-content .sidebar-form .g-recaptcha{transform:scale(.84,.90);margin-left:-2.2rem}
		.sidebar-content .sidebar-form .g-recaptcha>div{width:300px!important}
	}
	@media (min-width:1200px) {
		.sidebar-content .sidebar-form .g-recaptcha{transform:scale(.785,.90);margin-left:-2.9rem}
	}
</style>
<!-- Sidebar form --><div class="sidebar-content"><h5 class="title"><a href="javascript:void(0)" name="Contact us form">Contact us</a></h5><div class="sidebar-form border"><iframe src="https://link.godappr.io/widget/form/Wsy59kt7q4ZGIIMKrNng" style="width:100%;height:100%;border:none;border-radius:4px" id="inline-Wsy59kt7q4ZGIIMKrNng" data-trigger-type="alwaysShow" data-trigger-value="" data-activation-type="alwaysActivated" data-activation-value="" data-deactivation-type="neverDeactivate" data-deactivation-value="" data-form-name="Contact Us Form - Soulegria" data-height="692" data-layout-iframe-id="inline-Wsy59kt7q4ZGIIMKrNng" data-form-id="Wsy59kt7q4ZGIIMKrNng" title="Contact Us Form - Soulegria"> </iframe><!-- Begin form --><form name="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" action="<?php echo $_smarty_tpl->getVariable('FormActionURL')->value;?>
" method="post" autocomplete="on" class="d-none"><!-- hidden fields --><div class="d-none"><!-- for PreApp: change 'ReturnURL' value to /preapp/ vs. /thanks/ --><input type="hidden" name="PreApp" value="1" /><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
thanks/" /><input type="hidden" name="CampaignID" value="<?php echo $_smarty_tpl->getVariable('FormCampaignID')->value;?>
" /><input type="hidden" name="DoRecaptcha" value="<?php echo $_smarty_tpl->getVariable('RecaptchaSecret')->value;?>
" /><input type="hidden" name="LeadSource" value="<?php echo $_smarty_tpl->getVariable('pagetype')->value;?>
 sidebar" /><input type="hidden" name="SourceURL" value="<?php echo $_smarty_tpl->getVariable('PageURL')->value;?>
" /><!-- spam prevention --><input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off" /><input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off" /></div><div class="row gutters-half"><!-- first name --><div class="col-12 col-sm-6 col-lg-12"><label for="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
">First name</label><input type="text" name="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
" placeholder="First name" maxlength="15" pattern="[- A-Za-z]+" required /></div><!-- /.col --><!-- last name --><div class="col-12 col-sm-6 col-lg-12"><label for="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
">Last name</label><input type="text" name="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
" placeholder="Last name" maxlength="20" pattern="[- A-Za-z]+" required /></div><!-- /.col --><!-- email address --><div class="col-12"><label for="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
">Email address</label><input class="font-lg-14" type="email" name="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
" placeholder="Email address" required /></div><!-- /.col --><!-- phone number --><div class="col-12"><label for="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
">Phone number</label><input type="tel" name="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
" placeholder="Phone number" pattern="[^A-Za-z]+" /></div><!-- /.col --><!-- comment --><div class="col-12"><label for="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
">Comment</label><textarea class="d-lg-none" name="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
" rows="4" placeholder="Comment.. (please do not place links in this field, as the submission will be rejected by our server)" maxlength="750"></textarea><textarea class="d-none d-lg-block font-lg-14" name="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
" rows="6" placeholder="Comment.." maxlength="750"></textarea></div><!-- /.col --><!-- recaptcha/submit --><div class="col-12"><div class="g-recaptcha mb-20" data-sitekey="<?php echo $_smarty_tpl->getVariable('RecaptchaKey')->value;?>
" data-theme="light"></div><button class="btn btn-primary px-20" type="submit" name="<?php echo $_smarty_tpl->getVariable('FormSubmit')->value;?>
">SUBMIT</button></div><!-- /.col --></div><!-- /.row --></form><!-- /form --></div><!-- /.sidebar-form --></div><!-- /.sidebar-content -->