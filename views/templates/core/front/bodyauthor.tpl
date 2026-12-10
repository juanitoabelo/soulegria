{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$AuthorPage} ==-->
  <article class="author">
		<div class="container-fluid px-0">

			<!-- Page header -->
			<header class="page-header section section-md-tall flush">
				<div class="container">
					<div class="row justify-content-center">
						<div class="col-12 align-self-center">
							<h1 class="text-center mb-10">
								<a class="text-dark-hover" href="{$userURL}"  name="page link">About {$userFullName}</a>
							</h1>
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb justify-content-center">
									<li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page" name="{$userFullName}">
										<span class="d-sm-none">
											{$userFullName|truncate:30:'..':true}
										</span>
										<span class="d-none d-sm-inline">{$userFullName}</span>
									</li>
								</ol>
							</nav><!-- /.breadcrumb -->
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

							<div class="row align-items-md-stretch">

								<!-- user profile image -->
								<div class="col-12 col-md-4 col-xl-3-half mb-30">
									<img class="lazyload cover-full border border-w-3 h-325px h-sm-475px h-md-200px" src="/img/1px.png" data-src="{$userImage}" alt="{$userFullName}" />
								</div><!-- /.col -->

								<!-- meta content -->
								<div class="col-12 col-md-8 col-xl-8-half mb-30 d-md-flex flex-md-column align-items-md-stretch">
									<div class="meta">
										<h5 class="text-uppercase mt-0 mb-5">{$userFullName}</h5>
										<p class="font-body-1 font-600 italic text-muted mb-0">
											{if $userJobTitle neq ''}{$userJobTitle}
											{else}{if $authorList|count gte 1}Content Writer{else}Website User{/if}
											{/if}<!-- /$userJobTitle neq '' -->
										</p>
										<!-- social icons -->
										<div class="btn-group social mt-10" aria-label="social media icons" role="group">
											<!-- twitter -->
											<a class="btn bg-twitter-hover" href="{$userTwitter}" name="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
											<!-- instagram -->
											<a class="btn bg-instagram-gradient-hover" href="{$userInstagram}" name="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
											<!-- facebook -->
											<a class="btn bg-facebook-hover" href="{$userFacebook}" name="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a>
											<!-- linkedin -->
											<a class="btn bg-linkedin-hover" href="{$userLinkedIn}" name="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
											<!-- email -->
											<a class="btn bg-email-hover" href="mailto:{$userEmail}?subject=Hello {$userFullName}" name="email link" type="button" target="_blank" ><i class="fas fa-paper-plane"></i></a>
										</div><!-- /.btn-group.social -->
									</div><!-- /.meta -->

									{if $authorList|count gte 1}
									<!-- text box -->
									<div class="text-box d-none d-md-block mt-auto mr-15 mb-0 p-20 text-center bg-light">
										<h5 class="my-0 font-heading--12 font-600">
											<a class="" href="{$userURL}Articles/" title="Latest by {$userFullName}">View {$userFirstName}'s latest articles</a>
										</h5>
									</div><!-- /.text-box -->
									{/if}
								</div><!-- /.col -->

								<!-- content from text-editor -->
								<div class="col-12">
									<div class="clearfix">
										{$userBio}
									</div>
								</div><!-- /.col -->
							</div><!-- /.row -->
						</div><!-- /.page-content -->
					</section><!-- /.col -->

					<!-- Sidebar content column -->
					<aside class="col-auto col-lg-w-300px">

						<!-- Sidebar latest by author (carousel, card-lg) -->
						{if $authorList|count gte 1}
						<div class="sidebar-content">
							<h5 class="title">
								<a href="{$userURL}Articles/" name="Latest by {$userFullName}">
									Latest by {$userFullName}
								</a>
							</h5>
							<div id="sidebarCarousel-1" class="carousel slide mb-70" data-ride="carousel">
								<!-- carousel indicators -->
								<ol class="carousel-indicators bottom-n30 mb-0">
									{foreach from=$authorList item=blogPostItem}
									<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-1" data-slide-to="{$blogPostItem@index}"></li>
									{/foreach}
								</ol>
								<div class="carousel-inner">
									{foreach from=$authorList item=blogPostItem}
										{include file="custom/front/aside/view_side_all_carousel.tpl"}
									{/foreach}
								</div><!-- /.carousel-inner -->
							</div><!-- /.carousel -->
						</div><!-- /.sidebar-content -->

						{else}

						{include file="custom/front/aside/view_side_author_carousel.tpl"}

						{/if}<!-- /$authorList|count gte 1 -->

						{if $AuthorTwitterDisplay neq 'd-none'}
						<!-- Twitter feed widget -->
						<div class="{$AuthorTwitterDisplay} sidebar">
						{include file="custom/front/aside/view_side_author_twitter_feed.tpl"}
						</div>
						{/if}
					</aside><!-- /.col-auto -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.author -->
{/strip}
{include file="custom/front/footer.tpl"}