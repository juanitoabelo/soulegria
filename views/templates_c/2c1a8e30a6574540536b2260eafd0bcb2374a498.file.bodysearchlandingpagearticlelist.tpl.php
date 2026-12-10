<?php /* Smarty version Smarty3-RC3, created on 2026-02-17 11:54:33
         compiled from "/var/www/html/soulegria/views/templates//core/front/bodysearchlandingpagearticlelist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15942403956994b969efbc56-32293518%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2c1a8e30a6574540536b2260eafd0bcb2374a498' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/front/bodysearchlandingpagearticlelist.tpl',
      1 => 1696912482,
    ),
  ),
  'nocache_hash' => '15942403956994b969efbc56-32293518',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip_tags.php';
?><?php $_template = new Smarty_Internal_Template("/custom/front/headerlisting.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<div class="mh-el page-sidebar">
	<div class="container pdt50 pdb50">
		<div class="row">
			<div class="col-sm-12">
				<h1 class="title"><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 Articles</h1>
				<div class="row facility-info">
					<div class="col-xs-12 col-sm-6 listing-subtitle">
						<div>
							<?php echo $_smarty_tpl->getVariable('listingDetails')->value['SubTitle'];?>
<?php if ($_smarty_tpl->getVariable('listingDetails')->value['SubTitle']!=''){?>,&nbsp;<?php }?><?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyCity'];?>
, <?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyState'];?>

						</div>
					</div>
					<div class="col-xs-6 col-sm-3">
						<p class="tc-phone"><i class="fa fa-phone" aria-hidden="true"></i> <?php if ($_smarty_tpl->getVariable('phone')->value!=''){?><?php echo $_smarty_tpl->getVariable('phone')->value;?>
<?php }?></p>
					</div>
					<div class="col-xs-6 col-sm-3"><img class="verified" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" src="<?php echo $_smarty_tpl->getVariable('CompanyLogo')->value;?>
" /></div>
				</div>
			</div>
		</div>
		<div class="space-90"></div>
		<div class="row">
			<div class="col-sm-12">
				<div class="col-sm-4">
					<div id="facility-summary">
						<?php if ($_smarty_tpl->getVariable('listingDetails')->value['CompanyImage']!=''){?>
            <figure>
              <img src="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
" class="img_object_fit_landing_profile"/>
            </figure>
						<?php }else{ ?>
						<div><img src="/img/search/profile-avatar.png" alt="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 avatar image" class="img_object_fit_landing_profile"/></div>
						<?php }?>
						<div class="mb mt">
							<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
LandingPage/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">About Me</a>
							<a class="btn btn-primary info active" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Articles/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">My Articles</a>
														<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Social/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">My Social Media</a>
							<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Reviews/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">Reviews</a>
							<a class="btn btn-primary info" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Locations/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/">Add'l Locations</a>
						</div>
						<div class="mb mt">
							<!-- AddThis Button BEGIN -->
							<a class="btn btn-info info addthis_button" href="https://www.addthis.com/bookmark.php?v=300&amp;pubid=xa-51416432529359d9">Share This Page</a>
							<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=xa-51416432529359d9"></script>
							<!-- AddThis Button END -->
							<?php if ($_smarty_tpl->getVariable('listingDetails')->value['CompanyURL']!=''){?><a class="btn btn-info info" href="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyURL'];?>
">Visit My Website</a><?php }?>
						</div>
					</div>
				</div>
        
				<div class="col-sm-8 article-content">
					<div class="row block-streams el-block-1 isotope">
						<?php if ($_smarty_tpl->getVariable('countArticle')->value==0){?>
						<div><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
 has not published any articles yet.</div>
						<?php }else{ ?>
						<div style="" class="post-78 post type-post status-publish format-standard hentry up-up-child col-sm-6 isotope-item">
							<div class="post-box-big animated fadeInUp">
								<div class="thumb-wrap zoom-zoom">
									<a title="<?php echo $_smarty_tpl->getVariable('articleList')->value[0]['ArticleTitle'];?>
" rel="bookmark" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Article/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/<?php echo $_smarty_tpl->getVariable('articleList')->value[0]['DomainKey'];?>
/"><img title="<?php echo $_smarty_tpl->getVariable('articleList')->value[0]['ArticleTitle'];?>
" alt="<?php echo $_smarty_tpl->getVariable('articleList')->value[0]['ArticleTitle'];?>
" src="<?php echo $_smarty_tpl->getVariable('articleList')->value[0]['FeedImage'];?>
" class="entry-thumb zoom-it three" /></a>
								</div>
								<div class="meta-info no-bottom">
									<span class="ava-auth"><img width="14" height="14" title="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
" alt="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
" src="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyImage'];?>
" class="entry-thumb" /></span>
									<span class="entry-author"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
LandingPage/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
</a></span>
								</div>
								<h3 class="entry-title"><a title="<?php echo $_smarty_tpl->getVariable('articleList')->value[0]['ArticleTitle'];?>
" rel="bookmark" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Article/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/<?php echo $_smarty_tpl->getVariable('articleList')->value[0]['DomainKey'];?>
/"><?php echo $_smarty_tpl->getVariable('articleList')->value[0]['ArticleTitle'];?>
</a></h3>
								<div class="i-summary">
									<p><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->getVariable('articleList')->value[0]['ArticleText']),0,270);?>
...</p>
								</div>
							</div>
						</div>
						<div style="" class="post-78 post type-post status-publish format-standard hentry up-up-child col-sm-6 isotope-item">
							<div class="widget clearfix widget_recents" id="maha_recent_posts-3">
								<?php  $_smarty_tpl->tpl_vars['myArticle'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['ac'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('articleList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myArticle']->key => $_smarty_tpl->tpl_vars['myArticle']->value){
 $_smarty_tpl->tpl_vars['ac']->value = $_smarty_tpl->tpl_vars['myArticle']->key;
?>
								<?php if ($_smarty_tpl->tpl_vars['myArticle']->value['IsRejected']==0){?>
								<?php if ($_smarty_tpl->tpl_vars['ac']->value>0){?>
								<?php if ($_smarty_tpl->tpl_vars['ac']->value<8){?>
								<div class="post-box-small recent-item clearfix">
									<div class="thumb-wrap zoom-zoom three">
										<a title="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>
" rel="bookmark" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Article/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['DomainKey'];?>
/">
										<img width="82" height="" title="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>
" src="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['FeedImage'];?>
" class="entry-thumb zoom-it three" />
										</a>
									</div>
									<div class="box-small-wrap">
										<h3 class="entry-title short-bottom">
											<a title="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>
" rel="bookmark" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Article/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['DomainKey'];?>
/">
											<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>

											</a>
										</h3>
										<div class="meta-info">
											<span class="entry-author"></span>
											<time datetime="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['PostDate'];?>
" class="entry-date" itemprop="dateCreated">
											<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['PostDate'];?>

											</time>
										</div>
									</div>
								</div>
								<?php }?>
								<?php }?>
								<?php }?>
								<?php }} ?>
							</div>
						</div>
						<?php }?>
					</div>
				</div>
			</div>
			<div class="col-sm-12">
				<?php  $_smarty_tpl->tpl_vars['myArticle'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['ac'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('articleList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myArticle']->key => $_smarty_tpl->tpl_vars['myArticle']->value){
 $_smarty_tpl->tpl_vars['ac']->value = $_smarty_tpl->tpl_vars['myArticle']->key;
?>
				<?php if ($_smarty_tpl->tpl_vars['myArticle']->value['IsRejected']==0){?>
				<?php if ($_smarty_tpl->tpl_vars['ac']->value>7){?>
				<div class="col-sm-4">
					<div style="height:640px;" class="post-78 post type-post status-publish format-standard hentry up-up-child col-sm-12 isotope-item">
						<div class="post-box-big animated fadeInUp">
							<div class="thumb-wrap zoom-zoom">
								<a title="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>
" rel="bookmark" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Article/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['DomainKey'];?>
/"><img title="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>
" src="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['FeedImage'];?>
" class="entry-thumb zoom-it three" /></a>
							</div>
							<div class="meta-info no-bottom">
								<span class="ava-auth"><img width="14" height="14" title="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
" alt="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
" src="<?php echo $_smarty_tpl->getVariable('listingDetails')->value['CompanyImage'];?>
" class="entry-thumb" /></span>
								<span class="entry-author"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
LandingPage/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'];?>
</a></span>
							</div>
							<h3 class="entry-title"><a title="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>
" rel="bookmark" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Article/<?php echo $_smarty_tpl->getVariable('listingDetails')->value['DomainKey'];?>
/<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['DomainKey'];?>
/"><?php echo $_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'];?>
</a></h3>
							<div class="i-summary">
								<p><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myArticle']->value['ArticleText']),0,270);?>
...</p>
							</div>
						</div>
					</div>
				</div>
				<?php }?>
				<?php }?>
				<?php }} ?>
			</div>
		</div>
    
    <!--**REQUIRED FOR RED FROG CDP FUNCTIONALITY**
    **Auto Structured Data Markup**-->
    <div style="display:none">
      <?php echo $_smarty_tpl->getVariable('ScriptSchemaLandingPrem')->value;?>

    </div><!--/structured data markup-->
	</div>
</div>
</div>
<?php $_template = new Smarty_Internal_Template("/custom/front/footerlisting.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>