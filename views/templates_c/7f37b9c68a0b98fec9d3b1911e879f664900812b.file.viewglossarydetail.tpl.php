<?php /* Smarty version Smarty3-RC3, created on 2018-12-05 09:39:47
         compiled from "/var/www/html/canopy/views/templates//core/back/viewglossarydetail.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8158675505c07ff5382b4d3-93758089%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7f37b9c68a0b98fec9d3b1911e879f664900812b' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewglossarydetail.tpl',
      1 => 1525499024,
    ),
  ),
  'nocache_hash' => '8158675505c07ff5382b4d3-93758089',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
?><div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Edit Glossary Term: <?php echo $_smarty_tpl->getVariable('glossaryDetails')->value['GlossaryWord'];?>
</h3>
	</div>
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
" >
		<div class='pos-rel' id='WordDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","glossary","outer_content",1,"",0);'>
				<input type='hidden' id='GlossaryID' name='GlossaryID' value='<?php echo $_smarty_tpl->getVariable('glossaryDetails')->value['GlossaryID'];?>
' />
				<input type='hidden' id='Action' name='Action' value='edit' />
        
				<!--=====GLOSSARY TERM URL=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="GlossaryURL" class='hidden-xs hidden-sm'>Glossary Term URL</label>
              <label for="GlossaryURL" class='hidden-md hidden-lg'>View Your Glossary Term</label>
							<span class='fntsz14 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('glossaryDetails')->value['GlossaryWord'],' ','-');?>
/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Page</i><a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('glossaryDetails')->value['GlossaryWord'],' ','-');?>
/' target='_blank' class='faHlp fa-eye'></a></span>
							<span class='fntsz14 form-control hidden-md hidden-lg'>Preview Glossary Term <a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('glossaryDetails')->value['GlossaryWord'],' ','-');?>
/' target='_blank' class='faHlp fa-eye'></a></span>
						</div>
					</div>
				</div><!--/Term URL-->
        
				<!--=====GLOSSARY TERM=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="EditGlossaryWord" class="mgb10"><span class="emph vertalignm">Glossary Term</span></label>
							<input pattern='[^~@_{}[\]\<>/|]+' type='text' class='textbox form-control' id='EditGlossaryWord' name='EditGlossaryWord' value='<?php echo $_smarty_tpl->getVariable('glossaryDetails')->value['GlossaryWord'];?>
' />
						</div>
					</div>
				</div><!--/Glossary Term-->
        <hr class="mgt20 mgb20" />
        
				<!--=====GLOSSARY TERM DEFINITION=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="EditGlossaryDef" class="mgb10"><span class="emph vertalignm">Glossary Term Definition</span></label>
							<textarea name='EditGlossaryDef' id='EditGlossaryDef' class='tinymce form-control hgt200'><?php echo $_smarty_tpl->getVariable('glossaryDetails')->value['GlossaryDef'];?>
</textarea>
						</div>
					</div>
				</div><!--/Glossary Term Definition-->
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<?php echo $_smarty_tpl->getVariable('ButtonSaveUpdateO')->value;?>
UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('glossaryDetails')->value['GlossaryWord'];?>
<?php echo $_smarty_tpl->getVariable('ButtonClose')->value;?>

						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>