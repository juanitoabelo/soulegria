<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:16
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_sections.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15370610865c411ba341b5e7-96838101%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '71090f3a23979785ab48b5918c88d759b11fa496' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_sections.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '15370610865c411ba341b5e7-96838101',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!--== Category/Sections Widget ==--><div class="widget widget-categories animated fadeInUp delay_5ms"><h6 class="widget-title" itemprop="name">Article Categories</h6><div class="row"><div class="col-12"><ul><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[1]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[1]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[1]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[2]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[2]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[2]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[3]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[3]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[3]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[4]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[4]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[4]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[5]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[6]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[6]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[6]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[7]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[7]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[7]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[8]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[8]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[8]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[9]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[9]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[9]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[10]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[10]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[10]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[11]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[11]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[11]['name'];?>
</a></li><?php }?><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[12]['articleList'])==0){?><?php }else{ ?><li><a href="Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[12]['url'];?>
/"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[12]['name'];?>
</a></li><?php }?></ul></div><!-- /.col --></div><!-- /.row --></div><!-- /.widget-categories -->