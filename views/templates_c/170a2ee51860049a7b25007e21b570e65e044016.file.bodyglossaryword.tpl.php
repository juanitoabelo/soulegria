<?php /* Smarty version Smarty3-RC3, created on 2020-03-23 22:10:56
         compiled from "/var/www/html/canopy/views/templates/core/front/bodyglossaryword.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12005446085e798850baf909-06937548%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '170a2ee51860049a7b25007e21b570e65e044016' => 
    array (
      0 => '/var/www/html/canopy/views/templates/core/front/bodyglossaryword.tpl',
      1 => 1583873838,
    ),
  ),
  'nocache_hash' => '12005446085e798850baf909-06937548',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Glossary Term - ".($_smarty_tpl->getVariable('wordDetail')->value['GlossaryWord']), null, null);?>
<?php $_template = new Smarty_Internal_Template("custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('GlossaryPage')->value;?>
 ==--><article class="glossary"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section section-md-tall flush"><div class="container"><div class="row justify-content-center"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><a class="text-dark-hover" href="/Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('wordDetail')->value['GlossaryWord'],' ','-');?>
/"  name="glossary term: <?php echo $_smarty_tpl->getVariable('wordDetail')->value['GlossaryWord'];?>
">Glossary term: <?php echo $_smarty_tpl->getVariable('wordDetail')->value['GlossaryWord'];?>
</a></h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item"><a href="/Glossary/"  name="glossary page link">Glossary</a></li><li class="breadcrumb-item active" aria-current="page" name="glossary term: <?php echo $_smarty_tpl->getVariable('wordDetail')->value['GlossaryWord'];?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('wordDetail')->value['GlossaryWord'],20,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('wordDetail')->value['GlossaryWord'];?>
</span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /.page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col"><div class="page-content"><!-- content from editor --><div class="clearfix"><h5 class="glossary-term"><?php echo $_smarty_tpl->getVariable('wordDetail')->value['GlossaryWord'];?>
</h5><div class="glossary-def mb-40"><?php echo $_smarty_tpl->getVariable('wordDetail')->value['GlossaryDef'];?>
</div><div class=""><p class="">Go back to main <a class="btn-link" href="/Glossary/" title="Glossary page">GLOSSARY</a> page.</p></div></div></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content column --><aside class="col-auto col-lg-w-300px"><div class=""><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_form.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></aside><!-- /.col-auto --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.glossary -->
<?php $_template = new Smarty_Internal_Template("custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>