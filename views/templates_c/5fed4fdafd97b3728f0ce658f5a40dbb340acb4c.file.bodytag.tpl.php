<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:38:08
         compiled from "/var/www/html/soulegria/views/templates//core/front/bodytag.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1985730574652c0760676784-43049149%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5fed4fdafd97b3728f0ce658f5a40dbb340acb4c' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/front/bodytag.tpl',
      1 => 1696912481,
    ),
  ),
  'nocache_hash' => '1985730574652c0760676784-43049149',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_upper')) include '/var/www/html/soulegria/views/libs/plugins/modifier.upper.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Tag Page", null, null);?>
<?php $_template = new Smarty_Internal_Template("custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('FeedPage')->value;?>
 ==--><article class="feed"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section section-md-tall flush"><div class="container"><div class="row justify-content-center"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><a class="text-dark-hover" href="/Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"  name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 link">Posts Tagged <br class="d-md-none" /><?php if ($_smarty_tpl->getVariable('pageTitle')->value=='Seo'){?>"<?php echo smarty_modifier_upper($_smarty_tpl->getVariable('pageTitle')->value);?>
"<?php }else{ ?>"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"<?php }?></a></h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
<?php if ($_smarty_tpl->getVariable('prevPage')->value>=1){?> (<?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
)<?php }?>"><span class="d-sm-none"><?php if ($_smarty_tpl->getVariable('prevPage')->value>=1){?><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,27,'..',true);?>
 (<?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
)<?php }else{ ?><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,30,'..',true);?>
<?php }?></span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
<?php if ($_smarty_tpl->getVariable('prevPage')->value>=1){?> (<?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
)<?php }?></span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /.page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col-12"><div class="page-content"><!-- Begin tag feed widgets --><div class="card-deck widget-1 flex-column flex-md-row"><?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['myFeed']->total=($_from instanceof Traversable)?iterator_count($_from):count($_from);
 $_smarty_tpl->tpl_vars['myFeed']->iteration=0;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
 $_smarty_tpl->tpl_vars['myFeed']->iteration++;
?><?php $_template = new Smarty_Internal_Template("custom/front/view_foreach_feed_assigned_variables.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><div class="card<?php if (($_smarty_tpl->tpl_vars['myFeed']->total==2)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==1||$_smarty_tpl->tpl_vars['myFeed']->iteration==2)){?> first-two<?php }?><?php if (($_smarty_tpl->tpl_vars['myFeed']->total==5)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==4||$_smarty_tpl->tpl_vars['myFeed']->iteration==5)){?> last-two<?php }?><?php if (($_smarty_tpl->tpl_vars['myFeed']->total==8)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==7||$_smarty_tpl->tpl_vars['myFeed']->iteration==8)){?> last-two<?php }?>"><!-- image --><a class="position-relative d-block" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px h-lg-250px h-xl-200px<?php if (($_smarty_tpl->tpl_vars['myFeed']->total==2)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==1||$_smarty_tpl->tpl_vars['myFeed']->iteration==2)){?> h-xl-300px<?php }?><?php if (($_smarty_tpl->tpl_vars['myFeed']->total==5)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==4||$_smarty_tpl->tpl_vars['myFeed']->iteration==5)){?> h-xl-300px<?php }?><?php if (($_smarty_tpl->tpl_vars['myFeed']->total==8)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==7||$_smarty_tpl->tpl_vars['myFeed']->iteration==8)){?> h-xl-300px<?php }?>" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('postItemImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /><!-- date --><div class="date rounded-3 rounded-bottom-0 rounded-top-left-0 bg-white"><span class="day text-gray-t1"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%d');?>
</span><span class="month text-gray-t1"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%B');?>
</span></div></a><!-- card body --><div class="card-body"><h6 class="card-title mb-8 font-heading-md--13 font-heading-lg--12"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('postItemTitle')->value,50);?>
</a></h6><div class="card-author"><p class="italic text-muted">By <a href="<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
" name="author page link"><?php echo $_smarty_tpl->getVariable('authorName')->value;?>
</a></p></div><p class="card-text font-body-md--2 font-body-lg-0"><?php echo smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('postItemDescription')->value),160);?>
</p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.card --><?php }} ?></div><!-- /.card-deck --><!-- Pagination --><?php $_template = new Smarty_Internal_Template("custom/front/view_page_feed_pagination.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- /.page-content --></section><!-- /.col --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.feed -->
<?php $_template = new Smarty_Internal_Template("custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>