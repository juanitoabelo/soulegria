{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin Technical Brief ==-->
  <article id="page-content" class="brief">
	
		{literal}
		<style type="text/css">
			.brief .banner{padding:4rem 1.5rem}
			@media (min-width:768px){.brief .banner{padding:4rem 3rem}}
			@media (min-width:992px){.brief .banner{padding:5rem 3rem}}
			@media (min-width:1200px){.brief .banner{padding:6rem 3rem}}
			.brief .form_wrap{border:1px solid var(--gray_t5);padding:3rem 2rem}
			.brief .form_wrap .fa-horizontal-rule{top:.4rem;line-height:.35}
			.brief .form_wrap .fal.fa-horizontal-rule{right:.075rem;font-size:1.4rem}
			.brief .form_wrap .far.fa-horizontal-rule{right:.25rem;font-size:1.5rem}
			.brief .form_wrap .fas.fa-horizontal-rule{right:.4rem;font-size:1.6rem}
			.brief .form_wrap hr{margin:2rem 0 3rem;border-top:2px solid var(--gray_t5)}
			.brief form input:not([type="checkbox"]),.brief form select{height:44px}
			.brief form input,.brief form select,.brief form textarea{margin-bottom:2rem}
			.brief form input[type="checkbox"]{margin:0 .5rem 0 0}
			.brief form input[type="checkbox"]+label{display:inline;margin:0;font-size:1.45rem;font-style:italic}
			.brief form h6.separator{margin:2rem 0 0;font-size:1.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.05rem;color:var(--primary)}
			.brief form .separator+hr{margin:0 0 3rem;border-top-color:var(--primary_t2)}
			.brief form .btn.bg-success-hover:hover{border-color:var(--success);background-color:var(--success)}
			@media (min-width:576px){.brief form input[type="checkbox"]{margin-right:1rem}}
		</style>
		{/literal}

		<div class="container-fluid px-0">

			<!-- Header/Title -->
			<header class="banner bg-light-2 shadow-sm">
				<div class="container section flush">
					<div class="row justify-content-center">
						<div class="col-12 align-self-center text-center">
							<h1 class="">
								<span class="d-block h2 my-0 text-uppercase">Technical Brief</span>
							</h1>
							<p class="font-md-18">
								Please complete your company information <br class="d-md-none" />in form below.
							</p>
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</header><!-- /.banner -->

			<!-- Page Content -->
			<div class="container section">
				<div class="row">

					<section class="col-12 offset-lg-half col-lg-11 offset-xl-1 col-xl-10">

						<!-- Begin Technical Brief -->
						<div class="form_wrap shadow-sm">

							<div class="mb-30 mb-lg-40 text-center">
								<h4 class="d-inline-block mr-10 mb-0 italic text-primary">Technical</h4>
								<div class="d-inline-block text-primary">
									<i class="d-block fal fa-horizontal-rule"></i>
									<i class="d-block far fa-horizontal-rule"></i>
									<i class="d-block fas fa-horizontal-rule"></i>
								</div>
								<h4 class="d-inline-block mb-0 italic text-primary">Brief</h4>
								<h5 class="text-gray-s3 font-600">Company Information</h5>
							</div>

							<!-- Tech Brief Form -->
							<form class="tech_brief" name="{$FormName}" action="{$FormActionURL}" method="post" autocomplete="off">
								<div class="d-none">
									<input type="hidden" name="ReturnURL" value="/brief/" />
									<input type="hidden" name="CampaignID" value="{$FormCampaignID}" />
									<input type="hidden" name="DoRecaptcha" value="{$RecaptchaSecret}" />
									<input type="hidden" name="ShippingCountry" value="United States" />
									<input type="hidden" name="WorkPhone" value="{$leadDetails.HomePhone}" />
								</div>

								<div class="row gutters-half gutters-lg-10">

									<!--== CONTACT INFO ==-->
									<div class="col-12">
										<h6 class="separator">Contact Info</h6>
										<hr class="" />
									</div>

									<!-- Company Name -->
									<div class="col-12 col-md-6">
										<label class="">Company Name</label>
										<input type="text" name="FirstName" placeholder="" required />
									</div>

									<!-- Company Slogan -->
									<div class="col-12 col-md-6">
										<label class="">Company Slogan</label>
										<input type="text" name="LastName" placeholder="Like a good neighbor, State Farm is there" />
									</div>

									<!-- Company Description -->
									<div class="col-12">
										<label class="">Company Description</label>
										<textarea name="InsuranceProvider" rows="4" placeholder="Description of 500 characters max.." maxlength="500"></textarea>
									</div><!-- /.col -->

									<!-- Street Address -->
									<div class="col-12">
										<label class="">Street Address</label>
										<input type="text" name="ShippingAddress1" placeholder="123 Maple St" required />
									</div>

									<!-- City -->
									<div class="col-12 col-md-5">
										<label class="">City</label>
										<input type="text" name="ShippingCity" placeholder="" required />
									</div><!-- /.col -->

									<!-- State -->
									<div class="col-12 col-md-3-half">
										<label class="">State</label>
											<select name="ShippingState" required>
												<option value="">– Select –</option>
												<option value="AL">Alabama</option>
												<option value="AK">Alaska</option>
												<option value="AZ">Arizona</option>
												<option value="AR">Arkansas</option>
												<option value="CA">California</option>
												<option value="CO">Colorado</option>
												<option value="CT">Connecticut</option>
												<option value="DE">Delaware</option>
												<option value="FL">Florida</option>
												<option value="GA">Georgia</option>
												<option value="HI">Hawaii</option>
												<option value="ID">Idaho</option>
												<option value="IL">Illinois</option>
												<option value="IN">Indiana</option>
												<option value="IA">Iowa</option>
												<option value="KS">Kansas</option>
												<option value="KY">Kentucky</option>
												<option value="LA">Louisiana</option>
												<option value="ME">Maine</option>
												<option value="MD">Maryland</option>
												<option value="MA">Massachusetts</option>
												<option value="MI">Michigan</option>
												<option value="MN">Minnesota</option>
												<option value="MS">Mississippi</option>
												<option value="MO">Missouri</option>
												<option value="MT">Montana</option>
												<option value="NE">Nebraska</option>
												<option value="NV">Nevada</option>
												<option value="NH">New Hampshire</option>
												<option value="NJ">New Jersey</option>
												<option value="NM">New Mexico</option>
												<option value="NY">New York</option>
												<option value="NC">North Carolina</option>
												<option value="ND">North Dakota</option>
												<option value="OH">Ohio</option>
												<option value="OK">Oklahoma</option>
												<option value="OR">Oregon</option>
												<option value="PA">Pennsylvania</option>
												<option value="RI">Rhode Island</option>
												<option value="SC">South Carolina</option>
												<option value="SD">South Dakota</option>
												<option value="TN">Tennessee</option>
												<option value="TX">Texas</option>
												<option value="UT">Utah</option>
												<option value="VT">Vermont</option>
												<option value="VA">Virginia</option>
												<option value="WA">Washington</option>
												<option value="WV">West Virginia</option>
												<option value="WI">Wisconsin</option>
												<option value="WY">Wyoming</option>
											</select>
									</div><!-- /.col -->

									<!-- Zip Code -->
									<div class="col-12 col-md-3-half">
										<label class="">Zip Code</label>
										<input type="text" name="ShippingZip" placeholder="" required />
									</div><!-- /.col -->

									<div class="w-100"></div>

									<!-- Company Phone -->
									<div class="col-12 col-md-6">
										<label class="">Company Phone</label>
										<input type="tel" name="HomePhone" placeholder="xxx-xxx-xxxx" required />
									</div><!-- /.col -->

									<!-- Other Phone -->
									<div class="col-12 col-md-6">
										<label class="">Other Phone (e.g., toll-free)</label>
										<input type="tel" name="Behaviors" placeholder="xxx-xxx-xxxx" />
									</div><!-- /.col -->

									<!-- Fax Number -->
									<div class="col-12 col-md-6">
										<label class="">Fax Number</label>
										<input type="tel" name="PastTreatments" placeholder="xxx-xxx-xxxx" />
									</div><!-- /.col -->

									<!-- Company Email -->
									<div class="col-12 col-md-6">
										<label class="">Company Email (where leads will be sent)</label>
										<input type="email" name="EmailAddress" placeholder="info@mail.com" required />
									</div><!-- /.col -->

									<div class="w-100"></div>

									<!-- recaptcha -->
									<div class="col-12 my-20">
										<div class="g-recaptcha" data-sitekey="{$RecaptchaKey}" data-theme="light"></div>
									</div>
									<!-- submit btn -->
									<div class="col-12 mt-15">
										<button class="btn btn-md btn-primary bg-success-hover rounded-0" type="submit" name="Submit">
											Submit
										</button>
									</div>

								</div><!-- /.row -->

							</form>
						</div><!-- /.form_wrap -->

					</section><!-- /.col -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.brief -->

	{literal}
	<script type="text/javascript">
		// script for alert popup and same page refresh on form submit
		$('form.tech_brief').submit(function(){var c = confirm('Your company information has been submitted, thank you!');return c;});
	</script>
	{/literal}

{/strip}
{include file="custom/front/footer.tpl"}