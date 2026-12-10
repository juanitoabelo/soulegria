<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:16
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_article.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4505810155c38f3ec7e9b99-38251509%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ac3c9806a4c99813b63a7728bef905173fa34bd4' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_article.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '4505810155c38f3ec7e9b99-38251509',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleTopSecListNum')->value]['articleList'])==0){?><?php }else{ ?><!--== Top Sectionlist Widget ==--><div class="widget widget-recent-posts animated fadeInUp delay_5ms"><h6 class="widget-title" itemprop="name"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleTopSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleTopSecListNum')->value]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleTopSecListNum')->value]['name'];?>
</a></h6><div class="row"><div class="col-12"><ul id="slider_top" class="<?php if ($_smarty_tpl->getVariable('ArticleTopSlider')->value!=''){?><?php echo $_smarty_tpl->getVariable('ArticleTopSlider')->value;?>
<?php }else{ ?><?php }?>"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleTopSecListNum')->value][$_smarty_tpl->getVariable('ArticleTopSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row"><div class="col-12 col-md-4 col-lg-12"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php if ($_smarty_tpl->getVariable('ArticleTopSlider')->value!=''){?><img class="img_object_fit_widget_side lazyOwl" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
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
">Read more</a></li><?php }} ?></ul><?php if ($_smarty_tpl->getVariable('ArticleTopSlider')->value!=''){?><!-- slider nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fal fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fal fa-chevron-right"></i></span></div>
      <script type="text/javascript">
				// Script for slider widget
        $(document).ready(function() {
          $("#slider_top.owl-carousel.latest-posts-slider").owlCarousel({
            singleItem: true,
            autoPlay: 6000,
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
      <?php }else{ ?><?php }?></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-recent-posts --><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleMidSecListNum')->value]['articleList'])==0){?><?php }else{ ?><!--== Middle Sectionlist Widget ==--><div class="widget widget-recent-posts wow fadeInUp"><h6 class="widget-title" itemprop="name"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleMidSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleMidSecListNum')->value]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleMidSecListNum')->value]['name'];?>
</a></h6><div class="row"><div class="col-12"><ul id="slider_mid" class="<?php if ($_smarty_tpl->getVariable('ArticleMidSlider')->value!=''){?><?php echo $_smarty_tpl->getVariable('ArticleMidSlider')->value;?>
<?php }else{ ?><?php }?>"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleMidSecListNum')->value][$_smarty_tpl->getVariable('ArticleMidSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row"><div class="col-12 col-md-4 col-lg-12"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php if ($_smarty_tpl->getVariable('ArticleMidSlider')->value!=''){?><img class="img_object_fit_widget_side lazyOwl" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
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
">Read more</a></li><?php }} ?></ul><?php if ($_smarty_tpl->getVariable('ArticleMidSlider')->value!=''){?><!-- slider nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fal fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fal fa-chevron-right"></i></span></div>
      <script type="text/javascript">
				// Script for slider widget
        $(document).ready(function() {
          $("#slider_mid.owl-carousel.latest-posts-slider").owlCarousel({
            singleItem: true,
            autoPlay: 6500,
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
      <?php }else{ ?><?php }?></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-recent-posts --><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleBotSecListNum')->value]['articleList'])==0){?><?php }else{ ?><!--== Bottom Sectionlist Widget ==--><div class="widget widget-recent-posts wow fadeInUp"><h6 class="widget-title" itemprop="name"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleBotSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleBotSecListNum')->value]['name'];?>
 Feed"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleBotSecListNum')->value]['name'];?>
</a></h6><div class="row"><div class="col-12"><ul id="slider_bot" class="<?php if ($_smarty_tpl->getVariable('ArticleBotSlider')->value!=''){?><?php echo $_smarty_tpl->getVariable('ArticleBotSlider')->value;?>
<?php }else{ ?><?php }?>"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('ArticleBotSecListNum')->value][$_smarty_tpl->getVariable('ArticleBotSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row"><div class="col-12 col-md-4 col-lg-12"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php if ($_smarty_tpl->getVariable('ArticleBotSlider')->value!=''){?><img class="img_object_fit_widget_side lazyOwl" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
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
">Read more</a></li><?php }} ?></ul><?php if ($_smarty_tpl->getVariable('ArticleBotSlider')->value!=''){?><!-- slider nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fal fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fal fa-chevron-right"></i></span></div>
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