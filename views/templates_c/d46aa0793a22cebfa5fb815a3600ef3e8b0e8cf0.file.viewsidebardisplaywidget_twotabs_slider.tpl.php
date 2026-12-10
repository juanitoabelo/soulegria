<?php /* Smarty version Smarty3-RC3, created on 2019-01-11 16:40:43
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_twotabs_slider.tpl" */ ?>
<?php /*%%SmartyHeaderCode:17186733605c39297b31efd8-63391015%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd46aa0793a22cebfa5fb815a3600ef3e8b0e8cf0' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_twotabs_slider.tpl',
      1 => 1547187116,
    ),
  ),
  'nocache_hash' => '17186733605c39297b31efd8-63391015',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><div class="clearboth"></div><!-- Two Tabs Widget --><div class="widget tabs style-2"><!-- Tabs Navigation --><ul class="nav nav-tabs"><li class="nav-item"><a class="nav-link active" id="left" href="#tab-1-1" data-toggle="tab"><?php echo smarty_modifier_wordwrap($_smarty_tpl->getVariable('sectionLists')->value[00]['name'],12,'<br />');?>
</a></li><li class="nav-item"><a class="nav-link" id="right" href="#tab-1-2" data-toggle="tab"><?php echo smarty_modifier_wordwrap($_smarty_tpl->getVariable('sectionLists')->value[00]['name'],12,'<br />');?>
</a></li></ul><!-- Widget Tab Content --><div class="tab-content"><!-- Widget #1 Tab Pane========================================--><div class="tab-pane fade show active" id="tab-1-1"><div class="row"><div class="col-12 col-lg-12"><!-- WIDGET #1--><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[00]['articleList'])==0){?><?php }else{ ?><div class="widget widget-recent-posts animated fadeInUp delay_5ms"><h5 class="widget-title" itemprop="name"><!-- SectionName --><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[00]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[00]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[00]['name'];?>
</a></h5><!-- Slider Box --><ul id="slider_nav1" class="owl-carousel latest-posts-slider"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[00]['articleListRandomThree']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li class=""><div class="row"><div class="col-12 col-md-4 col-lg-12"><a class="" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><img data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" class="img_object_fit_widget_side lazyOwl" /></a><?php if ($_smarty_tpl->getVariable('articleDetails')->value['PostDate']==''){?><?php }else{ ?><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B");?>
</small></div><?php }?></div><!-- /col 4 --><div class="col-12 col-md-8 col-lg-12"><h4 class=""><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</a></h4><p class=""><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemDesc']),165);?>
</p></div><!-- /col 8 --></div><!-- /row --><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
">Read more</a></li><?php }} ?></ul><!-- Post Nav Slider --><div class="latest-posts-slider-navigation"><span class="prev">Prev</span><span class="next">Next</span></div>
						<script type="text/javascript">
							// Script for slider widget
							$(document).ready(function() {
								$("#slider_nav1.owl-carousel.latest-posts-slider").owlCarousel({
									singleItem: true,
									autoPlay: 5500,
									slideSpeed: 300,
									stopOnHover: true,
									lazyLoad: true,
									mouseDrag: true,
									touchDrag: true,
									navigation: false,
									navigationText: false,
									pagination: false,
									paginationNumbers: false,
									transitionStyle: false
								});
							});
						</script>
						</div><!-- /widget --><?php }?></div><!-- /col --></div><!-- /row --></div><!-- /widget #1 tab pane --><!-- Widget #2 Tab Pane=================================--><div class="tab-pane fade" id="tab-1-2"><div class="row"><div class="col-12"><!-- WIDGET #2 --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[00]['articleList'])==0){?><?php }else{ ?><div class="widget widget-recent-posts animated fadeInUp delay_5ms"><h5 class="widget-title" itemprop="name"><!-- SectionName --><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[00]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[00]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[00]['name'];?>
</a></h5><!-- Slider Box --><ul id="slider_nav2" class="owl-carousel latest-posts-slider"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[00]['articleListRandomThree']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li class=""><div class="row"><div class="col-12 col-md-4 col-lg-12"><a class="" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><img data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" class="img_object_fit_widget_side lazyOwl" /></a><?php if ($_smarty_tpl->getVariable('articleDetails')->value['PostDate']==''){?><?php }else{ ?><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B");?>
</small></div><?php }?></div><!-- /col 4 --><div class="col-12 col-md-8 col-lg-12"><h4 class=""><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</a></h4><p class=""><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemDesc']),165);?>
</p></div><!-- /col 8 --></div><!-- /row --><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
">Read more</a></li><?php }} ?></ul><!-- Post Nav Slider --><div class="latest-posts-slider-navigation"><span class="prev">Prev</span><span class="next">Next</span></div>
						<script type="text/javascript">
							// Script for slider widget
							$(document).ready(function() {
								$("#slider_nav2.owl-carousel.latest-posts-slider").owlCarousel({
									singleItem: true,
									autoPlay: 5000,
									slideSpeed: 350,
									stopOnHover: true,
									lazyLoad: true,
									mouseDrag: true,
									touchDrag: true,
									navigation: false,
									navigationText: false,
									pagination: false,
									paginationNumbers: false,
									transitionStyle: false
								});
							});
						</script>
						</div><!-- /widget --><?php }?></div><!-- /col --></div><!-- /row --></div><!-- /widget #2 tab pane --></div><!-- /widget tab content --></div><!-- /widget nav tabs -->