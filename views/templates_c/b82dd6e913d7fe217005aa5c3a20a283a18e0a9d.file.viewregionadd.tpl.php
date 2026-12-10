<?php /* Smarty version Smarty3-RC3, created on 2019-12-18 15:18:43
         compiled from "/var/www/html/canopy/views/templates//core/back/viewregionadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20382803155babdd6f0a00f1-02066084%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b82dd6e913d7fe217005aa5c3a20a283a18e0a9d' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewregionadd.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '20382803155babdd6f0a00f1-02066084',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row mgt20">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Add New Region <?php echo $_smarty_tpl->getVariable('TipAdminRegionAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3>
	</div>
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
" style='min-height:700px;'>
		<div class='pos-rel' id='RegionDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","region","outer_content",1,"",0);'>
				<input form='EditForm' type='hidden' id='Action' name='Action' value='add' />
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="State" class="">Choose Region State</label>
							<select form='EditForm' name='State' class="form-control">
								<?php  $_smarty_tpl->tpl_vars['myState'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('stateList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myState']->key => $_smarty_tpl->tpl_vars['myState']->value){
?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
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
						<div class="form-group mgt10">
							<label form='EditForm' for="City" class="">Add Region: City, Community, or County <span class='fntsz13 clr-danger'>(Double-check to be sure you spell the new region correctly, as this will generate both the <span class="emph">page title</span> and <span class="emph">page url</span> [web address])</span></label>
							<input form='EditForm' type='text' pattern='[^\x22\x27~!@#$%&*()_={}[\]:;,\.<>?/|]+' class='textbox form-control' id='City' name='City' value='' />
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
              <hr class="mgt20 mgb20" />
							<label form='EditForm' for="Custom1" class="mgb10"><span class="emph vertalignm">Region Content Box 1</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminRegionAddContent1')->value;?>

              </label>
							<textarea form='EditForm' name='Custom1' id='Custom1' class='tinymce form-control hgt200'></textarea>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="Custom2" class="mgb10"><span class="emph vertalignm">Region Content Box 2</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminRegionAddContent2')->value;?>

              </label>
							<textarea form='EditForm' name='Custom2' id='Custom2' class='tinymce form-control hgt200'></textarea>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW REGION</button>
						</div>
					</div>
				</div>
			</form>
      <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

		</div>
	</div>
</div>