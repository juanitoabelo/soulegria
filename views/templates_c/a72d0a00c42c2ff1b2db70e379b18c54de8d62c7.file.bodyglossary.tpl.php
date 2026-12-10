<?php /* Smarty version Smarty3-RC3, created on 2020-04-10 15:38:53
         compiled from "/var/www/html/canopy/views/templates/core/front/bodyglossary.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20974642595e90e76df38cd4-50990779%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a72d0a00c42c2ff1b2db70e379b18c54de8d62c7' => 
    array (
      0 => '/var/www/html/canopy/views/templates/core/front/bodyglossary.tpl',
      1 => 1583873837,
    ),
  ),
  'nocache_hash' => '20974642595e90e76df38cd4-50990779',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_substring')) include '/var/www/html/canopy/views/libs/plugins/modifier.substring.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Glossary Page", null, null);?>
<?php $_template = new Smarty_Internal_Template("custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('GlossaryPage')->value;?>
 ==--><article class="glossary"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section section-md-tall flush"><div class="container"><div class="row justify-content-center"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><?php if ($_smarty_tpl->getVariable('glossaryLetter')->value!=''){?><a class="text-dark-hover" href="/Glossary/<?php echo $_smarty_tpl->getVariable('glossaryLetter')->value;?>
"  name="glossary terms: letter <?php echo $_smarty_tpl->getVariable('glossaryLetter')->value;?>
">Glossary terms: <?php echo $_smarty_tpl->getVariable('glossaryLetter')->value;?>
</a><?php }else{ ?><a class="text-dark-hover" href="/Glossary/"  name="glossary terms">Glossary terms</a><?php }?></h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="glossary terms"><?php if ($_smarty_tpl->getVariable('glossaryLetter')->value!=''){?><span class="">Glossary terms: <?php echo $_smarty_tpl->getVariable('glossaryLetter')->value;?>
</span><?php }else{ ?><span class="">Glossary terms</span><?php }?></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /.page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col"><div class="page-content"><nav><div class="nav nav-pills nav-justified" title="glossary terms navigation" role="tablist"><a class="nav-item nav-link active" href="#tab_1" id="tab-1"data-toggle="pill" aria-controls="tab 1" aria-selected="true" role="tab">A - C</a><a class="nav-item nav-link" href="#tab_2" id="tab-2"data-toggle="pill" aria-controls="tab 2" aria-selected="false" role="tab">D - H</a><a class="nav-item nav-link" href="#tab_3" id="tab-3"data-toggle="pill" aria-controls="tab 3" aria-selected="false" role="tab">I - M</a><a class="nav-item nav-link" href="#tab_4" id="tab-4"data-toggle="pill" aria-controls="tab 4" aria-selected="false" role="tab">N - R</a><a class="nav-item nav-link" href="#tab_5" id="tab-5"data-toggle="pill" aria-controls="tab 5" aria-selected="false" role="tab">S - Z</a></div></nav><!-- Tabbed content (glossary terms) --><div class="tab-content py-40 px-20 pb-lg-0"><!-- tab pane --><div class="tab-pane fade show active" id="tab_1" aria-labelledby="tab-1" role="tabpanel"><!-- glossary terms list (A - C) --><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myGlossary'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('glossaryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGlossary']->key => $_smarty_tpl->tpl_vars['myGlossary']->value){
?><?php if ((smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='A')||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='B'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='C'){?><li class="col-12 col-sm-6 col-md-4"><a class="py-5" href="/Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- tab pane --><div class="tab-pane fade" id="tab_2" aria-labelledby="tab-2" role="tabpanel"><!-- glossary terms list (D - H) --><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myGlossary'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('glossaryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGlossary']->key => $_smarty_tpl->tpl_vars['myGlossary']->value){
?><?php if ((smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='D')||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='E'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='F'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='G'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='H'){?><li class="col-12 col-sm-6 col-md-4"><a class="py-5" href="/Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- tab pane --><div class="tab-pane fade" id="tab_3" aria-labelledby="tab-3" role="tabpanel"><!-- glossary terms list (I - M) --><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myGlossary'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('glossaryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGlossary']->key => $_smarty_tpl->tpl_vars['myGlossary']->value){
?><?php if ((smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='I')||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='J'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='K'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='L'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='M'){?><li class="col-12 col-sm-6 col-md-4"><a class="py-5" href="/Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- tab pane --><div class="tab-pane fade" id="tab_4" aria-labelledby="tab-4" role="tabpanel"><!-- glossary terms list (N - R) --><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myGlossary'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('glossaryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGlossary']->key => $_smarty_tpl->tpl_vars['myGlossary']->value){
?><?php if ((smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='N')||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='O'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='P'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='Q'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='R'){?><li class="col-12 col-sm-6 col-md-4"><a class="py-5" href="/Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --><!-- tab pane --><div class="tab-pane fade" id="tab_5" aria-labelledby="tab-5" role="tabpanel"><!-- glossary terms list (S - Z) --><ul class="row gutters-lg-half"><?php  $_smarty_tpl->tpl_vars['myGlossary'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('glossaryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGlossary']->key => $_smarty_tpl->tpl_vars['myGlossary']->value){
?><?php if ((smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='S')||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='T'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='U'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='V'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='W'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='X'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='Y'||smarty_modifier_substring($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],0,1)=='Z'){?><li class="col-12 col-sm-6 col-md-4"><a class="py-5" href="/Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'],' ','-');?>
/"><?php echo $_smarty_tpl->tpl_vars['myGlossary']->value['GlossaryWord'];?>
</a></li><!-- /.col --><?php }?><?php }} ?></ul><!-- /.row --></div><!-- /.tab-pane --></div><!-- /.tab-content --></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content column --><aside class="col-auto col-lg-w-300px"><div class=""><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_form.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></aside><!-- /.col-auto --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.glossary -->
<?php $_template = new Smarty_Internal_Template("custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>