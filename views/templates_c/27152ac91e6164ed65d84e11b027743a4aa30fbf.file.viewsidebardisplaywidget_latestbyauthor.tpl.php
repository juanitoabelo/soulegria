<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:10
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_latestbyauthor.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8866536995c365981857b62-04621187%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '27152ac91e6164ed65d84e11b027743a4aa30fbf' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_latestbyauthor.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '8866536995c365981857b62-04621187',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
?><?php if (count($_smarty_tpl->getVariable('authorList')->value)==0){?><?php }else{ ?><!--== Latest by Author Widget ==--><div id="latest" class="widget widget-recent-posts animated fadeInUp delay_5ms"><h6 class="widget-title" itemprop="name"><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="Latest by <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
">Latest by <br class="shows_768" /><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</a></h6><div class="row"><div class="col-12"><ul id="latest_slider" class="owl-carousel latest-posts-slider"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('authorList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><div class="row"><div class="col-12 col-md-4 col-lg-12"><a href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><img class="img_object_fit_widget_side lazyOwl" data-src="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" /></a><?php if ($_smarty_tpl->getVariable('articleDetails')->value['PostDate']==''){?><?php }else{ ?><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],"%B");?>
</small></div><?php }?></div><!-- /.col --><div class="col-12 col-md-8 col-lg-12"><h4><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</a></h4><p><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemDesc']),165);?>
</p></div><!-- /.col --></div><!-- /.row --><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
">Read more</a></li><?php }} ?></ul><!--/.latest-posts-slider--><!-- slider nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fal fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fal fa-chevron-right"></i></span></div>
      <script type="text/javascript">
				// Script for slider widget
        $(document).ready(function() {
          $("#latest_slider.owl-carousel.latest-posts-slider").owlCarousel({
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