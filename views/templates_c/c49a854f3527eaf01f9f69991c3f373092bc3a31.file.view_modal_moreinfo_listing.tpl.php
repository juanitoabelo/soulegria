<?php /* Smarty version Smarty3-RC3, created on 2026-02-17 11:54:34
         compiled from "/var/www/html/soulegria/views/templates//custom/front/view_modal_moreinfo_listing.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10488456506994b96a0def18-82811221%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c49a854f3527eaf01f9f69991c3f373092bc3a31' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//custom/front/view_modal_moreinfo_listing.tpl',
      1 => 1696912509,
    ),
  ),
  'nocache_hash' => '10488456506994b96a0def18-82811221',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- Begin #moreInfoModal --><div id="moreInfoModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="moreinfo-modal" aria-hidden="true"><div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-mw-700" role="document"><div class="modal-content"><!-- modal header --><div class="modal-header"><div class=""><h5 id="moreinfo-modal" class="modal-title">Request more info about</h5><p class="modal-subtitle"><?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
</p></div><button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fal fa-times" aria-hidden="true"></i></button></div><!-- /.modal-header --><!-- modal body --><div class="modal-body py-25 px-20"><form name="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" action="<?php echo $_smarty_tpl->getVariable('FormActionURL')->value;?>
" method="post" autocomplete="on"><div class="d-none"><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('FormReturnURL')->value;?>
" /><input type="hidden" name="CampaignID" value="<?php echo $_smarty_tpl->getVariable('FormCampaignID')->value;?>
" /><input type="hidden" name="DoRecaptcha" value="<?php echo $_smarty_tpl->getVariable('RecaptchaSecret')->value;?>
" /><input type="hidden" name="pagetype" value="<?php echo $_smarty_tpl->getVariable('pagetype')->value;?>
 modal" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('PageURL')->value;?>
" /></div><div class="row gutters-half"><div class="col-12 col-sm-6"><label for="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
-3">First name</label><input type="text" id="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
-3" name="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
" placeholder="First name" required /></div><!-- /.col --><div class="col-12 col-sm-6"><label for="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
-3">Last name</label><input type="text" id="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
-3" name="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
" placeholder="Last name" required /></div><!-- /.col --><div class="col-12 col-lg-6"><label for="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
-3">Email address</label><input type="email" id="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
-3" name="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
" placeholder="Email address" required /></div><!-- /.col --><div class="col-12 col-lg-6"><label for="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
-3">Phone number</label><input type="tel" id="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
-3" name="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
" placeholder="Phone number" /></div><!-- /.col --><div class="col-12"><label for="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
-3">Comment</label><textarea id="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
-3" name="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
" rows="4" placeholder="Requesting info about <?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
.."></textarea></div><!-- /.col --><div class="col-12"><div class="g-recaptcha mb-20" data-sitekey="<?php echo $_smarty_tpl->getVariable('RecaptchaKey')->value;?>
" data-theme="light"></div><button class="btn btn-primary px-20" type="submit" name="<?php echo $_smarty_tpl->getVariable('FormSubmit')->value;?>
">SUBMIT</button></div><!-- /.col --></div><!-- /.row --></form></div><!-- /modal-body --></div><!-- /.modal-content --></div><!-- /.modal-dialog --></div><!-- /#moreInfoModal -->