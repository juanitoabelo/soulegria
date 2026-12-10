{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$FoundationPage} ==-->
  <article class="pages">
		<div class="container-fluid px-0">

			<!-- Page header -->
			<header class="page-header section-tall flush">
				<div class="container">
					<div class="row justify-content-center">
						<div class="col-12 align-self-center">
							<h1 class="text-center mb-10">{$pageTitle}</h1>
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb justify-content-center">
									<li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page" name="{$pageTitle}">
										<span class="d-sm-none">{$pageTitle|truncate:30:'..':true}</span>
										<span class="d-none d-sm-inline">{$pageTitle}</span>
									</li>
								</ol>
							</nav><!-- /.breadcrumb -->
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</header><!-- /.page-header -->

			<!-- Page Content -->
			<div id="page-content" class="container section-tall flush">
				<div class="row">

					<!-- Page content column -->
					<section class="col">
						<div class="page-content">

							<!-- meta section -->
							<div class="meta">
								<img class="img-featured lazyload" src="/img/1px.png" data-src="{$featuredImage}" alt="{$pageTitle}" />
								{if $pageSubtitle neq ''}
								<p class="mb-3 font-body--2 font-body-lg--1 text-uppercase text-muted">{$pageSubtitle}</p>
								{/if}
								<p class="h2 mt-0 title mb-25"><a class="text-dark" href="/f/{$domainKey}/">{$pageTitle}</a></p>
								<ul class="separator-list">
									<li>
										<i class="fad fa-calendar-check mr-5"></i>
										<a class="text-muted" href="javascript:void(0)" name="publish date">
											Updated <span class="italic">{$modifiedDate}</span>
										</a>
									</li>
								</ul>
							</div><!-- /.meta -->

							<div class="row">

								<!-- content from editor (block #1) -->
								{if $pageContent1 neq ''}
								<section class="col-12">
									<div class="block-1 clearfix">
										{$pageContent1}
									</div>
								</section><!-- /.col -->
								{/if}

								<!-- Page call-to-action -->
								{if ($ctaStatement eq '') or $ctaButtonText eq '' or $ctaButtonURL eq ''}{else}
								<section class="col-12">
									<div class="section section-cta px-15">
										<div class="d-flex flex-column align-items-center flex-lg-row justify-content-lg-between">
											<h5 class="cta-text">{$ctaStatement}</h5>
											<a class="btn btn-outline" href="{$ctaButtonURL}" name="call-to-action button link">{$ctaButtonText}</a>
										</div>
									</div><!-- /.section-cta -->
								</section><!-- /.section-cta.col -->
								{/if}

								<!-- content from editor (block #2) -->
								{if $pageContent2 neq ''}
								<section class="col-12">
									<div class="block-2 clearfix">
										{$pageContent2}
									</div>
								</section><!-- /.col -->
								{/if}

							</div><!-- /.row -->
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
					<aside class="col-auto col-lg-w-300px{if $sidebarRight eq 0} order-lg-first{/if}">

						{if $PageFormDisplay neq 'd-none'}
						<!-- Form widget -->
						<div class="{$PageFormDisplay}">
						{include file="custom/front/aside/view_side_all_form.tpl"}
						</div>
						{/if}
						{if $PageCTADisplay neq 'd-none'}
						<!-- CTA widget -->
						<div class="{$PageCTADisplay}">
						{include file="custom/front/aside/view_side_all_cta_widget.tpl"}
						</div>
						{/if}
						{if $PageSectionDisplay neq 'd-none'}
						<!-- Section/feed list widget -->
						<div class="{$PageSectionDisplay}">
						{include file="custom/front/aside/view_side_all_section_categories.tpl"}
						</div>
						{/if}
						{if $PageCardLgDisplay neq 'd-none'}
						<!-- Card-lg widgets -->
						<div class="{$PageCardLgDisplay}">
						{include file="custom/front/aside/view_side_pages_card_lg.tpl"}
						</div>
						{/if}
						{if $PageCarouselDisplay neq 'd-none'}
						<!-- Carousel widgets -->
						<div class="{$PageCarouselDisplay}">
						{include file="custom/front/aside/view_side_pages_carousel.tpl"}
						</div>
						{/if}
						{if $PageCardSmDisplay neq 'd-none'}
						<!-- Card-sm widgets -->
						<div class="{$PageCardSmDisplay}">
						{include file="custom/front/aside/view_side_pages_card_sm.tpl"}
						</div>
						{/if}
						{if $PageTwitterDisplay neq 'd-none'}
						<!-- Twitter feed widget -->
						<div class="{$PageTwitterDisplay}">
						{include file="custom/front/aside/view_side_all_twitter_feed.tpl"}
						</div>
						{/if}
					</aside><!-- /.col-auto -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.pages -->
{/strip}
{include file="custom/front/footer.tpl"}