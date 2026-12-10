<?php /* Smarty version Smarty3-RC3, created on 2019-07-10 03:30:37
         compiled from "/var/www/html/cdp/views/templates//core/front/bodycat.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12686791555d25b03d41da83-53814774%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2087cb5fc8a47b8df4be3b7d4e11f5982ebd3665' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/front/bodycat.tpl',
      1 => 1562737417,
    ),
  ),
  'nocache_hash' => '12686791555d25b03d41da83-53814774',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php echo $_smarty_tpl->getVariable('GeocatPage')->value;?>
<main id="page-content" class="geocat"><!-- GeoCat Header --><div id="page-header" class="geocat parallax lazyBack" style="background-image:url(<?php if ($_smarty_tpl->getVariable('HeaderImgGeo')->value!=''){?><?php echo $_smarty_tpl->getVariable('HeaderImgGeo')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('HeaderImgAll')->value;?>
<?php }?>)"><div class="full-section-overlay-color animated fadeInOpaque5 duration_1_5"></div><div class="container"><div class="row"><div class="col-12 animated fadeInUp delay_5ms duration_1_5"><?php if ($_smarty_tpl->getVariable('showCities')->value==false){?><?php if ($_smarty_tpl->getVariable('showStates')->value==true){?><!-- parent page --><h2><a href="/g/<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/" title="<?php echo $_smarty_tpl->getVariable('c')->value;?>
"><?php echo $_smarty_tpl->getVariable('c')->value;?>
</a></h2><?php }?><?php }?><?php if ($_smarty_tpl->getVariable('showCities')->value==true){?><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><!-- state page --><h2><a href="/g/<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/<?php echo $_smarty_tpl->getVariable('myCurrentRegion')->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->getVariable('c')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
"><?php echo $_smarty_tpl->getVariable('c')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
</a></h2><?php }?><?php }?><?php if ($_smarty_tpl->getVariable('showCities')->value==false){?><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><!-- city page --><h2><a href="/g/<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/<?php echo $_smarty_tpl->getVariable('myCurrentRegion')->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->getVariable('c')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
"><?php echo $_smarty_tpl->getVariable('c')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
</a></h2><?php }?><?php }?><!-- breadcrumb links --><div class="maha-crumbs"><a href="/" title="<?php echo $_smarty_tpl->getVariable('HomePageTitle')->value;?>
"><span>Home</span></a> <i class="fntsz12 fal fa-chevron-right"></i><span class="current"<?php if ($_smarty_tpl->getVariable('showCities')->value==false){?><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?> itemscope="" itemtype="https://schema.org/City"<?php }?><?php }?>><?php if ($_smarty_tpl->getVariable('showCities')->value==false){?><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><!-- Breadcrumb Links City Page --><!-- parent, state, city --><?php echo $_smarty_tpl->getVariable('q')->value;?>
<a href="<?php echo $_smarty_tpl->getVariable('CatFullURL')->value;?>
<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/" title="<?php echo $_smarty_tpl->getVariable('c')->value;?>
"><?php echo $_smarty_tpl->getVariable('c')->value;?>
</a>&nbsp;<i class="fntsz12 fal fa-chevron-right"></i><?php echo $_smarty_tpl->getVariable('q')->value;?>
<a href="<?php echo $_smarty_tpl->getVariable('statelink')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('c')->value;?>
 <?php echo $_smarty_tpl->getVariable('myCurrentRegion')->value['RegionState'];?>
"><?php echo $_smarty_tpl->getVariable('c')->value;?>
 <?php echo $_smarty_tpl->getVariable('myCurrentRegion')->value['RegionState'];?>
</a>&nbsp;<i class="fntsz12 fal fa-chevron-right"></i><span id="city" itemprop="name"><?php echo $_smarty_tpl->getVariable('c')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
</span><?php }?><?php }?><?php if ($_smarty_tpl->getVariable('showCities')->value==true){?><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><!-- Breadcrumb Links State Page --><!-- parent, state --><?php echo $_smarty_tpl->getVariable('q')->value;?>
<a href="<?php echo $_smarty_tpl->getVariable('CatFullURL')->value;?>
<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/" title="<?php echo $_smarty_tpl->getVariable('c')->value;?>
"><?php echo $_smarty_tpl->getVariable('c')->value;?>
</a>&nbsp;<i class="fntsz12 fal fa-chevron-right"></i><span id="state"><?php echo $_smarty_tpl->getVariable('c')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
</span><?php }?><?php }?><?php if ($_smarty_tpl->getVariable('showCities')->value==false){?><?php if ($_smarty_tpl->getVariable('showStates')->value==true){?><!-- Breadcrumb Links Parent Page --><?php echo $_smarty_tpl->getVariable('q')->value;?>
<span id="parent"><?php echo $_smarty_tpl->getVariable('c')->value;?>
</span><?php }?><?php }?></span></div><!-- /.maha-crumbs --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><?php if ($_smarty_tpl->getVariable('showCities')->value==false){?><?php if ($_smarty_tpl->getVariable('showStates')->value==true){?><a class="go-to-section" href="/g/<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/#go-to-section"><i class="fal fa-angle-down"></i></a><?php }?><?php }?><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><a class="go-to-section" href="/g/<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/<?php echo $_smarty_tpl->getVariable('myCurrentRegion')->value['DomainKey'];?>
/#go-to-section"><i class="fal fa-angle-down"></i></a><?php }?></div><!-- /#page-header --><!--== GeoCat Container ==--><div class="container"><div class="row"><div class="col-12 col-lg-9"><!-- begin article --><article class="blog-article animated fadeInUp duration_1_4"><!-- page details --><div class="blog-article-details"><?php if ($_smarty_tpl->getVariable('cdesc')->value!=''){?><!-- geocat parent page content --><?php echo $_smarty_tpl->getVariable('cdesc')->value;?>
<?php if ($_smarty_tpl->getVariable('showCities')->value==true){?><?php if ($_smarty_tpl->getVariable('cdescs')->value!=''){?><!-- geocat state page content --><?php echo $_smarty_tpl->getVariable('cdescs')->value;?>
<?php }?><?php }else{ ?><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><?php if ($_smarty_tpl->getVariable('cdescc')->value!=''){?><!-- geocat city page content --><?php echo $_smarty_tpl->getVariable('cdescc')->value;?>
<?php }?><?php }?><?php }?><!-- cta page display widget --><?php $_template = new Smarty_Internal_Template("/custom/front/viewpagedisplaywidget_ctacontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php if ($_smarty_tpl->getVariable('rcustom1')->value!=''){?><!-- region content (custom box 1) --><?php echo $_smarty_tpl->getVariable('rcustom1')->value;?>
<?php }?><?php if ($_smarty_tpl->getVariable('rcustom2')->value!=''){?><!-- region content (custom box 2) --><?php echo $_smarty_tpl->getVariable('rcustom2')->value;?>
<?php }?><!-- listings display widget --><?php $_template = new Smarty_Internal_Template("/custom/front/viewpagedisplaywidget_listings.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?></div><!-- /.blog-article-details --><!-- bottom page geocat navigation --><div class="entry-content"><!-- state list nav --><?php if ($_smarty_tpl->getVariable('showStates')->value==true){?><!-- subcat code  --><div class='column wdtp100'><div class='ja-content-main clearfix'><div class='item-page clearfix'><div id='searchbreadcrumbs' class='search-breadcrumbs pos-rel'>Choose Your State Page</div><div id='the-list' class='thelist'><div id='stateList-nav' class='listnav'></div><ol id='stateList' class='indented demo'><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if ($_smarty_tpl->tpl_vars['myRegion']->value['RegionState']!=''){?><?php if ($_smarty_tpl->getVariable('catDK')->value!=''){?><li><a href='<?php echo $_smarty_tpl->getVariable('CatFullURL')->value;?>
<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/'><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['FullState'];?>
 (<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
)</a></li><?php }?><?php }?><?php }} ?></ol></div></div></div></div><!--/state list nav--><!--SubCategory Code<div class='subcatcolumn'><div class='ja-content-main mgb10 clearfix'><div class='item-page clearfix'><div class='subcatrelated'><div id='searchbreadcrumbs'>See Other Related Articles</div></div><?php  $_smarty_tpl->tpl_vars['mySubCat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('subCatList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['mySubCat']->key => $_smarty_tpl->tpl_vars['mySubCat']->value){
?><?php if ($_smarty_tpl->tpl_vars['mySubCat']->value['SubCategoryName']!=''){?><?php if ($_smarty_tpl->getVariable('catDK')->value!=''){?><div class='subcatlist'><a href='<?php echo $_smarty_tpl->getVariable('CatFullURL')->value;?>
<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['mySubCat']->value['DomainKey'];?>
/'><?php echo $_smarty_tpl->getVariable('c')->value;?>
 <?php echo $_smarty_tpl->tpl_vars['mySubCat']->value['SubCategoryName'];?>
</a></div><?php }?><?php }?><?php }} ?></div></div></div><!--/SubCategory Code-->
							<script type='text/javascript'>
								jQuery(window).load(function() {
									jQuery('#stateList').listnav({
										initLetter: 'a'
									});
								});
							</script>
							<!--SubCat Code--><?php }?><!-- city list nav --><?php if ($_smarty_tpl->getVariable('showCities')->value==true){?><div class='column wdtp100'><div class='ja-content-main clearfix mgb10'><div class='item-page clearfix' itemscope="" itemtype="https://schema.org/State"><div id='searchbreadcrumbs' class='search-breadcrumbs pos-rel'>Choose a City Page in <span itemprop='name'><?php echo $_smarty_tpl->getVariable('myCurrentRegion')->value['RegionState'];?>
</span></div><div id='the-list' class='thelist'><div id='cityList-nav' class='listnav'></div><ol id='cityList' class='indented demo'><?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?><?php if ($_smarty_tpl->tpl_vars['myRegion']->value['RegionCity']!=''){?><?php if ($_smarty_tpl->getVariable('catDK')->value!=''){?><li><a href='<?php echo $_smarty_tpl->getVariable('CatFullURL')->value;?>
<?php echo $_smarty_tpl->getVariable('catDK')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['DomainKey'];?>
/'><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'];?>
 (<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
)</a></li><?php }?><?php }?><?php }} ?></ol></div></div></div></div><!--/city list nav-->
							<script type='text/javascript'>
								jQuery(window).load(function() {
									jQuery('#cityList').listnav({
										initLetter: 'a'
									});
								});
							</script>
							<?php }?></div><!-- /.entry-content nav --></article><!-- /.blog-article --></div><!-- /.col --><!--== Sidebar Widget ==--><aside class="col-12 col-lg-3" itemscope="" itemtype="https://schema.org/WPSideBar"><!-- geo parent widgets --><?php if ($_smarty_tpl->getVariable('showStates')->value==true){?><div style="display:<?php echo $_smarty_tpl->getVariable('GeoCatPrntFormWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebarcapturewidget_formcontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:<?php echo $_smarty_tpl->getVariable('GeoCatPrntTopicWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_geocattopic.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style=""><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_ctacontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- Geocat Links --><div class="widget widget-categories"><h6 class="widget-title" itemprop="name">Additional Resources</h6><div class="row"><div class="col-12"><ul><?php if ($_smarty_tpl->getVariable('catID')->value==4){?><?php }else{ ?><li><a href="/g/Sample-GeoCategory-One/">Sample GeoCategory One</a></li><?php }?><?php if ($_smarty_tpl->getVariable('catID')->value==5){?><?php }else{ ?><li><a href="/g/Sample-GeoCategory-Two/">Sample GeoCategory Two</a></li><?php }?><?php if ($_smarty_tpl->getVariable('catID')->value==6){?><?php }else{ ?><li><a href="/g/Book-Stores/">Types of Book Stores</a></li><?php }?></ul></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-categories --><div><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_geocatparent.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_sm_geocatparent.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><!-- geo state widgets --><?php if ($_smarty_tpl->getVariable('showCities')->value==true){?><div style="display:<?php echo $_smarty_tpl->getVariable('GeoCatStFormWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebarcapturewidget_formcontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:<?php echo $_smarty_tpl->getVariable('GeoCatStTopicWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_geocattopic.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style=""><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_ctacontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- Geocat Links --><div class="widget widget-categories"><h6 class="widget-title" itemprop="name">Regional Resources</h6><div class="row"><div class="col-12"><ul><?php if ($_smarty_tpl->getVariable('catID')->value==4){?><?php }else{ ?><li><a href="/g/Sample-GeoCategory-One/<?php echo $_smarty_tpl->getVariable('regionurlpart')->value;?>
/">Sample GeoCategory One</a></li><?php }?><?php if ($_smarty_tpl->getVariable('catID')->value==5){?><?php }else{ ?><li><a href="/g/Sample-GeoCategory-Two/<?php echo $_smarty_tpl->getVariable('regionurlpart')->value;?>
/">Sample GeoCategory Two</a></li><?php }?><?php if ($_smarty_tpl->getVariable('catID')->value==6){?><?php }else{ ?><li><a href="/g/Book-Stores/<?php echo $_smarty_tpl->getVariable('regionurlpart')->value;?>
/">Types of Book Stores</a></li><?php }?></ul></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-categories --><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_geocatstate.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_listings.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><!-- geo city widgets --><?php if ($_smarty_tpl->getVariable('showCities')->value==false){?><?php if ($_smarty_tpl->getVariable('showStates')->value==false){?><div style="display:<?php echo $_smarty_tpl->getVariable('GeoCatCtFormWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebarcapturewidget_formcontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:<?php echo $_smarty_tpl->getVariable('GeoCatCtTopicWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_geocattopic.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style=""><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_ctacontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- Geocat Links --><div class="widget widget-categories"><h6 class="widget-title" itemprop="name">Regional Resources</h6><div class="row"><div class="col-12"><ul><?php if ($_smarty_tpl->getVariable('catID')->value==4){?><?php }else{ ?><li><a href="/g/Sample-GeoCategory-One/<?php echo $_smarty_tpl->getVariable('regionurlpart')->value;?>
/">Sample GeoCategory One</a></li><?php }?><?php if ($_smarty_tpl->getVariable('catID')->value==5){?><?php }else{ ?><li><a href="/g/Sample-GeoCategory-Two/<?php echo $_smarty_tpl->getVariable('regionurlpart')->value;?>
/">Sample GeoCategory Two</a></li><?php }?><?php if ($_smarty_tpl->getVariable('catID')->value==6){?><?php }else{ ?><li><a href="/g/Book-Stores/<?php echo $_smarty_tpl->getVariable('regionurlpart')->value;?>
/">Types of Book Stores</a></li><?php }?></ul></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-categories --><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_geocatcity.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_listings.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php }?></aside><!-- /.col --></div><!-- /.row --></div><!-- /.container --></main><!-- /#page-content -->
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>