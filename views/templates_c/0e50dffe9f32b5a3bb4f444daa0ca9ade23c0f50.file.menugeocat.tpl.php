<?php /* Smarty version Smarty3-RC3, created on 2018-02-15 15:25:31
         compiled from "/var/www/html/canopy/views/templates//custom/front/menugeocat.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19495330855a8608db608860-59003728%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0e50dffe9f32b5a3bb4f444daa0ca9ade23c0f50' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/menugeocat.tpl',
      1 => 1518733496,
    ),
  ),
  'nocache_hash' => '19495330855a8608db608860-59003728',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><nav itemscope="" itemtype="https://schema.org/SiteNavigationElement"><a id="mobile-menu-button" href="#"><i class="fa fa-bars"></i></a><!--== BEGIN MENU ==--><ul class="menu clearfix" id="menu"><li class="active"><a href="/" itemprop="url"><span itemprop="name">Home</span></a></li><!--=== BEGIN MEGAMENU LIST COLUMN ===--><li class="dropdown"><a href="javascript:void0">Dropdown</a><ul id="mega_menu" class="sections_3"><!--== Latest Articles ==--><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[5]['articleList'])>=1){?><li class="dropdown"><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['url'];?>
/" itemprop="url"><span itemprop="name">Latest <?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['name'];?>
</span></a><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[5]['articleList'])==0){?><?php }else{ ?><ul class="mega_menu items_3 list_1"><!-- Feature Boxes 3 --><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[5]['articleListRecentThree']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
"><div class="img_wrap"><img src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /></div><h5><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],22);?>
</h5></a></li><!-- /feature boxes loop --><?php }} ?></ul><!-- /mega_menu flyout --><?php }?><!-- /if articleList|count == 0 --></li><!-- /latest articles dropdown --><?php }else{ ?><?php }?><!-- /if articleList|count >= 1 --><!--== Latest Articles ==--><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[5]['articleList'])>=1){?><li class="dropdown"><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['url'];?>
/" itemprop="url"><span itemprop="name">Latest <?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['name'];?>
</span></a><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[5]['articleList'])==0){?><?php }else{ ?><ul class="mega_menu items_3 list_2"><!-- Feature Boxes 3 --><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[5]['articleListRandomThree']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
"><div class="img_wrap"><img src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /></div><h5><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],22);?>
</h5></a></li><!-- /feature boxes loop --><?php }} ?></ul><!-- /mega_menu flyout --><?php }?><!-- /if articleList|count == 0 --></li><!-- /latest articles dropdown --><?php }else{ ?><?php }?><!-- /if articleList|count >= 1 --><!--== Latest Articles ==--><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[5]['articleList'])>=1){?><li class="dropdown"><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['url'];?>
/" itemprop="url"><span itemprop="name">Latest <?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['name'];?>
</span></a><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[5]['articleList'])==0){?><?php }else{ ?><ul class="mega_menu items_3 list_3"><!-- Feature Boxes 3 --><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[5]['articleListRecentThree']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
"><div class="img_wrap"><img src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /></div><h5><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],22);?>
</h5></a></li><!-- /feature boxes loop --><?php }} ?></ul><!-- /mega_menu flyout --><?php }?><!-- /if articleList|count == 0 --></li><!-- /latest articles dropdown --><?php }else{ ?><?php }?><!-- /if articleList|count >= 1 --></ul><!-- /mega_menu sections_3 --></li><!-- /mega_menu list column --><li class="dropdown"><!--== ListTitle ==--><a href="javascript:void0">Pages</a><ul><li><a href="about-us.html" itemprop="url"><span itemprop="name">About us</span></a></li><li><a href="services.html" itemprop="url"><span itemprop="name">Services</span></a></li><li><a href="single-service.html" itemprop="url"><span itemprop="name">Single service</span></a></li><li class="dropdown"><a href="#" itemprop="url"><span itemprop="name">Special pages</span></a><ul><li><a href="error-404.html" itemprop="url"><span itemprop="name">Error 404</span></a></li><li><a href="maintenance.html" itemprop="url"><span itemprop="name">Maintenance</span></a></li><li><a href="coming-soon.html" itemprop="url"><span itemprop="name">Coming soon</span></a></li><li><a href="faq.html" itemprop="url"><span itemprop="name">FAQ</span></a></li><li><a href="search-results.html" itemprop="url"><span itemprop="name">Search results</span></a></li></ul></li><li class="dropdown"><a href="#" itemprop="url"><span itemprop="name">Samples pages</span></a><ul><li><a href="no-sidebar.html" itemprop="url"><span itemprop="name">No sidebar</span></a></li><li><a href="right-sidebar.html" itemprop="url"><span itemprop="name">Right sidebar</span></a></li><li><a href="left-sidebar.html" itemprop="url"><span itemprop="name">Left sidebar</span></a></li><li><a href="fluid-page.html" itemprop="url"><span itemprop="name">Fluid page</span></a></li><li><a href="boxed-page.html" itemprop="url"><span itemprop="name">Boxed page</span></a></li></ul></li></ul></li><li class="dropdown"><!--== ListTitle ==--><a href="javascript:void0">Resources</a><ul><?php if ($_smarty_tpl->getVariable('showStates')->value==true){?><li class="dropdown"><a href="/g/Example-GeoCategory/" itemprop="url"><span itemprop="name">Example GeoCategory One</span></a></li><li class="dropdown"><a href="/g/Example-GeoCategory-Two/" itemprop="url"><span itemprop="name">Example GeoCategory Two</span></a></li><?php }else{ ?><li class="dropdown"><a href="/g/Example-GeoCategory/<?php echo $_smarty_tpl->getVariable('regionurlpart')->value;?>
/" itemprop="url"><span itemprop="name">Example GeoCategory One</span></a></li><li class="dropdown"><a href="/g/Example-GeoCategory-Two/<?php echo $_smarty_tpl->getVariable('regionurlpart')->value;?>
/" itemprop="url"><span itemprop="name">Example GeoCategory Two</span></a></li><?php }?></ul></li><li class="dropdown"><!--== ListTitle ==--><a href="javascript:void0">Blog</a><ul><li><a href="blog-right-sidebar.html" itemprop="url"><span itemprop="name">Blog right sidebar</span></a></li><li><a href="blog-left-sidebar.html" itemprop="url"><span itemprop="name">Blog left sidebar</span></a></li><li><a href="blog-no-sidebar.html" itemprop="url"><span itemprop="name">Blog no sidebar</span></a></li><li class="dropdown"><a href="#" itemprop="url"><span itemprop="name">Blog post</span></a><ul><li><a href="blog-post-right-sidebar.html" itemprop="url"><span itemprop="name">Blog post right sidebar</span></a></li><li><a href="blog-post-left-sidebar.html" itemprop="url"><span itemprop="name">Blog post left sidebar</span></a></li><li><a href="blog-post-no-sidebar.html" itemprop="url"><span itemprop="name">Blog post no sidebar</span></a></li></ul></li></ul></li><li class="dropdown"><!--== ListTitle ==--><a href="javascript:void0">Contact</a><ul><li><a href="contact.html" itemprop="url"><span itemprop="name">Contact 1</span></a></li><li><a href="contact-2.html" itemprop="url"><span itemprop="name">Contact 2</span></a></li></ul></li><li class="search"><a href="#"><i class="fa fa-search"></i></a><div id="search-form-container"><form id="search-form" action="#"><input id="search" type="search" name="search" placeholder="Enter keywords..." /><input id="search-submit" type="submit" value="" /></form></div></li></ul></nav><!-- /main navigation -->