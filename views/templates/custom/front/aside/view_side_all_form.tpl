{strip}
{literal}
<style type="text/css">
	.sidebar-content .sidebar-form{padding:2.5rem 2rem}
	@media (min-width:768px) and (max-width:991.98px) {
		.sidebar-content .sidebar-form{padding:3rem 4rem}
	}
	@media (min-width:992px) {
		.sidebar-content .sidebar-form{padding:2.5rem 1.5rem}
		.sidebar-content .sidebar-form .g-recaptcha{transform:scale(.84,.90);margin-left:-2.2rem}
		.sidebar-content .sidebar-form .g-recaptcha>div{width:300px!important}
	}
	@media (min-width:1200px) {
		.sidebar-content .sidebar-form .g-recaptcha{transform:scale(.785,.90);margin-left:-2.9rem}
	}
</style>
{/literal}

	<!-- Sidebar form -->
	<div class="sidebar-content">
		<h5 class="title"><a href="javascript:void(0)" name="Contact us form">Contact us</a></h5>

		<div class="sidebar-form border">

			<iframe src="https://link.godappr.io/widget/form/Wsy59kt7q4ZGIIMKrNng" style="width:100%;height:100%;border:none;border-radius:4px" id="inline-Wsy59kt7q4ZGIIMKrNng" data-trigger-type="alwaysShow" data-trigger-value="" data-activation-type="alwaysActivated" data-activation-value="" data-deactivation-type="neverDeactivate" data-deactivation-value="" data-form-name="Contact Us Form - Soulegria" data-height="692" data-layout-iframe-id="inline-Wsy59kt7q4ZGIIMKrNng" data-form-id="Wsy59kt7q4ZGIIMKrNng" title="Contact Us Form - Soulegria"> </iframe>	
			
			<!-- Begin form -->
			<form name="{$FormName}" action="{$FormActionURL}" method="post" autocomplete="on" class="d-none">
				<!-- hidden fields -->
				<div class="d-none">
					<!-- for PreApp: change 'ReturnURL' value to /preapp/ vs. /thanks/ -->
					<input type="hidden" name="PreApp" value="1" />
					<input type="hidden" name="ReturnURL" value="{$THEFULLURL}thanks/" />
					<input type="hidden" name="CampaignID" value="{$FormCampaignID}" />
					<input type="hidden" name="DoRecaptcha" value="{$RecaptchaSecret}" />
					<input type="hidden" name="LeadSource" value="{$pagetype} sidebar" />
					<input type="hidden" name="SourceURL" value="{$PageURL}" />
					<!-- spam prevention -->
					<input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off" />
					<input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off" />
				</div>

				<div class="row gutters-half">

					<!-- first name -->
					<div class="col-12 col-sm-6 col-lg-12">
						<label for="{$FormFirstName}">First name</label>
						<input type="text" name="{$FormFirstName}" placeholder="First name" maxlength="15" pattern="[- A-Za-z]+" required />
					</div><!-- /.col -->

					<!-- last name -->
					<div class="col-12 col-sm-6 col-lg-12">
						<label for="{$FormLastName}">Last name</label>
						<input type="text" name="{$FormLastName}" placeholder="Last name" maxlength="20" pattern="[- A-Za-z]+" required />
					</div><!-- /.col -->

					<!-- email address -->
					<div class="col-12">
						<label for="{$FormEmail}">Email address</label>
						<input class="font-lg-14" type="email" name="{$FormEmail}" placeholder="Email address" required />
					</div><!-- /.col -->

					<!-- phone number -->
					<div class="col-12">
						<label for="{$FormPhone}">Phone number</label>
						<input type="tel" name="{$FormPhone}" placeholder="Phone number" pattern="[^A-Za-z]+" />
					</div><!-- /.col -->

					<!-- comment -->
					<div class="col-12">
						<label for="{$FormComment}">Comment</label>
						<textarea class="d-lg-none" name="{$FormComment}" rows="4" placeholder="Comment.. (please do not place links in this field, as the submission will be rejected by our server)" maxlength="750"></textarea>
						<textarea class="d-none d-lg-block font-lg-14" name="{$FormComment}" rows="6" placeholder="Comment.." maxlength="750"></textarea>
					</div><!-- /.col -->

					<!-- recaptcha/submit -->
					<div class="col-12">
						<div class="g-recaptcha mb-20" data-sitekey="{$RecaptchaKey}" data-theme="light"></div>
						<button class="btn btn-primary px-20" type="submit" name="{$FormSubmit}">SUBMIT</button>
					</div><!-- /.col -->

				</div><!-- /.row -->
			</form><!-- /form -->

		</div><!-- /.sidebar-form -->

	</div><!-- /.sidebar-content -->
{/strip}