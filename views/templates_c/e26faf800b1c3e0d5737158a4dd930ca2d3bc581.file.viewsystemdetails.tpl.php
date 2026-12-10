<?php /* Smarty version Smarty3-RC3, created on 2020-04-28 17:18:45
         compiled from "/var/www/html/canopy/views/templates//core/back/viewsystemdetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:411116305ea8b9d5133451-74112985%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e26faf800b1c3e0d5737158a4dd930ca2d3bc581' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewsystemdetails.tpl',
      1 => 1581013746,
    ),
  ),
  'nocache_hash' => '411116305ea8b9d5133451-74112985',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="col-sm-12"><h3 id='mn-subhd-h3' class="fntsz22 mgb50"><span class="disp-ib mgr5">Edit <?php echo $_smarty_tpl->getVariable('pDetails')->value['ParameterName'];?>
 Parameter</span><?php if ($_smarty_tpl->getVariable('pDetails')->value['SystemID']==1){?><?php echo $_smarty_tpl->getVariable('TipAdminSystemToolsCSS')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('TipAdminSystemToolsPIX')->value;?>
<?php }?></h3></div><div class="content-box-content col-sm-12" ><div style='position:relative;' id='ImageDetails'><form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","system","outer_content",1,"",0);'><input type='hidden' id='SystemID' name='SystemID' value='<?php echo $_smarty_tpl->getVariable('pDetails')->value['SystemID'];?>
' /><input type='hidden' id='Action' name='Action' value='edit' /><div class="row"><div class="col-sm-12"><div class="form-group"><label for="EditParameterValue" class="">Add <?php echo $_smarty_tpl->getVariable('pDetails')->value['ParameterName'];?>
 to Header</label><textarea name='EditParameterValue' id='EditParameterValue' class='form-control hgt230' form='EditForm' placeholder="<?php if ($_smarty_tpl->getVariable('pDetails')->value['SystemID']==1){?>
.img-class {
 position: relative;
 display: block;
 width: 100%;
 margin: 0 auto;
 padding: 0;
}
<?php }else{ ?>
<script type='text/javascript'>
 $(function () {
  $('[data-toggle='popover']').popover();
  $('.popover-dismiss').popover( {
   trigger: 'focus'
  });
 });
</script>

<script src='https://unpkg.com/jarallax@1/dist/jarallax.min.js'></script>
<?php }?>"><?php echo $_smarty_tpl->getVariable('pDetails')->value['ParameterValue'];?>
</textarea></div></div></div><div class="row"><div class="col-sm-12"><div class="form-group"><?php echo $_smarty_tpl->getVariable('ButtonSaveUpdateO')->value;?>
UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('pDetails')->value['ParameterName'];?>
<?php echo $_smarty_tpl->getVariable('ButtonClose')->value;?>
</div></div></div></form></div></div></div>