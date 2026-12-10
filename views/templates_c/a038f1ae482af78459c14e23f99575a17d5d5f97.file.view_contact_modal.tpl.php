<?php /* Smarty version Smarty3-RC3, created on 2019-11-13 19:21:32
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_contact_modal.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5663325585dccba2c8406c2-25687937%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a038f1ae482af78459c14e23f99575a17d5d5f97' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_contact_modal.tpl',
      1 => 1573698089,
    ),
  ),
  'nocache_hash' => '5663325585dccba2c8406c2-25687937',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- Begin #contactmodal --><div id="contactModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="contact-modal" aria-hidden="true">		<div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-mw-700" role="document"><div class="modal-content"><!-- modal header --><div class="modal-header"><div class=""><h5 id="contact-modal" class="modal-title">Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</h5><p class="modal-subtitle">Get help with your questions.</p></div><button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fal fa-times" aria-hidden="true"></i></button></div><!-- /.modal-header --><!-- modal body --><div class="modal-body py-25 px-20"><form name="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" action="<?php echo $_smarty_tpl->getVariable('FormActionURL')->value;?>
" method="post" autocomplete="on"><div class="d-none"><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('FormReturnURL')->value;?>
" /><input type="hidden" name="CampaignID" value="<?php echo $_smarty_tpl->getVariable('FormCampaignID')->value;?>
" /><input type="hidden" name="DoRecaptcha" value="<?php echo $_smarty_tpl->getVariable('RecaptchaSecret')->value;?>
" /><input type="hidden" name="pagetype" value="<?php echo $_smarty_tpl->getVariable('pagetype')->value;?>
 modal" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('PageURL')->value;?>
" /></div><div class="row gutters-half"><div class="col-12 col-sm-6"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
">First name</label><input class="" type="text" name="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
" placeholder="First name" required /></div><!-- /.col --><div class="col-12 col-sm-6"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
">Last name</label><input class="" type="text" name="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
" placeholder="Last name" required /></div><!-- /.col --><div class="col-12 col-lg-6"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
">Email address</label><input class="" type="email" name="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
" placeholder="Email address" required /></div><!-- /.col --><div class="col-12 col-lg-6"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
">Phone number</label><input class="" type="tel" name="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
" placeholder="Phone number" /></div><!-- /.col --><div class="col-12"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
">Comment</label><textarea class="" name="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
" rows="4" placeholder="How can we help?"></textarea></div><!-- /.col --><div class="col-12"><div class="g-recaptcha mb-20" data-sitekey="<?php echo $_smarty_tpl->getVariable('RecaptchaKey')->value;?>
" data-theme="light"></div><button class="btn btn-primary px-20" type="submit" name="<?php echo $_smarty_tpl->getVariable('FormSubmit')->value;?>
">SUBMIT</button></div><!-- /.col --></div><!-- /.row --></form><div class="mt-50 text-center"><p class="mb-10">You may email us directly if you prefer? <a class="hover-arrow-center" href="mailto:<?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
?subject=Hello, I have a question" target="_blank"><i class="fas fa-paper-plane"></i> Email Us</a></p><p class="mb-10">Or, you may call us directly at, <a class="" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"><i class="fas fa-mobile-alt"></i> <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a>.</p><p class="italic">Thank you for your interest!</p></div></div><!-- /modal-body --></div><!-- /.modal-content --></div><!-- /.modal-dialog --></div><!-- /#contactModal -->