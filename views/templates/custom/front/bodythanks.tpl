{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin Thanks Page ==-->
  <article class="thanks">
		<div class="container-fluid position-relative h-above-fold px-0">

			<!-- Page Content -->
			<div id="page-content" class="container">
				<div class="row h-above-fold justify-content-center">
					<!-- Page content column -->
					<section class="col-12 col-md-11 col-lg-9 col-xl-8 align-self-center mt-md-n20">

						<div class="p-30 p-md-40 p-lg-50 bg-light text-center shadow">
							<h1 class="h4 mb-10 font-600 italic">Your submission was successful!</h1>
							<h4 class="h6 font-500">Thanks for your interest {$leadFirstName}.</h4>
							<p class="mb-10 font-body-1 border-after border-gray-after">One of our representatives will get back to you shortly.</p>
							<p class="mt-25 mb-40">If you would like to provide more information to us, please continue to our "Pre-Application" below..</p>
							<button class="btn btn-outline-primary mr-25" title="Go back to previous page" onclick="goBack()">Go Back</button>
							<a class="btn btn-success" href="/preapp/&LeadID={$leadID}" title="Go to Pre-Application page">Pre-Application</a>
						</div>

					</section><!-- /.col -->
				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.four-o-four -->
{/strip}
{include file="custom/front/footer.tpl"}