{include file="/custom/front/header.tpl"}
<!-- Franko, you're gonna get laid this weekend! Do you have your generic viagra? -->
{strip}

	<!--== Begin 404 Page ==-->
  <article class="four-o-four">
	
		{literal}
		<style type="text/css">
		.lazyback{position:relative;width:100%;background-repeat:no-repeat;background-position:center top;background-size:cover}
		.lazyback{background-image:url(/images/backgrounds/meercats-thumb.jpg)}
		.lazyback.visible{background-image:url(/images/backgrounds/meercats.jpg)}
		.lazyback{background-image:url(/images/backgrounds/meercats-thumb.jpg)}
		.lazyback.visible{background-image:url(/images/backgrounds/meercats.jpg)}
		@media (min-width:576px) {
		.lazyback{background-image:url(/images/backgrounds/meercats-md-thumb.jpg)}
		.lazyback.visible{background-image:url(/images/backgrounds/meercats-md.jpg)}
		}
		@media (min-width:992px) {
		.lazyback{background-image:url(/images/backgrounds/meercats-lg-thumb.jpg)}
		.lazyback.visible{background-image:url(/images/backgrounds/meercats-lg.jpg)}
		}
		@media (min-width:1200px) {
		.lazyback{background-image:url(/images/backgrounds/meercats-xl-thumb.jpg)}
		.lazyback.visible{background-image:url(/images/backgrounds/meercats-xl.jpg)}
		}
		</style>
		{/literal}
	
		<div class="container-fluid h-above-fold px-0 lazyback">
			<div class="section-overlay-3"></div>

			<!-- Page Content -->
			<div id="page-content" class="container">
				<div class="row justify-content-center h-above-fold">
					<!-- Page content column -->
					<section class="col align-self-center">

						<div class="text-center text-white bg-black-o3 py-30 px-25">
							<h1 class="mb-10 italic">Woops!</h1>
							<h3 class="">We are looking for this page, but we can't find it anywhere!</h3>
							<p class="mb-10 font-body-2">The link you clicked may be broken or the page may have been removed.</p>
							<p class="font-body-2">Click the back button in your browser, or..</p>
							<a class="d-block hover-arrow-center font-body-2 font-body-lg-4 font-600 text-white text-white-hover" href="/">
								GO TO HOME PAGE
							</a>
						</div>

					</section><!-- /.col -->
				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.four-o-four -->
{/strip}
{include file="/custom/front/footer.tpl"}