<?php /* Smarty version Smarty3-RC3, created on 2025-05-16 16:54:42
         compiled from "/var/www/html/soulegria/views/templates//custom/front/view_modal_contact.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14780366296827c232753a47-68215517%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6bc3dec8f1d7fa940bf4cf158b128310aea944e7' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//custom/front/view_modal_contact.tpl',
      1 => 1747436078,
    ),
  ),
  'nocache_hash' => '14780366296827c232753a47-68215517',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- Begin #contactmodal --><div id="contactModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="contact-modal" aria-hidden="true"><div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-mw-700" role="document"><div class="modal-content"><!-- modal header --><div class="modal-header"><div class=""><h5 id="contact-modal" class="modal-title">Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</h5><p class="modal-subtitle">Get help with your questions.</p></div><button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fal fa-times" aria-hidden="true"></i></button></div><!-- /.modal-header --><!-- modal body --><div class="modal-body py-25 px-20"><!-- Page content column --><section class="col"><div class="page-content mb-0"><div class="border shadow-sm py-30 px-20"><iframe src="https://link.godappr.io/widget/form/Wsy59kt7q4ZGIIMKrNng" style="width:100%;height:100%;border:none;border-radius:4px" id="inline-Wsy59kt7q4ZGIIMKrNng" data-trigger-type="alwaysShow" data-trigger-value="" data-activation-type="alwaysActivated" data-activation-value="" data-deactivation-type="neverDeactivate" data-deactivation-value="" data-form-name="Contact Us Form - Soulegria" data-height="692" data-layout-iframe-id="inline-Wsy59kt7q4ZGIIMKrNng" data-form-id="Wsy59kt7q4ZGIIMKrNng" title="Contact Us Form - Soulegria"> </iframe><!-- Begin form --></div><!-- /.border --></div><!-- /.page-content --></section><!-- /.col --><!-- alternate contact --><div class="mt-50 border border-light-s5 py-20 px-10 text-center shadow-sm">						<p class="mb-15">Or, you may call us directly at: <a class="d-block d-lg-inline tap-target-12" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"><i class="fas fa-mobile-alt"></i> <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></p><p class="mb-0 italic">Thank you for your interest!</p></div></div><!-- /modal-body --></div><!-- /.modal-content --></div><!-- /.modal-dialog --></div><!-- /#contactModal -->