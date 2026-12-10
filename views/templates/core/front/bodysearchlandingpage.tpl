{assign var="pagetype" value=$ListingPageFree}
{include file="custom/front/headerlisting.tpl"}
{strip}

	<!--== Begin {$ListingPageFree} ==-->
	<section id="" class="container-fluid px-0">
		<div class="row justify-content-center">
			<div class="col-12 align-self-center">
				<!-- breadcrumb -->
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb justify-content-center mb-0">
						<li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li>
						<li class="breadcrumb-item active" aria-current="page" name="{$listingTitle}">
							<span class="d-sm-none">{$listingTitle|truncate:30:'..':true}</span>
							<span class="d-none d-sm-inline">{$listingTitle}</span>
						</li>
					</ol>
				</nav>
			</div><!-- /.col -->
		</div><!-- /.row -->
	</section><!-- /.container -->

	<!--== {$ListingPageFree} ==-->
	<article id="listing_free" class="section container-fluid px-0">
		<div class="row">
			<div class="col-12">

				<!-- header/title -->
				<div class="border-bottom border-gray-t5 shadow-sm">
					<div class="container">
						<h1 class="mb-0">
							<a class="" href="{$listingURL}" title="{$listingTitle}">
							<span class="d-block h2 mb-8">{$listingTitle}</span>
							<span class="d-block h6 mb-10 font-600 text-muted">{$listingCity}, {$listingState}</span>
							</a>
						</h1>
					</div><!-- /.container -->
				</div><!-- /header/title -->

				<div class="container">
					<div class="row gutters-md-0 shadow-sm">

						<!-- listing logo -->
						<div class="col-12 col-md-4-half col-xl-4">
							<img class="lazyload cover-full h-auto h-md-250px h-lg-350px h-xl-375px border border-gray-t5 border-top-0 border-md-right-0" src="/img/1px.png" data-src="{$listingLogo}" alt="{$listingTitle} logo" />
						</div><!-- /.col -->

						<!-- listing map -->
						<div class="col-12 col-md-7-half col-xl-8">
							<div class="embed-responsive embed-responsive-16by9 h-md-250px h-lg-350px h-xl-375px border border-gray-t5 border-top-0">
								<iframe class="lazyload embed-responsive-item" data-src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA43LRXJGfjngm9v9uqZAo9LwnhbI3Hbrk&q={$listingAddress}" allowfullscreen></iframe>
							</div><!-- /.embed-responsive -->
						</div><!-- /.col -->

					</div><!-- /.row -->
				</div><!-- /.container -->

				<!-- request more info -->
				<div class="mt-40 py-20 bg-secondary shadow-sm">
					<div class="container">
						<a class="d-block font-body-4 font-700 text-center text-white text-dark-hover" href="#moreInfoModal" data-toggle="modal">
							<span class="">Request <span class="font-800">More Info</span> About</span> <br class="" />
							<span class="italic">{$listingTitle}</span>
						</a>
					</div><!-- /.container -->
				</div><!-- /header/title -->

				<!-- Is this your listing? -->
				<div class="container mt-40">
					<a class="d-block font-600 italic text-center text-primary-s1 text-dark-hover" href="#upgradeModal" data-toggle="modal">
						<span class="font-body-6 font-700">Is this your listing?</span> <br class="" />
						<span class="font-body-2">Contact {$CompanyName}</span> <br class="" />
						<span class="font-body-2">to UPGRADE your listing today!</span>
					</a>
				</div><!-- /.container -->

			</div><!-- /.col -->
		</div><!-- /.row -->
	</article><!-- /.container-fluid -->
{/strip}
{include file="custom/front/footerlisting.tpl"}