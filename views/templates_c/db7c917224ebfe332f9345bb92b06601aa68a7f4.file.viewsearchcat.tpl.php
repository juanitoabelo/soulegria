<?php /* Smarty version Smarty3-RC3, created on 2023-10-31 09:31:33
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchcat.tpl" */ ?>
<?php /*%%SmartyHeaderCode:47885691665411dd5c982b9-29403160%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'db7c917224ebfe332f9345bb92b06601aa68a7f4' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchcat.tpl',
      1 => 1696912416,
    ),
  ),
  'nocache_hash' => '47885691665411dd5c982b9-29403160',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
  <div class='row mgb0'>
    <div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'>
      <h3 id='mn-subhd-h3'>GeoCategory Pages</h3>
    </div>
  </div>
  <div class="panel">
    <form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SearchCategory","main_view",1,"",1);'>
      <input type='hidden' id='Action' name='Action' value='searchadmin' />
      <input type='hidden' id='Letter' name='Letter' value='' />
      <input type='hidden' name='ParentID' value='1' />
      <input type='hidden' id='MostRecent' name='MostRecent' value='' />
      <div class="panel-body">
        <div class="row"></div>
      </div>
      <div class="panel-footer pdl0 clearfix">
        <button type="submit" name="Go" class="btn disp-b mgr5 btn-default form-inline pull-left" onclick='$("#MostRecent").val("n");'>View All GeoCategories</button>
        <button type="submit" name="Recent" class="btn disp-b btn-default form-inline pull-left" onclick='$("#MostRecent").val("y");'>View Recent GeoCategories</button>
      </div>
    </form>
  </div>
  <div class='row mgb0'>
    <div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
  <div id="main_view"></div>