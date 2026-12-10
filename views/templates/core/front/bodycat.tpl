{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$GeocatPage} ==-->
  <article class="geocat">
		<div class="container-fluid px-0">

			<!-- Page header -->
			<header id="page-header" class="section section-lg-tall">
				<div class="container">
					<div class="row">
						<div class="col-12">
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li>
									<!-- parent page breadcrumb -->
									<li class="breadcrumb-item{if $parentPage} active{/if}"{if $parentPage} aria-current="page"{/if}>
										{if $parentPage}
										<span class="d-sm-none">{$pageTitle|truncate:34:'..':true}</span>
										<span class="d-none d-sm-inline">{$pageTitle}</span>
										{/if}
										{if $statePage}
										<a href="/g/{$domainKey}/"  title="{$pageTitle}">
											<span class="d-sm-none">{$pageTitle|truncate:20:'..':true}</span>
											<span class="d-none d-sm-inline">{$pageTitle|truncate:42:'..':true}</span>
										</a>
										{/if}
										{if $cityPage}
										<a href="/g/{$domainKey}/"  title="{$pageTitle}">
											<span class="d-sm-none">{$pageTitle|truncate:16:'..':true}</span>
											<span class="d-none d-sm-inline">{$pageTitle|truncate:30:'..':true}</span>
										</a>
										{/if}
									</li>
									{if $parentPage eq ''}
										<!-- state page breadcrumb -->
										{if $statePage}
										<li class="breadcrumb-item active" aria-current="page">{$region}</li>
										{elseif $cityPage}
										<li class="breadcrumb-item">
											<a href="{$statelink}"  title="{$pageTitle} {$regionStateAbbrev}">{$regionStateAbbrev}</a>
										</li>
										<!-- city page breadcrumb -->
										<li class="breadcrumb-item active" aria-current="page">
											<span class="d-sm-none">{$regionCityOnly|truncate:19:'..':true}</span>
											<span class="d-none d-sm-inline">{$regionCityOnly|truncate:24:'..':true}</span>
										</li>
										{else}<!-- /$cityPage -->
										{/if}<!-- /$statePage -->
									{/if}<!-- /$parentPage eq '' -->
								</ol>
							</nav><!-- /.breadcrumb -->
						</div><!-- /.col -->

						<div class="col-12">
							<!-- Related link -->
							<div class="text-box shadow-sm{if $tgCount gte 1} tgcount_gte_1{/if}">
								<p class="read letter-spacing-1-0 text-muted">Read more related content in</p>
								<p class="feed{if $tgCount gte 1} d-none{else} d-inline-block{/if} mr-6">
									<span class="font-700 text-dark">Our</span>
								</p>
								<p class="feed{if $tgCount gte 1} d-block{else} d-inline-block font-300{/if} mb-20">
									{if $tgCount gte 1}
									<span id="topicGroupCarousel" class="carousel slide text-uppercase" data-ride="false">
										<span class="carousel-inner">
											{foreach from=$tgList item=topicGroups}
											<span class="carousel-item zindex-1{if $topicGroups@first} active{/if}">
												<a class="text-dark text-primary-hover" href="/SearchTopicGroup/{$topicGroups.DomainKey}/" name="article post link">
													<span class="d-sm-none">{$topicGroups.GroupName|truncate:25}</span>
													<span class="d-none d-sm-inline-only">{$topicGroups.GroupName|truncate:30}</span>
													<span class="d-none d-md-inline-only">{$topicGroups.GroupName|truncate:35}</span>
													<span class="d-none d-lg-inline">{$topicGroups.GroupName|truncate:40}</span>
												</a>
											</span><!-- /.carousel-item -->
											{/foreach}
										</span><!-- /.carousel-inner -->
									</span><!-- /.carousel -->
									{else}
									<a class="text-dark text-primary-hover" href="/Feed/{$sectionLists.5.url}/" name="blog link">{$sectionLists.5.name}</a>
									{/if}
								</p>
							</div><!-- /.text-box -->
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</header><!-- /#page-header -->

			<!-- Page Content -->
			<div id="page-content" class="container section-tall flush">
				<div class="row">

					<!-- Page content column -->
					<section class="col">
						<div class="page-content">

							<!-- content from editor -->
							<div class="clearfix geo-content">
								
								{if $pageContentAll neq ''}
									<!-- geocat parent page content -->
									<div class="clearfix{if $parentPage} geo-parent{elseif $statePage} geo-state{else} geo-city{/if}">
										{$pageContentAll}
									</div>

									{*!-- if region (state or city) page --!*}
									{if $parentPage eq ''}

										{*!-- if state page and state page content exists --!*}
										{if ($statePage) and $pageContentState neq ''}
										<!-- geocat state page content -->
										<div class="clearfix geo-state mt-40">
											{$pageContentState}
										</div>
										{/if}<!-- /$statePage -->

										{*!-- if city page and city page content exists --!*}
										{if ($cityPage) and $pageContentCity neq ''}
										<!-- geocat city page content -->
										<div class="clearfix geo-city mt-40">
											{$pageContentCity}
										</div>
										{/if}<!-- /$cityPage -->

										{*!-- if region box1 or box2 content exists --!*}
										{if $pageContentRegion1 neq '' or $pageContentRegion2 neq ''}
										<!-- geocat region content -->
										<section class="clearfix geo-region mt-40">
											<div class="geo-region-box-1">
												{$pageContentRegion1}
											</div>
											<div class="geo-region-box-2">
												{$pageContentRegion2}
											</div>
										</section>
										{/if}<!-- /$pageContentRegion1 or $pageContentRegion2 -->

									{/if}<!-- /$parentPage eq '' -->
								{/if}<!-- /$pageContentAll neq '' -->

							</div><!-- /.geo-content -->

							<!-- Region Navigation -->
							{include file="custom/front/view_page_geocat_region_nav.tpl"}

						</div><!-- /.page-content -->
					</section><!-- /.col -->

					<!-- Sidebar content column -->
					{*!---------------------------------------------------------------------------------------------------------------------------------------------------------
						# Below are multiple sidebar widget "options". ALL are configured from one file: config/dev/widget.inc.php.
						# In this config file, you can edit each widget's display settings ("d-block" vs "d-none").
						# More settings exist for the blog post listing widgets (these are "card-lg", "carousel", and "card-sm");
						# Within these three "blog post listing" widget templates, there are three widgets ("top", "middle", and "bottom"),
						# and with these three x three "blog post listing" widgets, you can set:
						# section/feed ID, number of post listings to display (2-5), whether "random" or "latest", and carousel speed (ms).
					----------------------------------------------------------------------------------------------------------------------------------------------------------!*}
					<aside class="col-auto col-lg-w-300px">

						{if $parentPage}
							<!-- PARENT PAGE WIDGETS -->
							{if $GeoParentFormDisplay neq 'd-none'}
							<!-- Form widget -->
							<div class="{$GeoParentFormDisplay}">
							{include file="custom/front/aside/view_side_all_form.tpl"}
							</div>
							{/if}
							{if $GeoParentCTADisplay neq 'd-none'}
							<!-- CTA widget -->
							<div class="{$GeoParentCTADisplay}">
							{include file="custom/front/aside/view_side_all_cta_widget.tpl"}
							</div>
							{/if}
							{if $GeoParentSectionDisplay neq 'd-none'}
							<!-- Section/feed list widget -->
							<div class="{$GeoParentSectionDisplay}">
							{include file="custom/front/aside/view_side_all_section_categories.tpl"}
							</div>
							{/if}
							{if $GeoParentLinksDisplay neq 'd-none'}
							<!-- GeoCat links widget -->
							<div class="{$GeoParentLinksDisplay}">
							{include file="custom/front/aside/view_side_geocat_links.tpl"}
							</div>
							{/if}
							{if $GeoParentCardLgDisplay neq 'd-none'}
							<!-- Card-lg widgets -->
							<div class="{$GeoParentCardLgDisplay}">
							{include file="custom/front/aside/view_side_geo_parent_card_lg.tpl"}
							</div>
							{/if}
							{if $GeoParentCarouselDisplay neq 'd-none'}
							<!-- Carousel widgets -->
							<div class="{$GeoParentCarouselDisplay}">
							{include file="custom/front/aside/view_side_geo_parent_carousel.tpl"}
							</div>
							{/if}
							{if $GeoParentCardSmDisplay neq 'd-none'}
							<!-- Card-sm widgets -->
							<div class="{$GeoParentCardSmDisplay}">
							{include file="custom/front/aside/view_side_geo_parent_card_sm.tpl"}
							</div>
							{/if}
							{if $GeoParentTwitterDisplay neq 'd-none'}
							<!-- Twitter feed widget -->
							<div class="{$GeoParentTwitterDisplay}">
							{include file="custom/front/aside/view_side_all_twitter_feed.tpl"}
							</div>
							{/if}
						{/if}<!-- /$parentPage -->

						{if $statePage}
							<!-- STATE PAGE WIDGETS -->
							{if $GeoStateFormDisplay neq 'd-none'}
							<!-- Form widget -->
							<div class="{$GeoStateFormDisplay}">
							{include file="custom/front/aside/view_side_all_form.tpl"}
							</div>
							{/if}
							{if $GeoStateCTADisplay neq 'd-none'}
							<!-- CTA widget -->
							<div class="{$GeoStateCTADisplay}">
							{include file="custom/front/aside/view_side_all_cta_widget.tpl"}
							</div>
							{/if}
							{if $GeoStateSectionDisplay neq 'd-none'}
							<!-- Section/feed list widget -->
							<div class="{$GeoStateSectionDisplay}">
							{include file="custom/front/aside/view_side_all_section_categories.tpl"}
							</div>
							{/if}
							{if $GeoStateLinksDisplay neq 'd-none'}
							<!-- GeoCat links widget -->
							<div class="{$GeoStateLinksDisplay}">
							{include file="custom/front/aside/view_side_geocat_links.tpl"}
							</div>
							{/if}
							{if $GeoStateCardLgDisplay neq 'd-none'}
							<!-- Card-lg widgets -->
							<div class="{$GeoStateCardLgDisplay}">
							{include file="custom/front/aside/view_side_geo_state_card_lg.tpl"}
							</div>
							{/if}
							{if $GeoStateCarouselDisplay neq 'd-none'}
							<!-- Carousel widgets -->
							<div class="{$GeoStateCarouselDisplay}">
							{include file="custom/front/aside/view_side_geo_state_carousel.tpl"}
							</div>
							{/if}
							{if $GeoStateCardSmDisplay neq 'd-none'}
							<!-- Card-sm widgets -->
							<div class="{$GeoStateCardSmDisplay}">
							{include file="custom/front/aside/view_side_geo_state_card_sm.tpl"}
							</div>
							{/if}
							{if $GeoStateTwitterDisplay neq 'd-none'}
							<!-- Twitter feed widget -->
							<div class="{$GeoStateTwitterDisplay}">
							{include file="custom/front/aside/view_side_all_twitter_feed.tpl"}
							</div>
							{/if}
						{/if}<!-- /$statePage -->

						{if $cityPage}
							<!-- CITY PAGE WIDGETS -->
							{if $GeoCityFormDisplay neq 'd-none'}
							<!-- Form widget -->
							<div class="{$GeoCityFormDisplay}">
							{include file="custom/front/aside/view_side_all_form.tpl"}
							</div>
							{/if}
							{if $GeoCityCTADisplay neq 'd-none'}
							<!-- CTA widget -->
							<div class="{$GeoCityCTADisplay}">
							{include file="custom/front/aside/view_side_all_cta_widget.tpl"}
							</div>
							{/if}
							{if $GeoCitySectionDisplay neq 'd-none'}
							<!-- Section/feed list widget -->
							<div class="{$GeoCitySectionDisplay}">
							{include file="custom/front/aside/view_side_all_section_categories.tpl"}
							</div>
							{/if}
							{if $GeoCityLinksDisplay neq 'd-none'}
							<!-- GeoCat links widget -->
							<div class="{$GeoCityLinksDisplay}">
							{include file="custom/front/aside/view_side_geocat_links.tpl"}
							</div>
							{/if}
							{if $GeoCityCardLgDisplay neq 'd-none'}
							<!-- Card-lg widgets -->
							<div class="{$GeoCityCardLgDisplay}">
							{include file="custom/front/aside/view_side_geo_city_card_lg.tpl"}
							</div>
							{/if}
							{if $GeoCityCarouselDisplay neq 'd-none'}
							<!-- Carousel widgets -->
							<div class="{$GeoCityCarouselDisplay}">
							{include file="custom/front/aside/view_side_geo_city_carousel.tpl"}
							</div>
							{/if}
							{if $GeoCityCardSmDisplay neq 'd-none'}
							<!-- Card-sm widgets -->
							<div class="{$GeoCityCardSmDisplay}">
							{include file="custom/front/aside/view_side_geo_city_card_sm.tpl"}
							</div>
							{/if}
							{if $GeoCityTwitterDisplay neq 'd-none'}
							<!-- Twitter feed widget -->
							<div class="{$GeoCityTwitterDisplay}">
							{include file="custom/front/aside/view_side_all_twitter_feed.tpl"}
							</div>
							{/if}
						{/if}<!-- /$cityPage -->
					</aside><!-- /.col-auto -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.geocat -->
{/strip}
{include file="custom/front/footer.tpl"}