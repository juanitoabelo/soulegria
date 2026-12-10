<?php /* Smarty version Smarty3-RC3, created on 2019-04-15 14:54:24
         compiled from "/var/www/html/cdp/views/templates//core/front/bodyauthorfeed.tpl" */ ?>
<?php /*%%SmartyHeaderCode:820976805cb4ef80b10837-63307729%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '204235193793d727e43040da90a5956b391d5e0d' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/front/bodyauthorfeed.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '820976805cb4ef80b10837-63307729',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/cdp/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/cdp/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/cdp/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/cdp/views/libs/plugins/modifier.date_format.php';
?><?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php echo $_smarty_tpl->getVariable('FeedPage')->value;?>
<main id="page-content" class="feed auth_feed"><!-- Page Header --><div id="page-header" class="feed parallax lazyBack" style="background-image:url(<?php if ($_smarty_tpl->getVariable('HeaderImgAuthFeed')->value!=''){?><?php echo $_smarty_tpl->getVariable('HeaderImgAuthFeed')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('HeaderImgAll')->value;?>
<?php }?>)"><div class="full-section-overlay-color animated fadeInOpaque5 duration_1_5"></div><div class="container"><div class="row"><div class="col-12 animated fadeInUp delay_5ms duration_1_5"><h1><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/" title="Posts by <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
">Posts by <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</a></h1></div><!-- /col --></div><!-- /row --></div><!-- /container --><a class="go-to-section" href="javascript:void(0)"><i class="fal fa-angle-down"></i></a></div><!-- /page header --><!--== Page Container ==--><div id="page_article_widget" class="container"><div class="row"><div class="col-12"><!-- author_box --><div class="author_box animated wow fadeInUp"><div class="row no-gutters"><div class="col-3 col-md-2 left"><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
"><img class="lazyload" data-src="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['ImageURL'];?>
" alt="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 profile image" /></a></div><!-- /.col --><div class="col-9 col-md-10 right"><h4><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
">Author: <span><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</span></a></h4><div class="social_wrap">Social:<?php if ($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL']!=''){?><a class="twitter" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Twitter"><i class="fab fa-twitter-square"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('authorDetails')->value['InstaURL']!=''){?><a class="instagram" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['InstaURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on instagram"><i class="fab fa-instagram"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('authorDetails')->value['FacebookURL']!=''){?><a class="facebook" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FacebookURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Facebook"><i class="fab fa-facebook-square"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('authorDetails')->value['LinkedURL']!=''){?><a class="linkedin" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['LinkedURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Linkedin"><i class="fab fa-linkedin"></i></a><?php }?></div><p class="show_576 show_768"><?php if ($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio']!=''){?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio'])),150);?>
<?php }else{ ?>Currently, <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 has published no biographical information about themselves. Feel free to view their <a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
">profile</a> or social media pages for more info.<?php }?></p><p class="shows_992"><?php if ($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio']!=''){?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio'])),210);?>
<?php }else{ ?>Currently, <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 has published no biographical information about themselves. Feel free to view their <a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
">profile</a> or social media pages for more info.<?php }?></p></div><!-- /.col --></div><!-- /.row --></div><!-- /.author_box --><!-- begin feedlist --><div class="feedlist_wrap animated wow fadeInUp delay_5ms"><div class="row"><?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['myFeed']->total=($_from instanceof Traversable)?iterator_count($_from):count($_from);
 $_smarty_tpl->tpl_vars['myFeed']->iteration=0;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
 $_smarty_tpl->tpl_vars['myFeed']->iteration++;
 $_smarty_tpl->tpl_vars['myFeed']->last = $_smarty_tpl->tpl_vars['myFeed']->iteration === $_smarty_tpl->tpl_vars['myFeed']->total;
?><?php if ($_smarty_tpl->tpl_vars['myFeed']->value['AuthorName']!=''){?><div class="col-12 col-md-4"><div class="blog-article widget"><!-- img thumbnail/date --><div class="blog-article-thumbnail"><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'];?>
"><img class="lazyload" data-src="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'];?>
" /></a><?php if ($_smarty_tpl->tpl_vars['myFeed']->value['CreatedDate']!=''){?><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myFeed']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myFeed']->value['CreatedDate'],"%B");?>
</small></div><?php }?></div><!-- article details --><div class="blog-article-details"><h4><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'];?>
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
">Read More</a></div><!-- /.blog-article-details --></div><!-- /.blog-article --></div><!-- /.col 4 --><?php }else{ ?><?php }?><?php }} ?></div><!-- /.row --></div><!-- /end feedlist --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><!-- pagination nav buttons --><div class='pagInation'><!--pg 1 - no next pg--><?php if ($_smarty_tpl->getVariable('prevPage')->value<1){?><?php if ($_smarty_tpl->getVariable('hasNext')->value==0){?><span class='pageIndicator'>Articles by <?php echo $_smarty_tpl->getVariable('myFeed')->value['AuthorName'];?>
</span><?php }?><!--pg 1 - has next pg--><?php if ($_smarty_tpl->getVariable('hasNext')->value==1){?><span class='pageIndicator mgr10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><a class='pageOther btn-primary' href='<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/'>More from <?php echo $_smarty_tpl->getVariable('myFeed')->value['AuthorName'];?>
<i class='fal fa-chevron-right' aria-hidden='true'></i></a><?php }?><?php }?><!--pg 2 - no next pg--><?php if ($_smarty_tpl->getVariable('prevPage')->value==1){?><?php if ($_smarty_tpl->getVariable('hasNext')->value==0){?><a class='pageOther btn-primary' href='<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/'><i class='fal fa-chevron-left' aria-hidden='true'></i> Previous Page</a><span class='pageIndicator mgl10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><?php }?><!--pg 2 - has next pg--><?php if ($_smarty_tpl->getVariable('hasNext')->value==1){?><a class='pageOther btn-primary' href='<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/'><i class='fal fa-chevron-left' aria-hidden='true'></i> Previous Page</a><span class='pageIndicator mgl10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><a class='pageOther btn-primary' href='<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/'>More from <?php echo $_smarty_tpl->getVariable('myFeed')->value['AuthorName'];?>
<i class='fal fa-chevron-right' aria-hidden='true'></i></a><?php }?><?php }?><!--pg >= 3 - no next pg--><?php if ($_smarty_tpl->getVariable('prevPage')->value>1){?><?php if ($_smarty_tpl->getVariable('hasNext')->value==0){?><a class='pageOther btn-primary mgr10' href='<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/page/<?php echo $_smarty_tpl->getVariable('prevPage')->value;?>
/'><i class='fal fa-chevron-left' aria-hidden='true'></i> Previous Page</a><span class='pageIndicator mgr10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><?php }?><!--pg >= 3 - has next pg--><?php if ($_smarty_tpl->getVariable('hasNext')->value==1){?><a class='pageOther btn-primary mgr10' href='<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/page/<?php echo $_smarty_tpl->getVariable('prevPage')->value;?>
/'><i class='fal fa-chevron-left' aria-hidden='true'></i> Previous Page</a><span class='pageIndicator mgr10'>Page <?php echo $_smarty_tpl->getVariable('prevPage')->value+1;?>
</span><a class='pageOther btn-primary' href='<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/'>More from <?php echo $_smarty_tpl->getVariable('myFeed')->value['AuthorName'];?>
<i class='fal fa-chevron-right' aria-hidden='true'></i></a><?php }?><?php }?></div><!--/pagination-->
		<script type="application/ld+json">
			// Feed structured data markup
			{
				"@context":"https://schema.org",
				"@type":"Blog",
				"mainEntityOfPage":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/",
				"name":"Posts by <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
",
				"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/",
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