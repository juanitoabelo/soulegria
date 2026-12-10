{strip}
	<!-- Begin #upgradeModal -->
	<div id="upgradeModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="upgrade-modal" aria-hidden="true">
		<div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-mw-700" role="document">
			<div class="modal-content">

				<!-- modal header -->
				<div class="modal-header">
					<div class="">
						<h5 id="upgrade-modal" class="modal-title">{$CompanyName}</h5>
						<p class="modal-subtitle">Upgrade my free listing!</p>
					</div>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i class="fal fa-times" aria-hidden="true"></i>
					</button>
				</div><!-- /.modal-header -->

				<!-- modal body -->
				<div class="modal-body py-25 px-20">

					<form name="{$FormName}" action="{$FormActionURL}" method="post" autocomplete="on">
						<div class="d-none">
							<input type="hidden" name="ReturnURL" value="{$FormReturnURL}" />
							<input type="hidden" name="CampaignID" value="{$FormCampaignID}" />
							<input type="hidden" name="DoRecaptcha" value="{$RecaptchaSecret}" />
							<input type="hidden" name="pagetype" value="{$pagetype} modal" />
							<input type="hidden" name="pageurl" value="{$PageURL}" />
						</div>
						<div class="row gutters-half">
							<div class="col-12 col-sm-6">
								<label for="{$FormFirstName}-2">First name</label>
								<input type="text" id="{$FormFirstName}-2" name="{$FormFirstName}" placeholder="First name" required />
							</div><!-- /.col -->
							<div class="col-12 col-sm-6">
								<label for="{$FormLastName}-2">Last name</label>
								<input type="text" id="{$FormLastName}-2" name="{$FormLastName}" placeholder="Last name" required />
							</div><!-- /.col -->
							<div class="col-12 col-lg-6">
								<label for="{$FormEmail}-2">Email address</label>
								<input type="email" id="{$FormEmail}-2" name="{$FormEmail}" placeholder="Email address" required />
							</div><!-- /.col -->
							<div class="col-12 col-lg-6">
								<label for="{$FormPhone}-2">Phone number</label>
								<input type="tel" id="{$FormPhone}-2" name="{$FormPhone}" placeholder="Phone number" />
							</div><!-- /.col -->
							<div class="col-12">
								<label for="{$FormComment}-2">Comment</label>
								<textarea id="{$FormComment}-2" name="{$FormComment}" rows="4" placeholder="More about upgrading my free listing.."></textarea>
							</div><!-- /.col -->
							<div class="col-12">
								<div class="g-recaptcha mb-20" data-sitekey="{$RecaptchaKey}" data-theme="light"></div>
								<button class="btn btn-primary px-20" type="submit" name="{$FormSubmit}">SUBMIT</button>
							</div><!-- /.col -->
						</div><!-- /.row -->
					</form>

					<div class="mt-50 text-center">
						<p class="mb-10">
							You may email us directly if you prefer? 
							<a class="d-block" href="mailto:{$CompanyEmail}?subject=Hello, I would like to upgrade my free listing" target="_blank"><i class="fas fa-paper-plane"></i> Email Us</a>
						</p>
						<p class="mb-10">
							Or, you may call us directly at, 
							<a class="d-block" href="tel:{$CompanyPhoneLink}" title="Call {$CompanyName}"><i class="fas fa-mobile-alt"></i> {$CompanyPhone}</a>
						</p>
						<p class="italic">Thank you for your interest!</p>
					</div>

				</div><!-- /modal-body -->

			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /#upgradeModal -->
{/strip}