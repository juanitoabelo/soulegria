<?php /* Smarty version Smarty3-RC3, created on 2019-12-16 12:51:41
         compiled from "/var/www/html/canopy/views/templates//core/front/bodyfeed.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6596326625df7e04d495934-43920587%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '006ed428a7a1abea744ed49188763bffcddca14c' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodyfeed.tpl',
      1 => 1576525897,
    ),
  ),
  'nocache_hash' => '6596326625df7e04d495934-43920587',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_function_math')) include '/var/www/html/canopy/views/libs/plugins/function.math.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Feed page", null, null);?>
<?php $_smarty_tpl->tpl_vars["currentID"] = new Smarty_variable($_smarty_tpl->getVariable('feedDetails')->value['FeedID'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('feedDetails')->value['FeedName'], null, null);?>
<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('feedDetails')->value['DomainKey'], null, null);?>
<?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('FeedPage')->value;?>
 ==--><article class="feed"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section section-md-tall flush"><div class="container"><div class="row justify-content-center"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><a class="text-dark-hover" href="/Feed/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"  name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 link"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 <br class="d-md-none" />Post Listings</a></h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /.page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col-12"><div class="page-content"><!-- Begin feed widgets --><div class="card-deck widget-1 flex-column flex-md-row"><?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['myFeed']->total=($_from instanceof Traversable)?iterator_count($_from):count($_from);
 $_smarty_tpl->tpl_vars['myFeed']->iteration=0;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
 $_smarty_tpl->tpl_vars['myFeed']->iteration++;
 $_smarty_tpl->tpl_vars['myFeed']->last = $_smarty_tpl->tpl_vars['myFeed']->iteration === $_smarty_tpl->tpl_vars['myFeed']->total;
?><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'], null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['FeedImage'],$_tmp1), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['FeedThumb'],$_tmp2), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['CreatedDate'];?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDate"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['FeedItem']['PostDate'],$_tmp3), null, null);?><?php ob_start();?><?php echo smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myFeed']->value['FeedItemDesc'],false);?>
<?php $_tmp4=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDescription"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['FeedItem']['MetaDesc'],$_tmp4), null, null);?><?php $_smarty_tpl->tpl_vars["authorName"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['AuthorName'],'Admin user'), null, null);?><?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['AuthorURL'],'javascript:void(0)'), null, null);?><div class="card<?php if (($_smarty_tpl->tpl_vars['myFeed']->total==2)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==1||$_smarty_tpl->tpl_vars['myFeed']->iteration==2)){?> first-two<?php }?><?php if (($_smarty_tpl->tpl_vars['myFeed']->total==5)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==4||$_smarty_tpl->tpl_vars['myFeed']->iteration==5)){?> last-two<?php }?><?php if (($_smarty_tpl->tpl_vars['myFeed']->total==8)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==7||$_smarty_tpl->tpl_vars['myFeed']->iteration==8)){?> last-two<?php }?>"><!-- image --><a class="position-relative d-block" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px h-lg-250px h-xl-200px<?php if (($_smarty_tpl->tpl_vars['myFeed']->total==2)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==1||$_smarty_tpl->tpl_vars['myFeed']->iteration==2)){?> h-xl-300px<?php }?><?php if (($_smarty_tpl->tpl_vars['myFeed']->total==5)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==4||$_smarty_tpl->tpl_vars['myFeed']->iteration==5)){?> h-xl-300px<?php }?><?php if (($_smarty_tpl->tpl_vars['myFeed']->total==8)&&($_smarty_tpl->tpl_vars['myFeed']->iteration==7||$_smarty_tpl->tpl_vars['myFeed']->iteration==8)){?> h-xl-300px<?php }?>" src="<?php echo $_smarty_tpl->getVariable('postItemThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('postItemImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /><!-- date --><div class="date rounded-3 rounded-bottom-0 rounded-top-left-0 bg-white"><span class="day text-gray-t1"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%d');?>
</span><span class="month text-gray-t1"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%B');?>
</span></div></a><!-- card body --><div class="card-body"><div class="card-author"><p class="mb-10 italic text-muted">By <a href="<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
" name="author page link"><?php echo $_smarty_tpl->getVariable('authorName')->value;?>
</a></p></div><h6 class="card-title font-md-17 font-lg-18"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('postItemTitle')->value,50);?>
</a></h6><p class="card-text font-md-14 font-lg-16"><?php echo smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('postItemDescription')->value),160);?>
</p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" name="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.card --><?php }} ?></div><!-- /.card-deck --><!-- Pagination --><?php $_template = new Smarty_Internal_Template("/custom/front/view_page_feed_pagination.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- /.page-content --></section><!-- /.col --></div><!-- /.row --></div><!-- /#page-content.container --><!-- Feed SubNavigation --><div id="feed-nav" class="container section mt-0 pt-0"><div class="row"><nav class="col-12 offset-xl-3 col-xl-6"><h3 class="h6 mt-0 mb-15 font-600 text-xl-center">View other blog categories</h3><ul class="li-none arrow-list mb-0 border border-left-0 rounded-right p-20"><?php  $_smarty_tpl->tpl_vars['feedSubnav'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['feedSubnav']->total=($_from instanceof Traversable)?iterator_count($_from):count($_from);
 $_smarty_tpl->tpl_vars['feedSubnav']->iteration=0;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['feedSubnav']->key => $_smarty_tpl->tpl_vars['feedSubnav']->value){
 $_smarty_tpl->tpl_vars['feedSubnav']->iteration++;
 $_smarty_tpl->tpl_vars['feedSubnav']->last = $_smarty_tpl->tpl_vars['feedSubnav']->iteration === $_smarty_tpl->tpl_vars['feedSubnav']->total;
?><?php if ($_smarty_tpl->tpl_vars['feedSubnav']->value['id']!=3){?><li class="<?php if ($_smarty_tpl->tpl_vars['feedSubnav']->last){?><?php }else{ ?>mb-5 border-bottom pb-5<?php }?> text-gray-before"><a class="text-capitalize <?php if ($_smarty_tpl->tpl_vars['feedSubnav']->value['id']==$_smarty_tpl->getVariable('currentID')->value){?>text-dark<?php }else{ ?>hover-arrow  text-blue<?php }?> text-dark-hover" href="<?php if ($_smarty_tpl->tpl_vars['feedSubnav']->value['id']==$_smarty_tpl->getVariable('currentID')->value){?>javascript:void(0)<?php }else{ ?>/Feed/<?php echo $_smarty_tpl->tpl_vars['feedSubnav']->value['url'];?>
/<?php }?>"><?php echo $_smarty_tpl->tpl_vars['feedSubnav']->value['name'];?>
</a></li><?php }?><?php }} ?></ul></nav><!-- /.col --></div><!-- /.row --></div><!-- /.container --></div><!-- /.container-fluid --></article><!-- /.feed -->
<script type="application/ld+json">
	// Feed structured data markup
	{
		"@context":"https://schema.org",
		"@graph":[
			{
				"@type":"WebSite",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
",
				"name":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
",
				"publisher":{
					"@type":"Organization",
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#publisher",
					"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
",
					"name":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
",
					"logo": {
						"@type":"ImageObject",
						"url":"<?php echo $_smarty_tpl->getVariable('Logo')->value;?>
"
					}
				}
			},
			{
				"@type":"Blog",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/#webpage",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
				"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
",
				"isPartOf":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				},
				"blogPost": [
					<?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['myFeed']->total=($_from instanceof Traversable)?iterator_count($_from):count($_from);
 $_smarty_tpl->tpl_vars['myFeed']->iteration=0;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
 $_smarty_tpl->tpl_vars['myFeed']->iteration++;
 $_smarty_tpl->tpl_vars['myFeed']->last = $_smarty_tpl->tpl_vars['myFeed']->iteration === $_smarty_tpl->tpl_vars['myFeed']->total;
?>
					{
						"@type":"BlogPosting",
						"headline":"<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'];?>
",
						"url":"<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'];?>
",
						"mainEntityOfPage":"<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'];?>
",
						"image":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedImage'];?>
",
						"datePublished":"<?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['CreatedDate'];?>
<?php $_tmp5=ob_get_clean();?><?php echo smarty_modifier_date_format(smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['FeedItem']['PostDate'],$_tmp5),'%Y-%m-%d');?>
",
						"dateModified":"<?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['CreatedDate'];?>
<?php $_tmp6=ob_get_clean();?><?php if (smarty_modifier_date_format(smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['FeedItem']['PostDate'],$_tmp6),'%Y-%m-%d')==smarty_modifier_date_format(time(),'%Y-%m-%d')){?><?php echo smarty_modifier_date_format(time(),'%Y-%m-%d');?>
<?php }else{ ?><?php echo smarty_modifier_date_format(time(),'%Y');?>
-<?php if (smarty_modifier_date_format(time(),'%d')=='01'){?><?php echo smarty_function_math(array('equation'=>'m - a','m'=>smarty_modifier_date_format(time(),'%m'),'a'=>1),$_smarty_tpl->smarty,$_smarty_tpl);?>
<?php }else{ ?><?php echo smarty_modifier_date_format(time(),'%m');?>
<?php }?>-<?php if (smarty_modifier_date_format(time(),'%d')=='01'){?>30<?php }else{ ?><?php echo smarty_function_math(array('equation'=>'d - a','d'=>smarty_modifier_date_format(time(),'%d'),'a'=>1),$_smarty_tpl->smarty,$_smarty_tpl);?>
<?php }?><?php }?>",
						"publisher": {
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#publisher"
						},
						"author": {
							"@type":"Person",
							"name":"<?php echo $_smarty_tpl->getVariable('authorName')->value;?>
",
							"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
"
						}
					}<?php if ($_smarty_tpl->tpl_vars['myFeed']->last){?><?php }else{ ?>,<?php }?>
					<?php }} ?>
				]
			}
		]
	}
</script>

<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>