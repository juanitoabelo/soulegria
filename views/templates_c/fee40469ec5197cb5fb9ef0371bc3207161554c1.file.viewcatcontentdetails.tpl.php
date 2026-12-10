<?php /* Smarty version Smarty3-RC3, created on 2017-10-09 09:42:39
         compiled from "/var/www/html/canopy/views/templates//core/back/viewcatcontentdetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:134130101059db98ef0bb331-29234709%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'fee40469ec5197cb5fb9ef0371bc3207161554c1' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewcatcontentdetails.tpl',
      1 => 1506120370,
    ),
  ),
  'nocache_hash' => '134130101059db98ef0bb331-29234709',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<form id='CatBackForm' name='CatBackForm' onsubmit='return doHelper("CatBackForm","searchcategory","outer_content",1,"",0);'>
		<input type='hidden' id='CatID' name='CatID' value='<?php echo $_smarty_tpl->getVariable('catDetails')->value['SearchCategoryID'];?>
' />
		<input type='hidden' id='Action' name='Action' value='view' />
	</form>
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
    <span class='fntsz16 mgt20 mgb10'><a onclick="$('#CatBackForm').submit();return false;" href='#' class='btn btn-danger'>
    <i class="fa fa-caret-left" aria-hidden="true"></i>&nbsp; Back to <?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryName'];?>
 GeoCategory</a></span>
		<h3 id='mn-subhd-h3' class=''>Edit Alternate Intro</h3>
	</div>
  
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
" >
		<div class='pos-rel' id='CatDetails'>
			<form id='EditContentForm<?php echo $_smarty_tpl->getVariable('contentDetails')->value['ContentID'];?>
' name='EditContentForm<?php echo $_smarty_tpl->getVariable('contentDetails')->value['ContentID'];?>
' onsubmit='return doHelper("EditContentForm<?php echo $_smarty_tpl->getVariable('contentDetails')->value['ContentID'];?>
","searchcategory","outer_content",1,"",0);'>
				<input type='hidden' name='Action' value='editContent' />
				<input type='hidden' name='ContentID' value='<?php echo $_smarty_tpl->getVariable('contentDetails')->value['ContentID'];?>
' />
				<input type='hidden' name='EditSearchCategoryID' value='<?php echo $_smarty_tpl->getVariable('contentDetails')->value['SearchCategoryID'];?>
' />
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="EditRegionState" class="">State</label>
							<select name='EditRegionState' class="form-control">
							<?php  $_smarty_tpl->tpl_vars['myState'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('stateList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myState']->key => $_smarty_tpl->tpl_vars['myState']->value){
?>
							<option <?php if ($_smarty_tpl->tpl_vars['myState']->value==$_smarty_tpl->getVariable('contentDetails')->value['RegionState']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
'><?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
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
							<label for="EditRegionStatePart" class="">Geographical Area</label>
							<select class="form-control" name='EditRegionStatePart'>
							<option <?php if ($_smarty_tpl->getVariable('contentDetails')->value['RegionStatePart']==''){?>SELECTED<?php }?> value=''>--None--</option>
							<option <?php if ($_smarty_tpl->getVariable('contentDetails')->value['RegionStatePart']=='Northern'){?>SELECTED<?php }?> value='Northern'>Northern</option>
							<option <?php if ($_smarty_tpl->getVariable('contentDetails')->value['RegionStatePart']=='Southern'){?>SELECTED<?php }?> value='Southern'>Southern</option>
							<option <?php if ($_smarty_tpl->getVariable('contentDetails')->value['RegionStatePart']=='Eastern'){?>SELECTED<?php }?> value='Eastern'>Eastern</option>
							<option <?php if ($_smarty_tpl->getVariable('contentDetails')->value['RegionStatePart']=='Western'){?>SELECTED<?php }?> value='Western'>Western</option>
							<option <?php if ($_smarty_tpl->getVariable('contentDetails')->value['RegionStatePart']=='Central'){?>SELECTED<?php }?> value='Central'>Central</option>
							</select>
						</div>
					</div>
				</div>
        <hr class="mgt20 mgb20" />
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="EditCustomText" class="mgb10"><span class="emph vertalignm">Alt Intro Content</span></label>
							<textarea name='EditCustomText' class='tinymce form-control hgt200' ><?php echo $_smarty_tpl->getVariable('contentDetails')->value['CustomText'];?>
</textarea>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<?php echo $_smarty_tpl->getVariable('ButtonSaveUpdateO')->value;?>
UPDATE/SAVE ALT INTRO<?php echo $_smarty_tpl->getVariable('ButtonClose')->value;?>

						</div>
					</div>
				</div>
			</form>
      <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

		</div>
	</div>
</div>
<div class='pos-rel clearboth'></div>