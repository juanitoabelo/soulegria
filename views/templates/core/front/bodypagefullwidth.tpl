{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$FoundationPage} full-width ==-->
  <article class="pages pages-full">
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
			<div id="page-content" class="page-content section-tall flush">
				<section class="container">
					<div class="row">
						<div class="col-12 offset-xl-1 col-xl-10">

							<!-- meta section -->
							<div class="meta">
								<img class="img-featured lazyload h-lg-525px" src="/img/1px.png" data-src="{$featuredImage}" alt="{$pageTitle}" />
								{if $pageSubtitle neq ''}
								<p class="mb-3 font-body--2 font-body-lg--1 text-uppercase text-muted">{$pageSubtitle}</p>
								{/if}
								<p class="h2 mt-0 title mb-25 mb-lg-35"><a class="text-dark" href="/f/{$domainKey}/">{$pageTitle}</a></p>
								<ul class="separator-list">
									<li>
										<i class="fad fa-calendar-check mr-5"></i>
										<a class="text-muted" href="javascript:void(0)" name="publish date">
											Updated <span class="italic">{$modifiedDate}</span>
										</a>
									</li>
								</ul>
							</div><!-- /.meta -->

							<!-- content from editor (block #1) -->
							{if $pageContent1 neq ''}
							<div class="block-1 clearfix">
								{$pageContent1}
							</div>
							{/if}

						</div><!-- /.col -->
					</div><!-- /.row -->
				</section><!-- /.container -->

				<!-- Page call-to-action -->
				{if ($ctaStatement eq '') or $ctaButtonText eq '' or $ctaButtonURL eq ''}{else}
				<section class="container-fluid section section-cta section-lg-tall px-0">
					<div class="container">
						<div class="row">
							<div class="col-12 offset-xl-1 col-xl-10">
								<div class="d-flex flex-column align-items-center flex-lg-row justify-content-lg-between">
									<h5 class="cta-text">{$ctaStatement}</h5>
									<a class="btn btn-outline" href="{$ctaButtonURL}" name="call-to-action button link">{$ctaButtonText}</a>
								</div>
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.container -->
				</section><!-- /.section-cta -->
				{/if}

				<!-- content from editor (block #2) -->
				{if $pageContent2 neq ''}
				<section class="container">
					<div class="row">
						<div class="col-12 offset-xl-1 col-xl-10">
							<div class="block-2 clearfix">
								{$pageContent2}
							</div>
						</div><!-- /.col -->
					</div><!-- /.row -->
				</section><!-- /.container -->
				{/if}

			</div><!-- /#page-content -->
		</div><!-- /.container-fluid -->
	</article><!-- /.pages -->
{/strip}
{include file="custom/front/footer.tpl"}