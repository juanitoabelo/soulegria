<?php /* Smarty version Smarty3-RC3, created on 2020-03-21 03:58:27
         compiled from "/var/www/html/canopy/views/templates//core/front/bodysearchlandingpage.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11729377075e75e543a7d792-35512614%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6a17c4b30ad3b9acd4613682be90f73833e1dddf' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodysearchlandingpage.tpl',
      1 => 1583874834,
    ),
  ),
  'nocache_hash' => '11729377075e75e543a7d792-35512614',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('ListingPageFree')->value, null, null);?>
<?php $_template = new Smarty_Internal_Template("custom/front/headerlisting.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('ListingPageFree')->value;?>
 ==--><section id="" class="container-fluid px-0"><div class="row justify-content-center"><div class="col-12 align-self-center"><!-- breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center mb-0"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('listingTitle')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
</span></li></ol></nav></div><!-- /.col --></div><!-- /.row --></section><!-- /.container --><!--== <?php echo $_smarty_tpl->getVariable('ListingPageFree')->value;?>
 ==--><article id="listing_free" class="section container-fluid px-0"><div class="row"><div class="col-12"><!-- header/title --><div class="border-bottom border-gray-t5 shadow-sm"><div class="container"><h1 class="mb-0"><a class="" href="<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
"><span class="d-block h2 mb-8"><?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
</span><span class="d-block h6 mb-10 font-600 text-muted"><?php echo $_smarty_tpl->getVariable('listingCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('listingState')->value;?>
</span></a></h1></div><!-- /.container --></div><!-- /header/title --><div class="container"><div class="row gutters-md-0 shadow-sm"><!-- listing logo --><div class="col-12 col-md-4-half col-xl-4"><img class="lazyload cover-full h-auto h-md-250px h-lg-350px h-xl-375px border border-gray-t5 border-top-0 border-md-right-0" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('listingLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
 logo" /></div><!-- /.col --><!-- listing map --><div class="col-12 col-md-7-half col-xl-8"><div class="embed-responsive embed-responsive-16by9 h-md-250px h-lg-350px h-xl-375px border border-gray-t5 border-top-0"><iframe class="lazyload embed-responsive-item" data-src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA43LRXJGfjngm9v9uqZAo9LwnhbI3Hbrk&q=<?php echo $_smarty_tpl->getVariable('listingAddress')->value;?>
" allowfullscreen></iframe></div><!-- /.embed-responsive --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><!-- request more info --><div class="mt-40 py-20 bg-secondary shadow-sm"><div class="container"><a class="d-block font-body-4 font-700 text-center text-white text-dark-hover" href="#moreInfoModal" data-toggle="modal"><span class="">Request <span class="font-800">More Info</span> About</span> <br class="" /><span class="italic"><?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
</span></a></div><!-- /.container --></div><!-- /header/title --><!-- Is this your listing? --><div class="container mt-40"><a class="d-block font-600 italic text-center text-primary-s1 text-dark-hover" href="#upgradeModal" data-toggle="modal"><span class="font-body-6 font-700">Is this your listing?</span> <br class="" /><span class="font-body-2">Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</span> <br class="" /><span class="font-body-2">to UPGRADE your listing today!</span></a></div><!-- /.container --></div><!-- /.col --></div><!-- /.row --></article><!-- /.container-fluid -->
<?php $_template = new Smarty_Internal_Template("custom/front/footerlisting.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>