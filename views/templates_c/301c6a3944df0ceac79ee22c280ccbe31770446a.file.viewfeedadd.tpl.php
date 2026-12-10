<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:22:34
         compiled from "/var/www/html/cdp/views/templates//core/back/viewfeedadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10511395745cca000a969ec8-11378863%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '301c6a3944df0ceac79ee22c280ccbe31770446a' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewfeedadd.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '10511395745cca000a969ec8-11378863',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Add New Section <?php echo $_smarty_tpl->getVariable('TipAdminSectionAdd')->value;?>
</h3>
	</div>
	<div class="col-md-12">
		<form id='AddFeed' name='AddFeed' onsubmit='return doHelper("AddFeed","Feed","outer_content",1,"",0);'>
			<input form='AddFeed' type='hidden' id='Action' name='Action' value='add' />
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label form='AddFeed' for="FeedName"><span class="emph vertalignm">New Section Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
              <?php echo $_smarty_tpl->getVariable('TipAdminSectionAddTitle')->value;?>

            </label>
            <input form='AddFeed' name='FeedName' pattern='[^\x22\x27~!@#$%&*()_={}[\]:;,\.<>?/|]+' required='' type='text' class='text-input form-control' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' value='' maxlength='25' minlength='3' />
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<button form='AddFeed' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">SAVE NEW SECTION</button>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>