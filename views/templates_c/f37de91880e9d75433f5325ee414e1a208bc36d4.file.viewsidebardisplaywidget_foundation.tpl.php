<?php /* Smarty version Smarty3-RC3, created on 2019-08-13 13:08:07
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_foundation.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20009769695c367738523e04-48984360%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f37de91880e9d75433f5325ee414e1a208bc36d4' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_foundation.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '20009769695c367738523e04-48984360',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesTopSecListNum')->value]['articleList'])==0){?><?php }else{ ?><!--== Top Sectionlist Widget ==--><div class="widget widget-recent-posts animated fadeInUp delay_5ms"><h6 class="widget-title" itemprop="name"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesTopSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesTopSecListNum')->value]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesTopSecListNum')->value]['name'];?>
</a></h6><div class="row"><div class="col-12"><ul id="slider_top" class="<?php if ($_smarty_tpl->getVariable('PagesTopSlider')->value!=''){?><?php echo $_smarty_tpl->getVariable('PagesTopSlider')->value;?>
<?php }else{ ?><?php }?>"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesTopSecListNum')->value][$_smarty_tpl->getVariable('PagesTopSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row"><div class="col-12 col-md-4 col-lg-12"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php if ($_smarty_tpl->getVariable('PagesTopSlider')->value!=''){?><img class="img_object_fit_widget_side lazyOwl" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /><?php }else{ ?><img class="img_object_fit_widget_side lazyload" src="/images/placeholder.svg" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /><?php }?></a><?php if ($_smarty_tpl->getVariable('articleDetails')->value['PostDate']==''){?><?php }else{ ?><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B");?>
</small></div><?php }?></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><h4><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</a></h4><p><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemDesc']),165);?>
</p></div><!-- /.col --></div><!-- /.row --><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
">Read more</a></li><?php }} ?></ul><?php if ($_smarty_tpl->getVariable('PagesTopSlider')->value!=''){?><!-- slider nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fal fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fal fa-chevron-right"></i></span></div>
      <script type="text/javascript">
				// Script for slider widget
        $(document).ready(function() {
          $("#slider_top.owl-carousel.latest-posts-slider").owlCarousel({
            singleItem: true,
            autoPlay: 5000,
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
      <?php }else{ ?><?php }?></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-recent-posts --><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesMidSecListNum')->value]['articleList'])==0){?><?php }else{ ?><!--== Middle Sectionlist Widget ==--><div class="widget widget-recent-posts wow fadeInUp"><h6 class="widget-title" itemprop="name"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesMidSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesMidSecListNum')->value]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesMidSecListNum')->value]['name'];?>
</a></h6><div class="row"><div class="col-12"><ul id="slider_mid" class="<?php if ($_smarty_tpl->getVariable('PagesMidSlider')->value!=''){?><?php echo $_smarty_tpl->getVariable('PagesMidSlider')->value;?>
<?php }else{ ?><?php }?>"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesMidSecListNum')->value][$_smarty_tpl->getVariable('PagesMidSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row"><div class="col-12 col-md-4 col-lg-12"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php if ($_smarty_tpl->getVariable('PagesMidSlider')->value!=''){?><img class="img_object_fit_widget_side lazyOwl" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /><?php }else{ ?><img class="img_object_fit_widget_side lazyload" src="/images/placeholder.svg" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /><?php }?></a><?php if ($_smarty_tpl->getVariable('articleDetails')->value['PostDate']==''){?><?php }else{ ?><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B");?>
</small></div><?php }?></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><h4><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</a></h4><p><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemDesc']),165);?>
</p></div><!-- /.col --></div><!-- /.row --><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
">Read more</a></li><?php }} ?></ul><?php if ($_smarty_tpl->getVariable('PagesMidSlider')->value!=''){?><!-- slider nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fal fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fal fa-chevron-right"></i></span></div>
      <script type="text/javascript">
				// Script for slider widget
        $(document).ready(function() {
          $("#slider_mid.owl-carousel.latest-posts-slider").owlCarousel({
            singleItem: true,
            autoPlay: 6000,
            slideSpeed: 250,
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
      <?php }else{ ?><?php }?></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-recent-posts --><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesBotSecListNum')->value]['articleList'])==0){?><?php }else{ ?><!--== Bottom Sectionlist Widget ==--><div class="widget widget-recent-posts wow fadeInUp"><h6 class="widget-title" itemprop="name"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesBotSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesBotSecListNum')->value]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesBotSecListNum')->value]['name'];?>
</a></h6><div class="row"><div class="col-12"><ul id="slider_bot" class="<?php if ($_smarty_tpl->getVariable('PagesBotSlider')->value!=''){?><?php echo $_smarty_tpl->getVariable('PagesBotSlider')->value;?>
<?php }else{ ?><?php }?>"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PagesBotSecListNum')->value][$_smarty_tpl->getVariable('PagesBotSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row"><div class="col-12 col-md-4 col-lg-12"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php if ($_smarty_tpl->getVariable('PagesBotSlider')->value!=''){?><img class="img_object_fit_widget_side lazyOwl" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /><?php }else{ ?><img class="img_object_fit_widget_side lazyload" src="/images/placeholder.svg" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /><?php }?></a><?php if ($_smarty_tpl->getVariable('articleDetails')->value['PostDate']==''){?><?php }else{ ?><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B");?>
</small></div><?php }?></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><h4><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</a></h4><p><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemDesc']),165);?>
</p></div><!-- /.col --></div><!-- /.row --><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
">Read more</a></li><?php }} ?></ul><?php if ($_smarty_tpl->getVariable('PagesBotSlider')->value!=''){?><!-- slider nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fal fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fal fa-chevron-right"></i></span></div>
      <script type="text/javascript">
				// Script for slider widget
        $(document).ready(function() {
          $("#slider_bot.owl-carousel.latest-posts-slider").owlCarousel({
            singleItem: true,
            autoPlay: 7000,
            slideSpeed: 200,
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
      <?php }else{ ?><?php }?></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-recent-posts --><?php }?>