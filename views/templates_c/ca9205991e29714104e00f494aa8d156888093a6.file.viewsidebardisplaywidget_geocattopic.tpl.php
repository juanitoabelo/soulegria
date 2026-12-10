<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:13
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_geocattopic.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6838049565c4e6480e1e1d0-95070594%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ca9205991e29714104e00f494aa8d156888093a6' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_geocattopic.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '6838049565c4e6480e1e1d0-95070594',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
?><?php if ($_smarty_tpl->getVariable('tgCount')->value>0){?><!--== Topic Group Widget (for GeoPage) ==--><div id="tg_widget" class="widget widget-recent-posts animated fadeInUp delay_5ms"><h6 class="widget-title" itemprop="name"><?php echo $_smarty_tpl->getVariable('WidgTopicGroupTitle')->value;?>
</h6><div class="row"><div class="col-12"><ul id="tg_slider" class="owl-carousel latest-posts-slider"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('tgList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row"><div class="col-12 col-md-4 col-lg-12"><a href="/SearchTopicGroup/<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['GroupName'];?>
"><img class="img_object_fit_widget_side lazyOwl" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['GroupName'];?>
" /></a></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><h4><a class="post-title" href="/SearchTopicGroup/<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['GroupName'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['GroupName'],60);?>
</a></h4><p><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myMenuItem']->value['GroupDesc'])),165);?>
</p></div><!-- /.col --></div><!-- /.row --><a class="btn-link" href="/SearchTopicGroup/<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['GroupName'];?>
">Read more</a></li><?php }} ?></ul><!--/.latest-posts-slider--><?php if ($_smarty_tpl->getVariable('tgCount')->value>1){?><!-- slider nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fal fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fal fa-chevron-right"></i></span></div><?php }?>
      <script type="text/javascript">
				// Script for slider widget
        $(document).ready(function() {
          $("#tg_slider.owl-carousel.latest-posts-slider").owlCarousel({
            singleItem: true,
            autoPlay: 5500,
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
      </div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-recent-posts --><?php }?>