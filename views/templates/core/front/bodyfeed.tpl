{assign var="pagetype" value="Feed Page"}
{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$FeedPage} ==-->
  <article class="feed">
		<div class="container-fluid px-0">

			<!-- Page header -->
			<header class="page-header section section-md-tall flush">
				<div class="container">
					<div class="row justify-content-center">
						<div class="col-12 align-self-center">
							<h1 class="text-center mb-10">
								<a class="text-dark-hover" href="/Feed/{$domainKey}/"  name="{$pageTitle} link">
									"{$pageTitle}" <br class="d-md-none" />Category Posts
								</a>
							</h1>
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb justify-content-center">
									<li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page" name="{$pageTitle}{if $prevPage gte 1} ({$prevPage + 1}){/if}">
										<span class="d-sm-none">
											{if $prevPage gte 1}{$pageTitle|truncate:27:'..':true} ({$prevPage + 1}){else}{$pageTitle|truncate:30:'..':true}{/if}
										</span>
										<span class="d-none d-sm-inline">{$pageTitle}{if $prevPage gte 1} ({$prevPage + 1}){/if}</span>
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
					<section class="col-12">
						<div class="page-content">

							<!-- Begin feed widgets -->
							<div class="card-deck widget-1 flex-column flex-md-row">
								{foreach from=$feedList item=myFeed}
									{include file="custom/front/view_foreach_feed_assigned_variables.tpl"}
									<div class="card
										{if ($myFeed@total eq 2) and ($myFeed@iteration eq 1 or $myFeed@iteration eq 2)} first-two{/if}
										{if ($myFeed@total eq 5) and ($myFeed@iteration eq 4 or $myFeed@iteration eq 5)} last-two{/if}
										{if ($myFeed@total eq 8) and ($myFeed@iteration eq 7 or $myFeed@iteration eq 8)} last-two{/if}">
										<!-- image -->
										<a class="position-relative d-block" href="{$postItemURL}" title="{$postItemTitle}">
											<img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px h-lg-250px h-xl-200px
											{if ($myFeed@total eq 2) and ($myFeed@iteration eq 1 or $myFeed@iteration eq 2)} h-xl-300px{/if}
											{if ($myFeed@total eq 5) and ($myFeed@iteration eq 4 or $myFeed@iteration eq 5)} h-xl-300px{/if}
											{if ($myFeed@total eq 8) and ($myFeed@iteration eq 7 or $myFeed@iteration eq 8)} h-xl-300px{/if}" src="/img/1px.png" data-src="{$postItemImage}" alt="{$postItemTitle}" />
											<!-- date -->
											<div class="date rounded-3 rounded-bottom-0 rounded-top-left-0 bg-white">
												<span class="day text-gray-t1">{$postItemDate|date_format:'%d'}</span>
												<span class="month text-gray-t1">{$postItemDate|date_format:'%B'}</span>
											</div>
										</a>
										<!-- card body -->
										<div class="card-body">
											<h6 class="card-title mb-8 font-heading-md--13 font-heading-lg--12">
												<a class="d-block tap-target-12" href="{$postItemURL}" name="blog post link">{$postItemTitle|truncate:50}</a>
											</h6>
											<div class="card-author">
												<p class="italic text-muted">
													<a href="{$authorURL}" name="author page link">
														<img class="d-inline-block position-relative bottom-2 cover w-30px h-30px border rounded-circle mr-4 lazyload" src="/img/1px.png" data-src="{$authorImage}" alt="author {$authorName}" />
														{$authorName}
													</a>
												</p>
											</div>
											<p class="card-text font-body-md--2 font-body-lg-0">{$postItemDescription|strip|truncate:160}</p>
											<p class="card-text mb-0">
												<a class="d-block btn-link hover-arrow tap-target-15" href="{$postItemURL}" name="blog post link">Read More</a>
											</p>
										</div><!-- /.card-body -->
									</div><!-- /.card -->
								{/foreach}
							</div><!-- /.card-deck -->

							<!-- Pagination -->
							{include file="custom/front/view_page_feed_pagination.tpl"}

						</div><!-- /.page-content -->
					</section><!-- /.col -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->

			<!-- Feed SubNavigation -->
			<div id="feed-nav" class="container section mt-0 pt-0" itemscope="" itemtype="https://schema.org/SiteNavigationElement">
				<meta itemprop="name" content="Blog category navigation" />
				<div class="row">
					<nav class="col-12 offset-xl-3 col-xl-6">
						<h3 class="h6 mt-0 mb-15 font-600 text-xl-center">View other blog categories</h3>
						<ul class="li-none arrow-list mb-0 border border-left-0 rounded-right p-20">
							{foreach from=$sectionLists item=feedSubnav}
								{if $feedSubnav.id neq 3}
								<li class="{if $feedSubnav@last}{else}mb-5 border-bottom pb-5{/if} text-gray-before">
									<a class="text-capitalize {if $feedSubnav.id eq $currentID}text-dark{else}hover-arrow  text-blue{/if} text-dark-hover" href="{if $feedSubnav.id eq $currentID}javascript:void(0){else}/Feed/{$feedSubnav.url}/{/if}">{$feedSubnav.name}</a>
								</li>
								{/if}
							{/foreach}
						</ul>
					</nav><!-- /.col -->
				</div><!-- /.row -->
			</div><!-- /.container -->

		</div><!-- /.container-fluid -->
	</article><!-- /.feed -->
{/strip}
{include file="custom/front/footer.tpl"}