{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$ContactPage} ==-->
  <article class="contact">
		<div class="container-fluid px-0">

			<!-- Page header -->
			<header class="page-header section-tall flush">
				<div class="container">
					<div class="row justify-content-center h-xl-125px">
						<div class="col-12 align-self-center">
							<h1 class="text-center mb-10">
								<a class="text-dark-hover" href="/contact/" title="contact page link">Contact Us</a>
							</h1>
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb justify-content-center">
									<li class="breadcrumb-item"><a href="/" title="home page link">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page" title="contact page">Contact</li>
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
						<div class="page-content mb-0">

							<div class="border shadow-sm py-30 px-20">

								<iframe src="https://link.godappr.io/widget/form/Wsy59kt7q4ZGIIMKrNng" style="width:100%;height:100%;border:none;border-radius:4px" id="inline-Wsy59kt7q4ZGIIMKrNng" data-trigger-type="alwaysShow" data-trigger-value="" data-activation-type="alwaysActivated" data-activation-value="" data-deactivation-type="neverDeactivate" data-deactivation-value="" data-form-name="Contact Us Form - Soulegria" data-height="692" data-layout-iframe-id="inline-Wsy59kt7q4ZGIIMKrNng" data-form-id="Wsy59kt7q4ZGIIMKrNng" title="Contact Us Form - Soulegria"> </iframe>
								<!-- Begin form -->
								{*!-- include file="custom/front/view_form_initial_all_page.tpl" --!*}

							</div><!-- /.border -->

						</div><!-- /.page-content -->
					</section><!-- /.col -->


					<!-- Sidebar content column -->
					<aside class="col-auto w-100 col-lg-w-300px">

						<div class="d-none d-lg-block">
							<h5 class="title">
								<a href="javascript:void(0)" title="Get in touch">Get in touch</a>
							</h5>
							<ul class="nav icon-list flex-column mb-10 mb-lg-0">
								<li class="nav-item phone">Phone
									<a class="nav-link" href="tel:{$CompanyPhoneLink}" title="phone link">{$CompanyPhone}</a>
								</li>
								<li class="nav-item address">Address
									<a class="nav-link" href="{$CompanyMapLink}" title="location map link" target="_blank">
										{$CompanyStreet} <br class="" />
										{$CompanyCity}, {$CompanyState} {$CompanyZip}
									</a>
								</li>
							</ul><!-- /.nav -->

							<!-- social icons -->
							<div class="btn-group social mt-30" aria-label="social media icons" role="group">
								{if $FacebookURL neq ''}
								<a class="btn text-white-hover bg-facebook-hover" href="{$FacebookURL}" title="facebook link" type="button"
								target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a>
								{/if}
								{if $TwitterURL neq ''}
								<a class="btn text-white-hover bg-twitter-hover" href="{$TwitterURL}" title="twitter link" type="button"
								target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
								{/if}
								{if $InstagramURL neq ''}
								<a class="btn text-white-hover bg-instagram-gradient-hover" href="{$InstagramURL}" title="instagram link" type="button"
								target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
								{/if}
								{if $YouTubeURL neq ''}
								<a class="btn text-white-hover bg-youtube-hover" href="{$YouTubeURL}" title="youtube link" type="button"
								target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
								{/if}
								{if $PinterestURL neq ''}
								<a class="btn text-white-hover bg-pinterest-hover" href="{$PinterestURL}" title="pinterest link" type="button"
								target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest"></i></a>
								{/if}
								{if $LinkedinURL neq ''}
								<a class="btn text-white-hover bg-linkedin-hover" href="{$LinkedinURL}" title="linkedin link" type="button"
								target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
								{/if}
							</div><!-- /.btn-group.social -->
						</div><!-- /.sidebar-content -->

					</aside><!-- /.col-auto -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->

			<!-- Page map -->
			<div class="bg-gray-s6">
				<!-- map widget -->
				<div class="sidebar-map h-400px h-xl-500px">
					<iframe class="lazyload d-block w-100 h-100" data-src="{$CompanyMap}" title="{$CompanyName} Google Map" frameborder="0" webkitallowfullscreen allowfullscreen></iframe>
				</div>
			</div><!-- /.sidebar-content -->

		</div><!-- /.container-fluid -->
	</article><!-- /.contact -->
{/strip}
{include file="custom/front/footer.tpl"}