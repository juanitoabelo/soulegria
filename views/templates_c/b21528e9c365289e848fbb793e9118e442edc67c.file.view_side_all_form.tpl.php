<?php /* Smarty version Smarty3-RC3, created on 2019-12-02 18:38:57
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_all_form.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14550596805de5bcb19d1b18-62642177%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b21528e9c365289e848fbb793e9118e442edc67c' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_all_form.tpl',
      1 => 1575336370,
    ),
  ),
  'nocache_hash' => '14550596805de5bcb19d1b18-62642177',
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
<!-- Sidebar form --><div class="sidebar-content"><h5 class="title"><a href="javascript:void(0)" name="Contact us form">Contact us</a></h5><div class="sidebar-form border"><form name="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" action="<?php echo $_smarty_tpl->getVariable('FormActionURL')->value;?>
" method="post" autocomplete="on"><div class="d-none"><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('FormReturnURL')->value;?>
" /><input type="hidden" name="CampaignID" value="<?php echo $_smarty_tpl->getVariable('FormCampaignID')->value;?>
" /><input type="hidden" name="DoRecaptcha" value="<?php echo $_smarty_tpl->getVariable('RecaptchaSecret')->value;?>
" /><input type="hidden" name="pagetype" value="<?php echo $_smarty_tpl->getVariable('pagetype')->value;?>
 sidebar" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('PageURL')->value;?>
" /></div><div class="row gutters-half"><div class="col-12 col-sm-6 col-lg-12"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
">First name</label><input class="" type="text" name="<?php echo $_smarty_tpl->getVariable('FormFirstName')->value;?>
" placeholder="First name" required /></div><!-- /.col --><div class="col-12 col-sm-6 col-lg-12"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
">Last name</label><input class="" type="text" name="<?php echo $_smarty_tpl->getVariable('FormLastName')->value;?>
" placeholder="Last name" required /></div><!-- /.col --><div class="col-12 col-lg-6 col-lg-12"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
">Email address</label><input class="" type="email" name="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
" placeholder="Email address" required /></div><!-- /.col --><div class="col-12 col-lg-6 col-lg-12"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
">Phone number</label><input class="" type="tel" name="<?php echo $_smarty_tpl->getVariable('FormPhone')->value;?>
" placeholder="Phone number" /></div><!-- /.col --><div class="col-12"><label class="" for="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
">Comment</label><textarea class="" name="<?php echo $_smarty_tpl->getVariable('FormComment')->value;?>
" rows="4" placeholder="How can we help?"></textarea></div><!-- /.col --><div class="col-12"><div class="g-recaptcha mb-20" data-sitekey="<?php echo $_smarty_tpl->getVariable('RecaptchaKey')->value;?>
" data-theme="light"></div><button class="btn btn-primary px-20" type="submit" name="<?php echo $_smarty_tpl->getVariable('FormSubmit')->value;?>
">SUBMIT</button></div><!-- /.col --></div><!-- /.row --></form></div><!-- /.sidebar-form --></div><!-- /.sidebar-content -->