<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 12:26:46
         compiled from "/var/www/html/cdp/views/templates//core/back/viewmenudetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:639766685ccb36663ca486-70199520%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c3bb6ad31be6e6f27d3dda1fd96bc1e9594ad03d' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewmenudetails.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '639766685ccb36663ca486-70199520',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3' class='fntsz22'>Edit: <span class='clr-primary'><?php echo $_smarty_tpl->getVariable('menuDetails')->value['DisplayText'];?>
</span></h3>

		<?php if ($_smarty_tpl->getVariable('permissions')->value['deletelisting']==1){?>
		<div style='position:absolute;right:15px;top:20px;'>
			<form class="form form-inline" id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","menubuilder","outer_content",1,"",0);'>
				<input form='DeleteForm' type='hidden' name='MenuBuilderID' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['MenuBuilderID'];?>
' title='Password = DELETEMENUBUILDER' />

				<input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0 wdt80' placeholder='password' value='' title='Password = DELETEMENUBUILDER' />
				
				<input form='DeleteForm' type='hidden' name='Action' value='delete' title='Password = DELETEMENUBUILDER' />
				<input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' title='Password = DELETEMENUBUILDER' />
			</form>
		</div>
		<?php }?>
	</div>
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<form id='EditMenu' name='EditMenu' onsubmit='return doHelper("EditMenu","menubuilder","outer_content",1,"",0);'>
			<input form='EditMenu' type='hidden' name='Action' value='edit' />
			<input form='EditMenu' type='hidden' name='MenuBuilderID' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['MenuBuilderID'];?>
' />
      
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditMenu' for="EditParentID" class="hidden-xs hidden-sm">Parent</label>
						<select name="EditParentID">
							<option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['ParentID']==0){?>SELECTED<?php }?> value="0">Root</option>
							<?php  $_smarty_tpl->tpl_vars['myItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myItem']->key => $_smarty_tpl->tpl_vars['myItem']->value){
?>
								<option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['ParentID']==$_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID']){?>SELECTED<?php }?> value="<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
"><?php echo $_smarty_tpl->tpl_vars['myItem']->value['DisplayText'];?>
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
						<label form='EditMenu' for="EditMenuType" class="hidden-xs hidden-sm">Type</label>
						<select name="EditMenuType">
							<option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['MenuType']=='LINK'){?>SELECTED<?php }?> value="LINK">Link</option>
							<option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['MenuType']=='FEED'){?>SELECTED<?php }?> value="FEED">Feed</option>
						</select>
            
					</div>
				</div>
			</div>

     
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditMenu' for="EditDisplayText" class="">Display Text <span class="fntsz13"></span>
            </label>
						<input form='EditMenu' type='text' class='text-input form-control' id='EditDisplayText' name='EditDisplayText' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['DisplayText'];?>
' placeholder='menu text'/>
					</div>
				</div>
			</div><!--/Tags-->

      
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditMenu' for="EditLink" class="">Link <span class="fntsz13"></span>

            </label>
						<input form='EditMenu' type='text' class='text-input form-control' id='EditLink' name='EditLink' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['Link'];?>
' placeholder='link'/>
					</div>
				</div>
			</div>
			
			<?php if ($_smarty_tpl->getVariable('menuDetails')->value['MenuType']=='FEED'){?>
			
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='EditMenu' for="EditFeedID" class="">Section <span class="fntsz13"></span>

            </label>
            			<select name="EditFeedID">
							<option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['FeedID']==0){?>SELECTED<?php }?> value="0">None</option>
							<?php  $_smarty_tpl->tpl_vars['myItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myItem']->key => $_smarty_tpl->tpl_vars['myItem']->value){
?>
								<option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['FeedID']==$_smarty_tpl->tpl_vars['myItem']->value['FeedID']){?>SELECTED<?php }?> value="<?php echo $_smarty_tpl->tpl_vars['myItem']->value['FeedID'];?>
"><?php echo $_smarty_tpl->tpl_vars['myItem']->value['FeedName'];?>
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
						<label form='EditMenu' for="EditFeedCount" class="">Section Article Count <span class="fntsz13"></span>

            </label>
						<input form='EditMenu' type='text' class='text-input form-control' id='EditFeedCount' name='EditFeedCount' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['FeedCount'];?>
' placeholder='0'/>
					</div>
				</div>
			</div>
			
			<?php }?>


      
			<div class="row mgt10 mgb10">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<button form='EditMenu' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save" onclick=\'$("#submitbtn").val("save");\'>UPDATE/SAVE MENU ITEM</button>

					</div>
				</div>
			</div>
		</form>

	</div>
</div>
