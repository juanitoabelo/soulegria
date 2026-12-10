<?php /* Smarty version Smarty3-RC3, created on 2019-12-23 16:11:08
         compiled from "/var/www/html/canopy/views/templates//core/back/viewimagedetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:159431360659ddaf92148f66-13392225%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c2b4bcf711035d780c3a68cf052b193ae2b768c7' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewimagedetails.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '159431360659ddaf92148f66-13392225',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Edit GeoCategory Image</h3>
	</div>
  
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
    <?php echo $_smarty_tpl->getVariable('FreeStockImages')->value;?>

    <hr class='mgt15 mgb20' />
    
		<div style='position:relative;' id='ImageDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","seoimage","outer_content",1,"",0);'>
				<input type='hidden' id='SEOImageID' name='SEOImageID' value='<?php echo $_smarty_tpl->getVariable('imageDetails')->value['SEOImageID'];?>
' />
				<input type='hidden' id='Action' name='Action' value='edit' />
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="EditCategoryID" class="">GeoCategory</label>
							<select class="form-control" name='EditCategoryID'>
								<option value='0'>None</option>
								<?php  $_smarty_tpl->tpl_vars['myCat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('categoryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCat']->key => $_smarty_tpl->tpl_vars['myCat']->value){
?>
								<option <?php if ($_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID']==$_smarty_tpl->getVariable('imageDetails')->value['CategoryID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCat']->value['CategoryName'];?>
</option>
								<?php }} ?>
							</select>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="EditRegionID" class="">Region Page</label>
							<select class="form-control" name='EditRegionID'>
								<option value='0'>None</option>
								<?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?>
								<option <?php if ($_smarty_tpl->tpl_vars['myRegion']->value['RegionID']==$_smarty_tpl->getVariable('imageDetails')->value['RegionID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCode'];?>
</option>
								<?php }} ?>
							</select>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="EditImageHTML" class="mgb10 mgt10"><span class="emph vertalignm">Edit Image</span></label>
							<textarea name='EditImageHTML' id='EditImageHTML' class='tinymce form-control hgt200' ><?php echo $_smarty_tpl->getVariable('imageDetails')->value['ImageHTML'];?>
</textarea>
						</div>
					</div>
				</div>
      
				<div class="row mgt20 mgb30">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<?php echo $_smarty_tpl->getVariable('ButtonSaveUpdateO')->value;?>
UPDATE/SAVE IMAGE<?php echo $_smarty_tpl->getVariable('ButtonClose')->value;?>

						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>