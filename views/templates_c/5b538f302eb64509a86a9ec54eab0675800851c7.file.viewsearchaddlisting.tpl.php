<?php /* Smarty version Smarty3-RC3, created on 2019-05-03 16:21:58
         compiled from "/var/www/html/cdp/views/templates//core/back/viewsearchaddlisting.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18874591475cccbf064855d9-25459466%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5b538f302eb64509a86a9ec54eab0675800851c7' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewsearchaddlisting.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '18874591475cccbf064855d9-25459466',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Add New Listing <?php echo $_smarty_tpl->getVariable('TipAdminListingAdd')->value;?>
</h3>
	</div>
  
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<div class='pos-rel' id='ListingDetails'>
			<form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);'>
				<input form='AddForm' type='hidden' id='Action' name='Action' value='add' />
				<input form='AddForm' type='hidden' id='LandingPageID' name='LandingPageID' value='0' />
        
				<!--=====LISTING URL=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='AddForm' for="ListingURL" class="">Listing URL</label>
							<input form='AddForm' type='url' required='' class='text-input form-control' id='ListingURL' name='ListingURL' onblur='getmeta();' value='' placeholder="http://www.example.com" />
						</div>
					</div>
				</div>
        
				<!--=====LISTING TITLE=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='AddForm' for="ListingTitle" class="">Listing Title</label>
							<input form='AddForm' type='text' required='' class='text-input form-control' id='ListingTitle' name='ListingTitle' value='' />
						</div>
					</div>
				</div>
        
				<!--=====LISTING DESCRIPTION=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='AddForm' for="ListingDesc" class="">Description</label>
							<textarea form='AddForm' id='ListingDesc' name='ListingDesc' class="tinymce form-control hgt200"></textarea>
						</div>
					</div>
				</div>
        
				<!--=====LISTING KEYWORDS=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='AddForm' for="ListingKeywords" class="">Keywords (comma separated)</label>
							<input form='AddForm' type='text' class='text-input form-control' id='ListingKeywords' name='ListingKeywords' value='' />
						</div>
					</div>
				</div>
        
				<!--=====LISTING COMPANY=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='AddForm' for="CompanyID" class="">Company</label>
							<select form='AddForm' class="form-control" name='CompanyID'>
								<?php  $_smarty_tpl->tpl_vars['myCompany'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('companyList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCompany']->key => $_smarty_tpl->tpl_vars['myCompany']->value){
?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyName'];?>
</option>
								<?php }} ?>
							</select>
						</div>
					</div>
				</div>

				<div class="row mgt20">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb20">
							<button form='AddForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW LISTING</button>
						</div>
					</div>
				</div>
        
			</form>
      <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

		</div>
	</div>
</div>