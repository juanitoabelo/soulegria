<?php /* Smarty version Smarty3-RC3, created on 2017-10-09 16:23:36
         compiled from "/var/www/html/canopy/views/templates//core/back/viewimageadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:92578966459dbf6e848e1f7-50494030%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '93eb194ec60d27b4eb7133901ac44107e4498e20' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewimageadd.tpl',
      1 => 1506120372,
    ),
  ),
  'nocache_hash' => '92578966459dbf6e848e1f7-50494030',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Add New GeoCategory Image <?php echo $_smarty_tpl->getVariable('TipAdminImageAdd')->value;?>
</h3>
	</div>
  
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
    <?php echo $_smarty_tpl->getVariable('FreeStockImages')->value;?>

    <hr class='mgt15 mgb25' />
    
		<div class='pos-rel' id='CatDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","seoimage","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="CategoryID" class="">For Which GeoCategory?
                <?php echo $_smarty_tpl->getVariable('TipAdminImageAddGeoCat')->value;?>

              </label>
							<select class="form-control" name='CategoryID'>
								<option value='0'>None</option>
								<?php  $_smarty_tpl->tpl_vars['myCat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('categoryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCat']->key => $_smarty_tpl->tpl_vars['myCat']->value){
?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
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
							<label for="RegionID" class="">For Which Region Page?
                <?php echo $_smarty_tpl->getVariable('TipAdminImageAddRegion')->value;?>

              </label>
							<select class="form-control" name='RegionID'>
								<?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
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
							<label for="ImageHTML" class="mgb10 mgt10"><span class="emph vertalignm">Insert Image</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminImageAddVid')->value;?>

              </label>
							<textarea name='ImageHTML' id='ImageHTML' class='tinymce form-control hgt200' ></textarea>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<?php echo $_smarty_tpl->getVariable('ButtonSaveNewO')->value;?>
SAVE NEW IMAGE<?php echo $_smarty_tpl->getVariable('ButtonClose')->value;?>

						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>