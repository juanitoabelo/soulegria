<?php /* Smarty version Smarty3-RC3, created on 2018-03-28 09:58:12
         compiled from "/var/www/html/canopy/views/templates//core/front/templatesamp/bodyauthor.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12867191095abbbb9422ee49-13983882%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e08501277cfe8d63ab36061b36bb38915ee1cfdf' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/templatesamp/bodyauthor.tpl',
      1 => 1522252676,
    ),
  ),
  'nocache_hash' => '12867191095abbbb9422ee49-13983882',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><?php $_template = new Smarty_Internal_Template("header_amp.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--=== BEGIN AUTHOR PAGE ===--><main class="container" id="author"><!-- Begin Article --><article class="content author"><!-- Page Header --><div class="half-bottom"><h1 class="news-post-title">About <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</h1><amp-img class="responsive-img mgb15" src="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['ImageURL'];?>
" width="100" height="100" layout="responsive" alt="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
"></amp-img><em class="news-post-info">View <a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/<?php echo $_smarty_tpl->getVariable('AMPLink')->value;?>
"><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
's Articles</a></em><div class="footer-socials"><?php if ($_smarty_tpl->getVariable('authorDetails')->value['FacebookURL']!=''){?><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FacebookURL'];?>
" class="facebook-bg" rel="nofollow" target="_blank"><i class="fa fa-facebook"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL']!=''){?><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'];?>
" class="twitter-bg" rel="nofollow" target="_blank"><i class="fa fa-twitter"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('authorDetails')->value['GPlusURL']!=''){?><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['GPlusURL'];?>
" class="google-bg" rel="nofollow" target="_blank"><i class="fa fa-google-plus"></i></a><?php }?></div><div class="clear"></div></div><!-- /page header --><div class="decoration decoration-margins"></div><!-- Page Content --><section class="content"><div><?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorBio'];?>
</div></section><!--=== Author Page Structured Data Markup ===-->
        <script type="application/ld+json">
          {"@context":"https://schema.org",
            "@type":"ProfilePage",
            "mainEntityOfPage":"<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
/<?php echo $_smarty_tpl->getVariable('AMPLink')->value;?>
",
            "headline":"About <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
",
            "description":"<?php echo smarty_modifier_truncate(smarty_modifier_strip_tags($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio']),100);?>
",
            "image": {
              "@type":"ImageObject",
              "url":"<?php echo $_smarty_tpl->getVariable('authorDetails')->value['ImageURL'];?>
"
            },
            "about": {
              "@type":"Person",
              "name":"<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
",
              "url":"<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
/<?php echo $_smarty_tpl->getVariable('AMPLink')->value;?>
",
              "sameAs": [
                <?php if ($_smarty_tpl->getVariable('authorDetails')->value['FacebookURL']!=''){?>
                "<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FacebookURL'];?>
",<?php }else{ ?><?php }?>
                <?php if ($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL']!=''){?>
                "<?php echo $_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'];?>
",<?php }else{ ?><?php }?>
                <?php if ($_smarty_tpl->getVariable('authorDetails')->value['GPlusURL']!=''){?>
                "<?php echo $_smarty_tpl->getVariable('authorDetails')->value['GPlusURL'];?>
"<?php }else{ ?><?php }?>
              ]
            }
          }
        </script>
        <!-- /markup --></article><!-- /article --><div class="decoration decoration-margins"></div><!-- Article/Post Widgets --><aside class="content" itemscope="" itemtype="https://schema.org/WPSideBar"><div class="content"><?php $_template = new Smarty_Internal_Template('viewsidebarmorebyauthor.tpl', $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div class="decoration decoration-margins"></div><div class="content"><?php $_template = new Smarty_Internal_Template('viewsidebaressentialreads.tpl', $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></aside><!-- /article/post widgets --></main><!-- /author page -->
<?php $_template = new Smarty_Internal_Template("footer_amp.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>