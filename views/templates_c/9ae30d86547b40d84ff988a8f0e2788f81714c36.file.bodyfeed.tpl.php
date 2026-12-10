<?php /* Smarty version Smarty3-RC3, created on 2019-04-15 14:53:56
         compiled from "/var/www/html/cdp/views/templates//core/front/bodyfeed.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19100567635cb4ef641cf049-46024768%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9ae30d86547b40d84ff988a8f0e2788f81714c36' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/front/bodyfeed.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '19100567635cb4ef641cf049-46024768',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/cdp/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/cdp/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/cdp/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/cdp/views/libs/plugins/modifier.strip_tags.php';
?><?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php echo $_smarty_tpl->getVariable('FeedPage')->value;?>
<main id="page-content" class="feed"><!-- Page Header --><div id="page-header" class="feed parallax lazyBack" style="background-image:url(<?php if ($_smarty_tpl->getVariable('HeaderImgFeed')->value!=''){?><?php echo $_smarty_tpl->getVariable('HeaderImgFeed')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('HeaderImgAll')->value;?>
<?php }?>)"><div class="full-section-overlay-color animated fadeInOpaque5 duration_1_5"></div><div class="container"><div class="row"><div class="col-12 animated fadeInUp delay_5ms duration_1_5"><h1><a href="/Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
"><?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
 Post Listings</a></h1></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></div><!-- /page header --><!-- Feed Page Subnav --><section id="feed_subnav" class="container-fluid bg-tertiary px-0"><div class="container section_short mgt0 mgb0"><div class="row no-gutters"><div class="col-12 wrap"><?php $_smarty_tpl->tpl_vars['currentID'] = new Smarty_variable($_smarty_tpl->getVariable('feedDetails')->value['FeedID'], null, null);?><?php  $_smarty_tpl->tpl_vars['feedSubnav'] = new Smarty_Variable;
 $_from = array_slice($_smarty_tpl->getVariable('sectionLists')->value,0,6); if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['feedSubnav']->key => $_smarty_tpl->tpl_vars['feedSubnav']->value){
?><div class="col-12 col-md align-self-center text-center nav_item"><a class="fntwgt7 texttrans-u<?php if ($_smarty_tpl->tpl_vars['feedSubnav']->value['id']==$_smarty_tpl->getVariable('currentID')->value){?> active<?php }?>"href="/Feed/<?php echo $_smarty_tpl->tpl_vars['feedSubnav']->value['url'];?>
/" title="<?php echo $_smarty_tpl->tpl_vars['feedSubnav']->value['name'];?>
"><?php echo $_smarty_tpl->tpl_vars['feedSubnav']->value['name'];?>
</a></div><!-- /.col --><?php }} ?></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /.container-fluid --><!--== Page Container ==--><div id="page_article_widget" class="container"><div class="row no-gutters"><div class="col-12"><!-- begin feedlist --><div class="feedlist_wrap"><div class="row"><?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['myFeed']->total=($_from instanceof Traversable)?iterator_count($_from):count($_from);
 $_smarty_tpl->tpl_vars['myFeed']->iteration=0;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
 $_smarty_tpl->tpl_vars['myFeed']->iteration++;
 $_smarty_tpl->tpl_vars['myFeed']->last = $_smarty_tpl->tpl_vars['myFeed']->iteration === $_smarty_tpl->tpl_vars['myFeed']->total;
?><div class="col-12 col-md-4"><div class="blog-article widget"><!-- img thumbnail/date --><div class="blog-article-thumbnail"><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'];?>
"><img class="lazyload" data-src="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'];?>
" /></a><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myFeed']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myFeed']->value['CreatedDate'],"%B");?>
</small></div></div><!-- article details --><div class="blog-article-details"><h4><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'];?>
"><span class="hides_768"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle']),60);?>
</span><span class="show_768"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle']),48);?>
</span><span class="shows_992"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle']),60);?>
</span></a></h4><?php if ($_smarty_tpl->tpl_vars['myFeed']->value['AuthorName']!=''){?><h6>By <a href="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['AuthorURL'];?>
"><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['AuthorName'];?>
</a></h6><?php }else{ ?><?php }?><p class="hides_576"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myFeed']->value['FeedItemDesc'])),250);?>
</p><p class="shows_576"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myFeed']->value['FeedItemDesc'])),290);?>
</p><a href="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'];?>
">Read More</a></div><!-- /.blog-article-details --></div><!-- /.blog-article --></div><!-- /.col 4 --><?php }} ?></div><!-- /.row --></div><!-- /end feedlist --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><!-- pagination nav buttons --><div class='pagInation'><!--pg 1 - no next pg--><?php if ($_smarty_tpl->getVariable('prevPage')->value<1){?><?php if ($_smarty_tpl->getVariable('hasNext')->value==0){?><?php }?><!--pg 1 - has next pg--><?php if ($_smarty_tpl->getVariable('hasNext')->value==1){?><span class='pageIndicator btn mgr10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><a class='pageOther btn' href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/'>Next Page<i class='fal fa-chevron-right' aria-hidden='true'></i></a><?php }?><?php }?><!--pg 2 - no next pg--><?php if ($_smarty_tpl->getVariable('prevPage')->value==1){?><?php if ($_smarty_tpl->getVariable('hasNext')->value==0){?><a class='pageOther btn' href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/'><i class='fal fa-chevron-left' aria-hidden='true'></i> Previous Page</a><span class='pageIndicator btn mgl10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><?php }?><!--pg 2 - has next pg--><?php if ($_smarty_tpl->getVariable('hasNext')->value==1){?><a class='pageOther btn' href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/'><i class='fal fa-chevron-left' aria-hidden='true'></i> Previous Page</a><span class='pageIndicator btn mgl10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><a class='pageOther btn' href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/'>Next Page<i class='fal fa-chevron-right' aria-hidden='true'></i></a><?php }?><?php }?><!--pg >= 3 - no next pg--><?php if ($_smarty_tpl->getVariable('prevPage')->value>1){?><?php if ($_smarty_tpl->getVariable('hasNext')->value==0){?><a class='pageOther btn mgr10' href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/page/<?php echo $_smarty_tpl->getVariable('prevPage')->value;?>
/'><i class='fal fa-chevron-left' aria-hidden='true'></i> Previous Page</a><span class='pageIndicator btn mgr10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><?php }?><!--pg >= 3 - has next pg--><?php if ($_smarty_tpl->getVariable('hasNext')->value==1){?><a class='pageOther btn mgr10' href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/page/<?php echo $_smarty_tpl->getVariable('prevPage')->value;?>
/'><i class='fal fa-chevron-left' aria-hidden='true'></i> Previous Page</a><span class='pageIndicator btn mgr10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><a class='pageOther btn' href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/'>Next Page<i class='fal fa-chevron-right' aria-hidden='true'></i></a><?php }?><?php }?></div><!--/pagination-->
		<script type="application/ld+json">
			// Feed structured data markup
			{
				"@context":"https://schema.org",
				"@type":"Blog",
				"mainEntityOfPage":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/",
				"name":"<?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/",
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
						"image":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedImage'];?>
",
						"datePublished":"<?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myFeed']->value['CreatedDate'],'%Y-%m-%d');?>
",
						"publisher": {
							"@type":"Organization",
							"name":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
",
							"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
",
							"logo": {
								"@type":"ImageObject",
								"url":"<?php echo $_smarty_tpl->getVariable('CompanyBannerColorPNG')->value;?>
"
							}
						},
						"author": {
							"@type":"Person",
							"name":"<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['AuthorName'];?>
",
							"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['AuthorURL'];?>
"
						}
					}<?php if ($_smarty_tpl->tpl_vars['myFeed']->last){?><?php }else{ ?>,<?php }?>
					<?php }} ?>
				]
			}
		</script>
		</main><!-- /main content -->
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>