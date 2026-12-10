{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin About Page ==-->
  <article class="pages pages-full about">
		<div class="container-fluid px-0">

			<!-- Page header -->
			<header class="page-header section-tall flush">
				<div class="container">
					<div class="row justify-content-center h-xl-125px">
						<div class="col-12 align-self-center">
							<h1 class="text-center mb-10">
								<a class="text-dark-hover" href="/about/"  title="about page link">About</a>
							</h1>
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb justify-content-center">
									<li class="breadcrumb-item"><a href="/"  title="home page link">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page" title="about page">about</li>
								</ol>
							</nav><!-- /.breadcrumb -->
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</header><!-- /.page-header -->

			<!-- Page Content -->
			<div id="page-content" class="page-content section-tall flush">



			</div><!-- /#page-content -->

		</div><!-- /.container-fluid -->
	</article><!-- /.about -->

{*!------ blocked content ---------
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
	
	<section class="container">
		<div class="row">
			<div class="col-12 offset-xl-1 col-xl-10">
				<div class="block-2 clearfix">
					{$pageContent2}
				</div>
			</div><!-- /.col -->
		</div><!-- /.row -->
	</section><!-- /.container -->
---- /end blocked content ----!*}

{/strip}
{include file="custom/front/footer.tpl"}