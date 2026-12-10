<?php /* Smarty version Smarty3-RC3, created on 2020-10-26 17:06:36
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_modal_contact.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15715993875f97567c117487-77546949%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2c78664293beab7493d19e5ed9657e1a35dd7a64' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_modal_contact.tpl',
      1 => 1603753451,
    ),
  ),
  'nocache_hash' => '15715993875f97567c117487-77546949',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- Begin #contactmodal --><div id="contactModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="contact-modal" aria-hidden="true"><div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-mw-700" role="document"><div class="modal-content"><!-- modal header --><div class="modal-header"><div class=""><h5 id="contact-modal" class="modal-title">Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</h5><p class="modal-subtitle">Get help with your questions.</p></div><button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fal fa-times" aria-hidden="true"></i></button></div><!-- /.modal-header --><!-- modal body --><div class="modal-body py-25 px-20"><!-- Begin form --><?php $_template = new Smarty_Internal_Template("custom/front/view_form_initial_all_page.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><!-- alternate contact --><div class="mt-50 border border-light-s5 py-20 px-10 text-center shadow-sm"><p class="mb-15">You may email us directly if you prefer? <a class="d-block d-lg-inline tap-target-12" href="mailto:<?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
?subject=Hello, I have a question" target="_blank"><i class="fas fa-paper-plane"></i> Email Us</a></p><p class="mb-15">Or, you may call us directly at: <a class="d-block d-lg-inline tap-target-12" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"><i class="fas fa-mobile-alt"></i> <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></p><p class="mb-0 italic">Thank you for your interest!</p></div></div><!-- /modal-body --></div><!-- /.modal-content --></div><!-- /.modal-dialog --></div><!-- /#contactModal -->