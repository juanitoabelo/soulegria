<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:14:59
         compiled from "/var/www/html/soulegria/views/templates/custom/front/view_page_geocat_region_nav.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1254144870652c01f30d1f76-39176301%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7d7f93d4cba903a7f03a2c76b25ab307b4ae148e' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/view_page_geocat_region_nav.tpl',
      1 => 1696912495,
    ),
  ),
  'nocache_hash' => '1254144870652c01f30d1f76-39176301',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_substring')) include '/var/www/html/soulegria/views/libs/plugins/modifier.substring.php';
?><?php if ($_smarty_tpl->getVariable('parentPage')->value){?><!-- Navigation for state page links --><h4 class="title region-nav mt-40">For local resources, <br class="d-sm-none" />choose a state page below:</h4><nav id="stateNav" class="nav-regions shadow-sm" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="State directory navigation" /><!-- Begin nav --><div class="nav nav-tabs nav-justified" title="state directory navigation" role="tablist"><a class="nav-item nav-link active" href="#state_tab_1" id="state-tab-1"data-toggle="tab" aria-controls="state tab 1" aria-selected="true" role="tab">AK-FL</a><a class="nav-item nav-link" href="#state_tab_2" id="state-tab-2"data-toggle="tab" aria-controls="state tab 2" aria-selected="false" role="tab">GA-LA</a><a class="nav-item nav-link" href="#state_tab_3" id="state-tab-3"data-toggle="tab" aria-controls="state tab 3" aria-selected="false" role="tab">MA-MT</a><a class="nav-item nav-link" href="#state_tab_4" id="state-tab-4"data-toggle="tab" aria-controls="state tab 4" aria-selected="false" role="tab">NC-PA</a><a class="nav-item nav-link" href="#state_tab_5" id="state-tab-5"data-toggle="tab" aria-controls="state tab 5" aria-selected="false" role="tab">RI-WY</a></div><!-- /.nav-tabs --><!-- #stateList results --><div id="stateList" class="tab-content"><!-- Tab pane A-F --><div class="tab-pane fade show active" id="state_tab_1" aria-labelledby="state-tab-1" role="tabpanel"><ul class="row"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionState']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='A'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='C'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='D'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='F'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['FullState'];?>
 (<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
)</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- Tab pane G-L --><div class="tab-pane fade" id="state_tab_2" aria-labelledby="state-tab-2" role="tabpanel"><ul class="row"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionState']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='G'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='H'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='I'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='K'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='L'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['FullState'];?>
 (<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
)</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- Tab pane M --><div class="tab-pane fade" id="state_tab_3" aria-labelledby="state-tab-3" role="tabpanel"><ul class="row"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionState']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='M'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['FullState'];?>
 (<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
)</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- Tab pane N-P --><div class="tab-pane fade" id="state_tab_4" aria-labelledby="state-tab-4" role="tabpanel"><ul class="row"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionState']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='N'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='O'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='P'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['FullState'];?>
 (<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
)</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- Tab pane R-W --><div class="tab-pane fade" id="state_tab_5" aria-labelledby="state-tab-5" role="tabpanel"><ul class="row"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionState']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='R'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='S'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='T'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='U'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='V'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['FullState'],0,1)=='W'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['FullState'];?>
 (<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
)</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --></div><!-- /#stateList --></nav><!-- /#stateNav --><?php }?><!-- /$parentPage --><?php if ($_smarty_tpl->getVariable('statePage')->value){?><!-- Navigation for city page links --><h4 class="title region-nav mt-40">For local resources, <br class="d-sm-none" />choose a city page in <?php echo $_smarty_tpl->getVariable('region')->value;?>
:</h4><nav id="cityNav" class="nav-regions shadow-sm" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="City directory navigation" /><!-- Mobile nav --><div class="nav nav-tabs nav-justified" title="city directory navigation" role="tablist"><a class="nav-item nav-link active" href="#city_tab_1" id="city-tab-1"data-toggle="tab" aria-controls="city tab 1" aria-selected="true" role="tab">A - C</a><a class="nav-item nav-link" href="#city_tab_2" id="city-tab-2"data-toggle="tab" aria-controls="city tab 2" aria-selected="false" role="tab">D - H</a><a class="nav-item nav-link" href="#city_tab_3" id="city-tab-3"data-toggle="tab" aria-controls="city tab 3" aria-selected="false" role="tab">I - M</a><a class="nav-item nav-link" href="#city_tab_4" id="city-tab-4"data-toggle="tab" aria-controls="city tab 4" aria-selected="false" role="tab">N - R</a><a class="nav-item nav-link" href="#city_tab_5" id="city-tab-5"data-toggle="tab" aria-controls="city tab 5" aria-selected="false" role="tab">S - Z</a></div><!-- /.nav-tabs --><!-- #cityList results --><div id="cityList" class="tab-content"><!-- Tab pane A-F --><div class="tab-pane fade show active" id="city_tab_1" aria-labelledby="city-tab-1" role="tabpanel"><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='A'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='B'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='C'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'];?>
, <?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- Tab pane G-L --><div class="tab-pane fade" id="city_tab_2" aria-labelledby="city-tab-2" role="tabpanel"><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='D'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='E'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='F'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='G'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='H'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'];?>
, <?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- Tab pane M --><div class="tab-pane fade" id="city_tab_3" aria-labelledby="city-tab-3" role="tabpanel"><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='I'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='J'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='K'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='L'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='M'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'];?>
, <?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- Tab pane N-O --><div class="tab-pane fade" id="city_tab_4" aria-labelledby="city-tab-4" role="tabpanel"><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='N'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='O'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='P'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='Q'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='R'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'];?>
, <?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- Tab pane P-W --><div class="tab-pane fade" id="city_tab_5" aria-labelledby="city-tab-5" role="tabpanel"><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if (($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity']!='')&&$_smarty_tpl->getVariable('domainKey')->value!=''&&smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='S'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='T'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='U'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='V'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='W'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='X'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='Y'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'],0,1)=='Z'){?><li class="col-12 col-sm-6 col-md-4"><a href="/g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'];?>
, <?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --></div><!-- /#cityList --></nav><!-- /#cityNav --><?php }?><!-- /$statePage -->