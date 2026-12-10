<?php /* Smarty version Smarty3-RC3, created on 2019-01-04 14:07:58
         compiled from "/var/www/html/canopy/views/templates//core/back/viewglossaryadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:7983552415c2fcb2e8bde86-43011451%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3ab8b156729160232e48733a2f25fb3eb1e95c08' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewglossaryadd.tpl',
      1 => 1525499023,
    ),
  ),
  'nocache_hash' => '7983552415c2fcb2e8bde86-43011451',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Add Glossary Term <?php echo $_smarty_tpl->getVariable('TipAdminGlossaryAdd')->value;?>
</h3>
	</div>
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<div class='pos-rel' id='CatDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","glossary","outer_content",1,"",0);'>
				<input type='hidden' id='CatImage' name='CatImage' value='' />
				<input type='hidden' id='Action' name='Action' value='add' />
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="GlossaryWord" class="mgb10"><span class="emph vertalignm">New Glossary Term</span></label>
							<input pattern='[^\x22\x27~!@#$%&*()_={}[\]:;,\.<>?/|]+' required='' type='text' class='textbox form-control' id='GlossaryWord' name='GlossaryWord' value='' />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="GlossaryDef" class="mgb10"><span class="emph vertalignm">New Glossary Term Definition</span></label>
							<textarea name='GlossaryDef' id='GlossaryDef' class='tinymce form-control hgt200'></textarea>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<?php echo $_smarty_tpl->getVariable('ButtonSaveNewO')->value;?>
SAVE NEW GLOSSARY TERM<?php echo $_smarty_tpl->getVariable('ButtonClose')->value;?>

						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>