<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:27:59
         compiled from "/var/www/html/cdp/views/templates//core/back/viewregion.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5882583475cca014f284255-90700583%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '98c7f790f96e1d5cc6f89fc1712ebbb80a7df61d' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewregion.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '5882583475cca014f284255-90700583',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row mgt20">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Edit <?php echo $_smarty_tpl->getVariable('regionDetails')->value['RegionCity'];?>
 <?php echo $_smarty_tpl->getVariable('regionDetails')->value['RegionState'];?>
 Region <?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3>
	</div>
  
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
" style='min-height:800px;'>
		<div style='position:relative;' id='RegionDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","region","outer_content",1,"",0);'>
				<input form='EditForm' type='hidden' id='RegionID' name='RegionID' value='<?php echo $_smarty_tpl->getVariable('regionDetails')->value['RegionID'];?>
' />
				<input form='EditForm' type='hidden' id='Action' name='Action' value='edit' />
        
        <!-- Region State -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="State" class="">Region State</label>
							<select form='EditForm' name='State' class="form-control">
							<?php  $_smarty_tpl->tpl_vars['myState'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('stateList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myState']->key => $_smarty_tpl->tpl_vars['myState']->value){
?>
							<option value='<?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
' <?php if ($_smarty_tpl->tpl_vars['myState']->value==$_smarty_tpl->getVariable('regionDetails')->value['RegionState']){?>SELECTED<?php }?>><?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
</option>
							<?php }} ?>
							</select>
						</div>
					</div>
				</div>
        
        <!-- Region State Area -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="RegionStatePart" class="">Region State Area
                <?php echo $_smarty_tpl->getVariable('TipAdminRegionStateArea')->value;?>
&nbsp;&nbsp;<span class="fntsz13 clr-danger">Select 'State Area' for <span class="emph">City, Community, or County</span> regions <span class="emph">ONLY</span>. Leave as <span class="emph">--None--</span> for State regions.</span>
              </label>
							<select form='EditForm' class="form-control" id='RegionStatePart' name='RegionStatePart'>
								<option value=''>--None--</option>
								<option <?php if ($_smarty_tpl->getVariable('regionDetails')->value['RegionStatePart']=='Northern'){?>SELECTED<?php }?> value='Northern'>Northern</option>
								<option <?php if ($_smarty_tpl->getVariable('regionDetails')->value['RegionStatePart']=='Southern'){?>SELECTED<?php }?> value='Southern'>Southern</option>
								<option <?php if ($_smarty_tpl->getVariable('regionDetails')->value['RegionStatePart']=='Eastern'){?>SELECTED<?php }?> value='Eastern'>Eastern</option>
								<option <?php if ($_smarty_tpl->getVariable('regionDetails')->value['RegionStatePart']=='Western'){?>SELECTED<?php }?> value='Western'>Western</option>
								<option <?php if ($_smarty_tpl->getVariable('regionDetails')->value['RegionStatePart']=='Central'){?>SELECTED<?php }?> value='Central'>Central</option>
							</select>
						</div>
					</div>
				</div>
        
        <!-- Region City (Community or County) -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="City" class="">Region City, Community, or County</label>
							<input form='EditForm' type='text' pattern='[^\x22\x27~!@#$%&*()_={}[\]:;\<>?/|]+' class='textbox form-control' id='City' name='City' value='<?php echo $_smarty_tpl->getVariable('regionDetails')->value['RegionCity'];?>
' />
						</div>
					</div>
				</div>
        <hr class="mgt20 mgb20" />
              
        <!-- Region Content Box 1 -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="Custom1" class="mgb10"><span class="emph vertalignm">Region Content Box 1</span></label>
							<textarea form='EditForm' name='Custom1' id='Custom1' class='tinymce form-control hgt200'><?php echo $_smarty_tpl->getVariable('regionDetails')->value['Custom1'];?>
</textarea>
						</div>
					</div>
				</div>
        
        <!-- Region Content Box 2 -->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="Custom2" class="mgb10"><span class="emph vertalignm">Region Content Box 2</span></label>
							<textarea form='EditForm' name='Custom2' id='Custom2' class='tinymce form-control hgt200'><?php echo $_smarty_tpl->getVariable('regionDetails')->value['Custom2'];?>
</textarea>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('regionDetails')->value['RegionCity'];?>
 <?php echo $_smarty_tpl->getVariable('regionDetails')->value['RegionState'];?>
 REGION</button>
						</div>
					</div>
				</div>
			</form>
      <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

		</div>
	</div>
</div>