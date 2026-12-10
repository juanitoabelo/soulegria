<?php /* Smarty version Smarty3-RC3, created on 2026-10-13 07:51:11
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchaddlandinglisting.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9227979326ace374fc161d9-07029827%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a3c04a72f69b1dae2ba4eed08832cd415e23adcf' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchaddlandinglisting.tpl',
      1 => 1696912458,
    ),
  ),
  'nocache_hash' => '9227979326ace374fc161d9-07029827',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>Add New Company Listing <?php echo $_smarty_tpl->getVariable('TipAdminListingAdd')->value;?>
</h3></div><div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div style='position:relative;' id='ListingDetails'><form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);' autocomplete='on'><input form='AddForm' type='hidden' id='Action' name='Action' value='add' /><input form='AddForm' type='hidden' id='LandingPageID' name='LandingPageID' value='0' /><input form='AddForm' type='hidden' id='IsLandingPage' name='IsLandingPage' value='1' /><input form='AddForm' type='hidden' id='ListingURL' name='ListingURL' value='' /><!--=== COMPANY URL ===--><div class="row"><div class="col-xs-12 col-sm-10 col-md-8 col-lg-6"><div class="form-group"><label form='AddForm' for="CompanyURL" class="">Company Website URL</label><input form='AddForm' type='url' class='textbox form-control' id='CompanyURL' name='CompanyURL' value='' placeholder="http://www.example.com" required='' /></div></div></div><!--=== COMPANY NAME ===--><div class="row"><div class="col-xs-12 col-sm-10 col-md-8 col-lg-6"><div class="form-group"><label form='AddForm' for="ListingTitle" class="">Company Name</label><input form='AddForm' type='text' class='textbox form-control' id='ListingTitle' name='ListingTitle' value='' required='' pattern="[A-Za-z0-9-\s]{4,60}" title="This field can only contain letters, numbers, hyphens, & spaces (min 4 - max 60 characters)." /></div></div></div><!--=== COMPANY SUB TITLE ===--><div class="row"><div class="col-xs-12 col-sm-10 col-md-8 col-lg-6"><div class="form-group"><label form='AddForm' for="SubTitle" class="">Subtitle (use industry-type or slogan)</label><input form='AddForm' type='text' class='textbox form-control' id='SubTitle' name='SubTitle' value='' pattern="[^'\x22]+" title="This field must not contain apostrophies or quotes (50 characters or less)." maxlength="50" /></div></div></div><!--=== COMPANY PHONE ===--><div class="row"><div class="col-xs-12 col-sm-10 col-md-8 col-lg-6"><div class="form-group"><label form='AddForm' for="ContactPhone" class="">Company Phone</label><input form='AddForm' type='tel' class='textbox form-control' id='ContactPhone' name='ContactPhone' value='' placeholder='435-234-5678' required='' /></div></div></div>
					<script type="text/javascript">
						$('input[type="tel"]').keyup(function() {
							$(this).val(function(i, val) {
								return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
							});
						});
					</script>
					<!--=== COMPANY LOCATION ===--><div class="row"><div class="col-xs-12 col-sm-10 col-md-8 col-lg-6"><div class="form-group"><label form='AddForm' for="CompanyAddress" class="">Street</label><input form='AddForm' type='text' class='textbox form-control' id='CompanyAddress' name='CompanyAddress' value='' /></div></div></div><div class="row"><div class="col-xs-12 col-sm-10 col-md-8 col-lg-6"><div class="form-group"><label form='AddForm' for="CompanyCity" class="">City</label><input form='AddForm' type='text' class='textbox form-control' id='CompanyCity' name='CompanyCity' value='' /></div></div></div><div class="row"><div class="col-xs-6 col-sm-5 col-md-4 col-lg-3"><div class="form-group"><label form='AddForm' for="CompanyState" class="">State</label><input form='AddForm' type='text' class='textbox form-control' id='CompanyState' name='CompanyState' value='' pattern="[A-Z]{2}" title="This field can only contain 2 uppercase letters (use state abbreviation please)." />							</div></div><div class="col-xs-6 col-sm-5 col-md-4 col-lg-3"><div class="form-group"><label form='AddForm' for="CompanyZip" class="">Zip</label><input form='AddForm' type='text' class='textbox form-control' id='CompanyZip' name='CompanyZip' value='' pattern="[0-9-]{5,}" title="This field can only contain numbers & hyphens (min 5 characters)." /></div></div></div><!--=====COMPANY DESCRIPTION=====--><div class="row"><div class="col-xs-12 col-sm-10"><div class="form-group mgb20"><label form='AddForm' for="ListingDesc" class="">Description</label><textarea form='AddForm' name='ListingDesc' id='ListingDesc' class='tinymce form-control hgt200'></textarea></div></div></div><!--=== COMPANY STAFF ===--><div class="row"><div class="col-xs-12 col-sm-10"><div class="form-group mgb20"><label form='AddForm' for="Staff" class="">Staff</label><textarea form='AddForm' name='Staff' id='Staff' class='tinymce form-control'></textarea></div></div></div><!--=== COMPANY FOCUS ===--><div class="row"><div class="col-xs-12 col-sm-10"><div class="form-group mgb40"><label form='AddForm' for="ClientFocus" class="">Specialty(ies)</label><textarea form='AddForm' name='ClientFocus' id='ClientFocus' class='tinymce form-control'></textarea></div></div></div><!--=== COMPANY KEYWORDS ===--><div class="row"><div class="col-xs-12 col-sm-12 col-md-10"><div class="form-group"><label form='AddForm' for="ListingKeywords" class="">Keywords (comma separated)</label><input form='AddForm' type='text' class='textbox form-control' id='ListingKeywords' name='ListingKeywords' value='' placeholder='flugelbinders,widgets,red whatchamacallits' /></div></div></div><!--=== COMPANY ===--><div class="row"><div class="col-xs-12 col-sm-10 col-md-8 col-lg-6"><div class="form-group"><label form='AddForm' for="CompanyID" class="">Company</label><select form='AddForm' name='CompanyID' class="form-control"><option value='0'>--Select Company--</option><?php  $_smarty_tpl->tpl_vars['myCompany'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('companyList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCompany']->key => $_smarty_tpl->tpl_vars['myCompany']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyID'];?>
' <?php if ($_smarty_tpl->tpl_vars['myCompany']->value['CompanyID']==$_smarty_tpl->getVariable('listingDetails')->value['CompanyID']){?>SELECTED<?php }?>><?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyName'];?>
</option><?php }} ?></select></div></div></div><!--=== COMPANY USER/ADMIN ===--><div class="row"><div class="col-xs-12 col-sm-10 col-md-8 col-lg-6"><div class="form-group"><label form='AddForm' for="UserID" class="">User</label><select form='AddForm' name='UserID' class="form-control"><option value='0'>--Select User--</option><?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
' <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('listingDetails')->value['UserID']){?>SELECTED<?php }?>><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</option><?php }} ?></select></div></div></div><div class="row mgt30"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><button form='AddForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW COMPANY LISTING</button></div></div></div></form><?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>
</div></div></div>