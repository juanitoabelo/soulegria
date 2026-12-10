<?php /* Smarty version Smarty3-RC3, created on 2026-02-17 11:54:34
         compiled from "/var/www/html/soulegria/views/templates//custom/front/view_modal_upgrade_listing.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10867667256994b96a0f2155-63147913%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b0e3d95f14a6043c58135eea737939be9b5fe6bf' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//custom/front/view_modal_upgrade_listing.tpl',
      1 => 1696912512,
    ),
  ),
  'nocache_hash' => '10867667256994b96a0f2155-63147913',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- Begin #upgradeModal --><div id="upgradeModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="upgrade-modal" aria-hidden="true"><div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-mw-700" role="document"><div class="modal-content"><!-- modal header --><div class="modal-header"><div class=""><h5 id="upgrade-modal" class="modal-title"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</h5><p class="modal-subtitle">Upgrade my free listing!</p></div><button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fal fa-times" aria-hidden="true"></i></button></div><!-- /.modal-header --><!-- modal body --><div class="modal-body py-25 px-20"><form name="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" action="<?php echo $_smarty_tpl->getVariable('FormActionURL')->value;?>
" method="post" autocomplete="on"><div class="d-none"><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('FormReturnURL')->value;?>
" /><input type="hidden" name="CampaignID" value="<?php echo $_smarty_tpl->getVariable('FormCampaignID')->value;?>
" /><input type="hidden" name="DoRecaptcha" value="<?php echo $_smarty_tpl->getVariable('RecaptchaSecret')->value;?>
" /><input type="hidden" name="pagetype" value="<?php echo $_smarty_tpl->getVariable('pagetype')->value;?>
 modal" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('PageURL')->value;?>
" /></div><div class="row gutters-half"><div class="col-12 col-sm-6"><label for="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
-2">First name</label><input type="text" id="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
-2" name="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
" placeholder="First name" required /></div><!-- /.col --><div class="col-12 col-sm-6"><label for="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
-2">Last name</label><input type="text" id="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
-2" name="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
" placeholder="Last name" required /></div><!-- /.col --><div class="col-12 col-lg-6"><label for="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
-2">Email address</label><input type="email" id="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
-2" name="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
" placeholder="Email address" required /></div><!-- /.col --><div class="col-12 col-lg-6"><label for="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
-2">Phone number</label><input type="tel" id="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
-2" name="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
" placeholder="Phone number" /></div><!-- /.col --><div class="col-12"><label for="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
-2">Comment</label><textarea id="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
-2" name="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
" rows="4" placeholder="More about upgrading my free listing.."></textarea></div><!-- /.col --><div class="col-12"><div class="g-recaptcha mb-20" data-sitekey="<?php echo $_smarty_tpl->getVariable('RecaptchaKey')->value;?>
" data-theme="light"></div><button class="btn btn-primary px-20" type="submit" name="<?php echo $_smarty_tpl->getVariable('FormSubmit')->value;?>
">SUBMIT</button></div><!-- /.col --></div><!-- /.row --></form><div class="mt-50 text-center"><p class="mb-10">You may email us directly if you prefer?<a class="d-block" href="mailto:<?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
?subject=Hello, I would like to upgrade my free listing" target="_blank"><i class="fas fa-paper-plane"></i> Email Us</a></p><p class="mb-10">Or, you may call us directly at,<a class="d-block" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"><i class="fas fa-mobile-alt"></i> <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></p><p class="italic">Thank you for your interest!</p></div></div><!-- /modal-body --></div><!-- /.modal-content --></div><!-- /.modal-dialog --></div><!-- /#upgradeModal -->