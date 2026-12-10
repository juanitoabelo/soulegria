<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:29:56
         compiled from "/var/www/html/cdp/views/templates//core/back/viewsearchglossary.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16848461625cca01c477aca3-00105272%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f0e3a1c745db222f8b381cc2675e199ff2987134' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewsearchglossary.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '16848461625cca01c477aca3-00105272',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
  <div class='row mgb0'>
    <div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'>
      <h3 id='mn-subhd-h3'>Glossarys</h3>
    </div>
  </div>
  <div class="panel " style="">
    <form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Glossary","main_view",1,"",1);'>
      <input type='hidden' id='Action' name='Action' value='searchadmin' />
      <input type='hidden' id='Letter' name='Letter' value='' />
      <input type='hidden' name='ParentID' value='1' />
      <div class="panel-body">
        <div class="row"></div>
      </div>
      <div class="panel-footer clearfix">
        <button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Glossary Terms</button>
      </div>
    </form>
  </div>
  <div class='row mgb0'>
    <div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
  <div id="main_view" ></div>