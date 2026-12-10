<?php /* Smarty version Smarty3-RC3, created on 2021-03-08 07:22:08
         compiled from "/srv/www/soulegria/views/templates/custom/front/bodythanks.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19849622676046331002da22-61486178%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1236e5bdf7669466f136a8a8a39198c91dbe05c4' => 
    array (
      0 => '/srv/www/soulegria/views/templates/custom/front/bodythanks.tpl',
      1 => 1608605628,
    ),
  ),
  'nocache_hash' => '19849622676046331002da22-61486178',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin Thanks Page ==--><article class="thanks"><div class="container-fluid position-relative h-above-fold px-0"><!-- Page Content --><div id="page-content" class="container"><div class="row h-above-fold justify-content-center"><!-- Page content column --><section class="col-12 col-md-11 col-lg-9 col-xl-8 align-self-center mt-md-n20"><div class="p-30 p-md-40 p-lg-50 bg-light text-center shadow"><h1 class="h4 mb-10 font-600 italic">Your submission was successful!</h1><h4 class="h6 font-500">Thanks for your interest <?php echo $_smarty_tpl->getVariable('leadFirstName')->value;?>
.</h4><p class="mb-10 font-body-1 border-after border-gray-after">One of our representatives will get back to you shortly.</p><p class="mt-25 mb-40">If you would like to provide more information to us, please continue to our "Pre-Application" below..</p><button class="btn btn-outline-primary mr-25" title="Go back to previous page" onclick="goBack()">Go Back</button><a class="btn btn-success" href="/preapp/&LeadID=<?php echo $_smarty_tpl->getVariable('leadID')->value;?>
" title="Go to Pre-Application page">Pre-Application</a></div></section><!-- /.col --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.four-o-four -->
<?php $_template = new Smarty_Internal_Template("custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>