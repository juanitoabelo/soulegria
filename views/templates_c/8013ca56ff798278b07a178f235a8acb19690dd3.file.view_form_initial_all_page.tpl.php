<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:13:51
         compiled from "/var/www/html/soulegria/views/templates/custom/front/view_form_initial_all_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1249276566652c01af51c7f1-15886490%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8013ca56ff798278b07a178f235a8acb19690dd3' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/view_form_initial_all_page.tpl',
      1 => 1696912499,
    ),
  ),
  'nocache_hash' => '1249276566652c01af51c7f1-15886490',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form id="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" name="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" action="<?php echo $_smarty_tpl->getVariable('FormActionURL')->value;?>
" method="post" autocomplete="on"><!-- hidden fields --><div class="d-none"><!-- for PreApp: change 'ReturnURL' value to /preapp/ vs. /thanks/ --><input type="hidden" name="PreApp" value="1" /><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
preapp/" /><input type="hidden" name="CampaignID" value="<?php echo $_smarty_tpl->getVariable('FormCampaignID')->value;?>
" /><input type="hidden" name="DoRecaptcha" value="<?php echo $_smarty_tpl->getVariable('RecaptchaSecret')->value;?>
" /><input type="hidden" name="LeadSource" value="<?php echo $_smarty_tpl->getVariable('pagetype')->value;?>
" /><input type="hidden" name="SourceURL" value="<?php echo $_smarty_tpl->getVariable('PageURL')->value;?>
" /><!-- spam prevention --><input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off" /><input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off" /></div><div class="row gutters-half"><!-- first name --><div class="col-12 col-md-6"><label class="">First name</label><input type="text" name="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
" placeholder="First name" maxlength="15" pattern="[- A-Za-z]+" required /></div><!-- /.col --><!-- last name --><div class="col-12 col-md-6"><label class="">Last name</label><input type="text" name="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
" placeholder="Last name" maxlength="20" pattern="[- A-Za-z]+" required /></div><!-- /.col --><!-- email address --><div class="col-12 <?php if ($_smarty_tpl->getVariable('ContactPage')->value!=''){?>col-md-6 col-lg-12 col-xl-6<?php }else{ ?>col-lg-6<?php }?>"><label class="">Email address</label><input type="email" name="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
" placeholder="Email address" required /></div><!-- /.col --><!-- phone number --><div class="col-12 <?php if ($_smarty_tpl->getVariable('ContactPage')->value!=''){?>col-md-6 col-lg-12 col-xl-6<?php }else{ ?>col-lg-6<?php }?>"><label class="">Phone number</label><input type="tel" name="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
" placeholder="Phone number" pattern="[^A-Za-z]+" /></div><!-- /.col --><!-- comment --><div class="col-12"><label class="">Comment</label><textarea name="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
" rows="4" placeholder="Comment.. (please do not place links in this field, as the submission will be rejected by our server)" maxlength="750"></textarea></div><!-- /.col --><!-- recaptcha/submit --><div class="col-12 mt-20"><div class="g-recaptcha mb-20" data-sitekey="<?php echo $_smarty_tpl->getVariable('RecaptchaKey')->value;?>
" data-theme="light"></div><button class="btn btn-primary px-20" type="submit" name="<?php echo $_smarty_tpl->getVariable('FormSubmit')->value;?>
">SUBMIT</button></div><!-- /.col --></div><!-- /.row --></form><!-- /form -->