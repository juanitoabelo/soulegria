{strip}

	<form id="{$FormName}" name="{$FormName}" action="{$FormActionURL}" method="post" autocomplete="on">
		<!-- hidden fields -->
		<div class="d-none">
			<!-- for PreApp: change 'ReturnURL' value to /preapp/ vs. /thanks/ -->
			<input type="hidden" name="PreApp" value="1" />
			<input type="hidden" name="ReturnURL" value="{$THEFULLURL}preapp/" />
			<input type="hidden" name="CampaignID" value="{$FormCampaignID}" />
			<input type="hidden" name="DoRecaptcha" value="{$RecaptchaSecret}" />
			<input type="hidden" name="LeadSource" value="{$pagetype}" />
			<input type="hidden" name="SourceURL" value="{$PageURL}" />
			<!-- spam prevention -->
			<input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off" />
			<input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off" />
		</div>

		<div class="row gutters-half">

			<!-- first name -->
			<div class="col-12 col-md-6">
				<label class="">First name</label>
				<input type="text" name="{$FormFirstName}" placeholder="First name" maxlength="15" pattern="[- A-Za-z]+" required />
			</div><!-- /.col -->

			<!-- last name -->
			<div class="col-12 col-md-6">
				<label class="">Last name</label>
				<input type="text" name="{$FormLastName}" placeholder="Last name" maxlength="20" pattern="[- A-Za-z]+" required />
			</div><!-- /.col -->

			<!-- email address -->
			<div class="col-12 {if $ContactPage neq ''}col-md-6 col-lg-12 col-xl-6{else}col-lg-6{/if}">
				<label class="">Email address</label>
				<input type="email" name="{$FormEmail}" placeholder="Email address" required />
			</div><!-- /.col -->

			<!-- phone number -->
			<div class="col-12 {if $ContactPage neq ''}col-md-6 col-lg-12 col-xl-6{else}col-lg-6{/if}">
				<label class="">Phone number</label>
				<input type="tel" name="{$FormPhone}" placeholder="Phone number" pattern="[^A-Za-z]+" />
			</div><!-- /.col -->

			<!-- comment -->
			<div class="col-12">
				<label class="">Comment</label>
				<textarea name="{$FormComment}" rows="4" placeholder="Comment.. (please do not place links in this field, as the submission will be rejected by our server)" maxlength="750"></textarea>
			</div><!-- /.col -->

			<!-- recaptcha/submit -->
			<div class="col-12 mt-20">
				<div class="g-recaptcha mb-20" data-sitekey="{$RecaptchaKey}" data-theme="light"></div>
				<button class="btn btn-primary px-20" type="submit" name="{$FormSubmit}">SUBMIT</button>
			</div><!-- /.col -->

		</div><!-- /.row -->
	</form><!-- /form -->
{/strip}