<?php /* Smarty version Smarty3-RC3, created on 2019-05-03 16:32:41
         compiled from "/var/www/html/cdp/views/templates//core/back/viewsystemdetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4571620545cccc1890dc577-41034185%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c5997844fae0c24b867b4caa1fe228aaf980d887' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewsystemdetails.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '4571620545cccc1890dc577-41034185',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Edit <?php echo $_smarty_tpl->getVariable('pDetails')->value['ParameterName'];?>
 Parameter <?php if ($_smarty_tpl->getVariable('pDetails')->value['ParameterName']=='CUSTOMCSS'){?><?php echo $_smarty_tpl->getVariable('TipAdminSystemToolsCSS')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('TipAdminSystemToolsPIX')->value;?>
<?php }?></h3>
	</div>
  
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
" >
		<div style='position:relative;' id='ImageDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","system","outer_content",1,"",0);'>
				<input type='hidden' id='SystemID' name='SystemID' value='<?php echo $_smarty_tpl->getVariable('pDetails')->value['SystemID'];?>
' />
				<input type='hidden' id='Action' name='Action' value='edit' />
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label for="EditParameterValue" class="">Add <?php echo $_smarty_tpl->getVariable('pDetails')->value['ParameterName'];?>
 to Header</label>
							<textarea name='EditParameterValue' id='EditParameterValue' class='form-control hgt230' form='EditForm' placeholder="
              <?php if ($_smarty_tpl->getVariable('pDetails')->value['ParameterName']=='CUSTOMCSS'){?>.img-class {
                display: block;
                position: relative;
                width: 100%;
                margin: 0 auto;
                padding: 0;
              }
              
              <link type='text/css' href='https://maxcdn.bootstrapcdn.com/bootstrap/css/bootstrap.min.css' rel='stylesheet'>
              <?php }else{ ?><script type='text/javascript' src='https://maxcdn.bootstrapcdn.com/bootstrap/js/bootstrap.min.js' async></script>
              
              <script type='text/javascript'>
                ! function(a) {
                function f(a, b) {
                if (!(a.originalEvent.touches.length > 1)) { a.preventDefault();
                var c = a.originalEvent.changedTouches[0], d = document.createEvent('MouseEvents');
                d.initMouseEvent(b, !0, !0, window, 1, c.screenX, c.screenY, c.clientX, c.clientY, !1, !1, !1, !1, 0, null), a.target.dispatchEvent(d)
                }}}(jQuery);
              </script>
              <?php }?>"><?php echo $_smarty_tpl->getVariable('pDetails')->value['ParameterValue'];?>
</textarea>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<?php echo $_smarty_tpl->getVariable('ButtonSaveUpdateO')->value;?>
UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('pDetails')->value['ParameterName'];?>
<?php echo $_smarty_tpl->getVariable('ButtonClose')->value;?>

						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>