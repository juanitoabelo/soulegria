<div class="content-box row">
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Pending Testimonials</h3>
	</div>
	{foreach from=$testList item=myTest}
	{if $myTest.IsRejected == 0}
	<div class="col-md-12">
		<div style='color:#000;'>{$myTest.TestimonialText}</div>
		{$myTest.TestimonialSubject} {$myTest.TestimonialDate}
		<form id='RemTest{$myTest.TestimonialID}' name='RemTest{$myTest.TestimonialID}' onsubmit='return doHelper("RemTest{$myTest.TestimonialID}","SearchListingTestimonial","outer_2",1,"",0);'>
			<input type='hidden' id='Action' name='Action' value='edit' />
			<input type='hidden' name='SearchListingID' value='{$myTest.SearchListingID}' />
			<input type='hidden' name='TestimonialID' value='{$myTest.TestimonialID}' />
			<input type='hidden' name='EditIsRejected' value='1' />
			<div class="row">
				<div class="col-md-12">
					<div class="form-group mgt10">
						<button type="submit" name="Go" class="btn btn-default form-inline pull-right">Reject</button>
					</div>
				</div>
			</div>
		</form>
		<hr style='width:100%;height:1px;background-color:#bbbcbe;border:none;' />
	</div>
</div>
{/if}
{/foreach}