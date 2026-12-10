{assign var="pagetype" value="Author Feed Page"}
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
								<a class="text-dark-hover" href="{$authorURL}Articles/"  name="posts by {$authorName}">Posts by {$authorName}</a>
							</h1>
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb justify-content-center">
									<li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li>
									<li class="breadcrumb-item">
										<a href="{$authorURL}"  name="{$authorName} profile page">
											<span class="d-sm-none">{$authorName|truncate:19:'..':true}</span>
											<span class="d-none d-sm-inline">{$authorName|truncate:19:'..':true}</span>
										</a>
									</li>
									<li class="breadcrumb-item active" aria-current="page" name="posts by {$authorName}">
										<span class="d-sm-none">Posts</span>
										<span class="d-none d-sm-inline">{$authorName|truncate:19:'..':true} Posts</span>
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
											<h6 class="card-title font-heading-md--13 font-heading-lg--12">
												<a class="d-block tap-target-12" href="{$postItemURL}" name="blog post link">{$postItemTitle|truncate:50}</a>
											</h6>
											<p class="card-text font-body-md--2 font-body-lg-0">{$postItemDescription|strip|truncate:160}</p>
											<p class="card-text mb-0">
												<a class="d-block btn-link hover-arrow tap-target-15" href="{$postItemURL}" name="blog post link">Read More</a>
											</p>
										</div><!-- /.card-body -->
									</div><!-- /.card -->
								{/foreach}
							</div><!-- /.card-deck -->

							<!-- Pagination -->
							{include file="custom/front/view_page_authorfeed_pagination.tpl"}

						</div><!-- /.page-content -->
					</section><!-- /.col -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.feed -->
{/strip}
{include file="custom/front/footer.tpl"}