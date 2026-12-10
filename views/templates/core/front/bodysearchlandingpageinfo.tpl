{assign var="pagetype" value=$ListingPagePrem}
{include file="custom/front/headerlisting.tpl"}
{strip}

	<!--== Begin {$ListingPagePrem} ==-->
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

	<!--== {$ListingPagePrem} ==-->
	<article id="listing_prem" class="section container-fluid px-0">
		<div class="row">
			<div class="col-12">

				<!-- header/title -->
				<div class="border-bottom border-gray-t5 shadow-sm">
					<div class="container">
						<h1 class="mb-0">
							<a class="" href="{$listingURL}" title="{$listingTitle}">
							<span class="d-block h3 mb-8">{$listingTitle}</span>
							<span class="d-block h6 mb-10 font-600 text-muted">{$listingCity}, {$listingState}</span>
							</a>
						</h1>
					</div><!-- /.container -->
				</div><!-- /header/title -->

				<div class="container">
					<div class="row gutters-md-0 shadow-sm">

						<!-- Listing logo -->
						<div class="col-12 col-md-4-half col-xl-4">
							<img class="lazyload cover-full h-auto h-md-250px h-lg-350px h-xl-375px border border-gray-t5 border-top-0 border-md-right-0" src="/img/1px.png" data-src="{$listingLogo}" alt="{$listingTitle} logo" />
						</div><!-- /.col -->

						<!-- Listing map -->
						<div class="col-12 col-md-7-half col-xl-8">
							<div class="embed-responsive embed-responsive-16by9 h-md-250px h-lg-350px h-xl-375px border border-gray-t5 border-top-0">
								<iframe class="lazyload embed-responsive-item" data-src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA43LRXJGfjngm9v9uqZAo9LwnhbI3Hbrk&q={$listingAddress}" allowfullscreen></iframe>
							</div><!-- /.embed-responsive -->
						</div><!-- /.col -->

					</div><!-- /.row -->
				</div><!-- /.container -->

				<!-- About info -->
				<div class="my-40 py-30 shadow-sm text-center bg-secondary text-white">
					<div class="container">
						<p class="mb-0 font-body-8 font-700 letter-spacing-2-0">ABOUT</p>
						<h3 class="h5 mb-0 font-600 italic">{$listingTitle}</h3>
					</div><!-- /.container -->
				</div><!-- /header/title -->

				<div class="container">
					<div class="row">
						<div class="col-12">
							<div class="content clearfix">
								{$listingContent}
							</div>
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.container -->

				<!-- Contact info -->
				<div class="my-40 py-30 shadow-sm text-center bg-primary text-white">
					<div class="container">
						<p class="mb-0 font-body-8 font-700 letter-spacing-2-0">CONTACT</p>
						<h3 class="h5 mb-0 font-600 italic">{$listingTitle}</h3>
					</div><!-- /.container -->
				</div><!-- /header/title -->

				<div class="container">
					<div class="row">
						<div class="col-12">
							<div class="contact clearfix">

								<ul class="separator-list list-inline text-center">
									<li class="font-body-2">
										<a class="text-secondary-s2" href="tel:+1-{$listingPhone}" title="Call {$listingTitle}"><i class="fad fa-phone mr-6"></i>
										{$listingPhone}
										</a>
									</li>
									<li class="font-body-2">
										<a class="text-secondary-s2" href="{$listingWebsite}" target="_blank"><i class="fad fa-globe-americas mr-6"></i>
										Website link
										</a>
									</li>
								</ul>

								<ul class="li-none text-center">
									<li class="font-body-1">
										<a class="text-secondary-s2" href="https://www.google.com/maps/place/{$listingStreet|replace:' ':'+'},{$listingCity|replace:' ':'+'},{$listingState|replace:' ':'+'}+{$listingZip}" target="_blank">
											<i class="fad fa-map-marker-alt mr-6"></i>
											{$listingStreet}, <br class="" />
											{$listingCity}, {$listingState} {$listingZip}
										</a>
									</li>
								</ul>

								{if $hasSocial}
								<!-- social icons -->
								<div class="text-center mb-60">
									<div class="btn-group social" aria-label="social media icons" role="group">
										{if $listingFacebook neq ''}
										<a class="btn" href="{$listingFacebook}" name="facebook link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-facebook"></i></a>
										{/if}
										{if $listingTwitter neq ''}
										<a class="btn" href="{$listingTwitter}" name="twitter link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-twitter"></i></a>
										{/if}
										{if $listingInstagram neq ''}
										<a class="btn" href="{$listingInstagram}" name="instagram link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-instagram"></i></a>
										{/if}
										{if $listingYouTube neq ''}
										<a class="btn" href="{$listingYouTube}" name="youtube link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-youtube"></i></a>
										{/if}
										{if $listingLinkedIn neq ''}
										<a class="btn" href="{$listingLinkedIn}" name="linkedin link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-linkedin-in"></i></a>
										{/if}
									</div><!-- /.btn-group.social -->
								</div>
								{/if}{* /if $hasSocial *}

							</div><!-- /.contact -->
						</div><!-- /.col -->

						<!-- Request info -->
						<div class="col-12 offset-md-1 col-md-10 offset-lg-2 col-lg-8">
							<div class="border border-gray-t5">

								<div id="request_info" class="p-20 pb-30">
									<span class="btn btn-block bg-secondary text-white mb-20 font-body--1">Request Pricing & Info</span>

									<!-- begin form -->
									<form id="" class="" name="{$FormName}" action="{$FormActionURL}" method="post" autocomplete>
										<div class="d-none">
											<input type="hidden" name="ReturnURL" value="{$FormReturnURL}" />
											<input type="hidden" name="CampaignID" value="{$FormCampaignID}" />
											<input type="hidden" name="DoRecaptcha" value="{$RecaptchaSecret}" />
											<input type="hidden" name="pagetype" value="{$pagetype}" />
											<input type="hidden" name="pageurl" value="{$PageURL}" />
										</div>

										<div class="row">

											<div class="col-12 col-md-6">
												<input class="bg-white" type="text" name="{$FormFirstName}" placeholder="First name *" required />
											</div><!-- /.col -->

											<div class="col-12  col-md-6">
												<input class="bg-white" type="text" name="{$FormLastName}" placeholder="Last name *" required />
											</div><!-- /.col -->

											<div class="col-12 col-md-6">
												<input class="bg-white" type="email" name="{$FormEmail}" placeholder="Email address *" required />
											</div><!-- /.col -->

											<div class="col-12 col-md-6">
												<input class="" type="tel" name="{$FormPhone}" placeholder="Phone number" />
											</div><!-- /.col -->

											<div class="col-12">
												<input class="" type="number" name="myAge" placeholder="Your age" min="18" max="60" />
											</div><!-- /.col -->

											<div class="col-12">
												<select class=" italic" name="myCountry">
													<option value="">— Choose country —</option>
													<option value="Choice1">United States</option>
													<option value="Choice2">Canada</option>
													<option value="Choice3">Australia</option>
													<option value="Choice4">Great Britain (UK)</option>
												</select>
											</div><!-- /.col -->

											<div class="col-12 col-md-6">
												<input class="" type="text" name="Street" placeholder="Street address" />
											</div><!-- /.col -->

											<div class="col-12 col-md-6">
												<input class="" type="text" name="City" placeholder="City" />
											</div><!-- /.col -->

											<div class="col-12 col-md-6">
												<input class="" type="email" name="State" placeholder="State" />
											</div><!-- /.col -->

											<div class="col-12 col-md-6">
												<input class="" type="tel" name="Zip" placeholder="Zip code" />
											</div><!-- /.col -->

											<div class="col-12">
												<select class=" italic" name="myEducation">
													<option value="">— Highest level of education —</option>
													<option value="Choice1">High School - Not finished</option>
													<option value="Choice2">High School - Diploma/GED</option>
													<option value="Choice3">Trade/Craft - Certificate</option>
													<option value="Choice4">College - Some college</option>
													<option value="Choice5">College - Associate's Degree</option>
													<option value="Choice6">College - Less than 4 years</option>
													<option value="Choice7">College - Bachelor's Degree</option>
													<option value="Choice8">College - Master's Degree</option>
													<option value="Choice9">College - Doctorate Degree</option>
												</select>
											</div><!-- /.col -->

											<div class="col-12">
												<textarea class="" name="{$FormComment}" rows="4" cols="50" placeholder="Tell us about your goals.."></textarea>
											</div><!-- /.col -->

											<div class="col-12">
												<div class="g-recaptcha" data-sitekey="{$RecaptchaKey}" data-theme="light"></div>
											</div><!-- /.col -->

											<div class="col-12 col-md-6">
												<button class="btn btn-md btn-block btn-primary mt-30" type="submit" name="Submit">Submit info</button>
											</div><!-- /.col -->

										</div><!-- /.form-row -->
									</form><!-- /form -->
								</div><!-- /#request_info -->

							</div><!-- /.border -->
						</div><!-- /.col -->

					</div><!-- /.row -->
				</div><!-- /.container -->

			</div><!-- /.col -->
		</div><!-- /.row -->
	</article><!-- /.container-fluid -->
{/strip}
{include file="custom/front/footerlisting.tpl"}