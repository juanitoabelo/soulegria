{strip}
	<!-- Begin #contactmodal -->
	<div id="contactModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="contact-modal" aria-hidden="true">
		<div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-mw-700" role="document">
			<div class="modal-content">

				<!-- modal header -->
				<div class="modal-header">
					<div class="">
						<h5 id="contact-modal" class="modal-title">Contact {$CompanyName}</h5>
						<p class="modal-subtitle">Get help with your questions.</p>
					</div>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i class="fal fa-times" aria-hidden="true"></i>
					</button>
				</div><!-- /.modal-header -->

				<!-- modal body -->
				<div class="modal-body py-25 px-20">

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


					<!-- alternate contact -->
					<div class="mt-50 border border-light-s5 py-20 px-10 text-center shadow-sm">
						{*<p class="mb-15">
							You may email us directly if you prefer? <a class="d-block d-lg-inline tap-target-12" href="mailto:{$CompanyEmail}?subject=Hello, I have a question" target="_blank"><i class="fas fa-paper-plane"></i> Email Us</a>
						</p>*}
						<p class="mb-15">
							Or, you may call us directly at: <a class="d-block d-lg-inline tap-target-12" href="tel:{$CompanyPhoneLink}" title="Call {$CompanyName}"><i class="fas fa-mobile-alt"></i> {$CompanyPhone}</a>
						</p>
						<p class="mb-0 italic">Thank you for your interest!</p>
					</div>

				</div><!-- /modal-body -->

			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /#contactModal -->
{/strip}