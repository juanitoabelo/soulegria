<?php /* Smarty version Smarty3-RC3, created on 2018-03-08 18:40:08
         compiled from "/var/www/html/canopy/views/templates//core/back/viewsearchglossary.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16936461695aa1e5f8679070-02186828%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '805faf9dbe54db87fd5217d3f979c26d0d14376f' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewsearchglossary.tpl',
      1 => 1506120376,
    ),
  ),
  'nocache_hash' => '16936461695aa1e5f8679070-02186828',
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