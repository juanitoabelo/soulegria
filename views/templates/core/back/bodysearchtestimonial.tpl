{include file="/core/back/backheader.tpl"}
	{strip}
	
	<div class="row" style='margin-bottom:0px;padding-left:35px;'>
		<div class="col-md-12">
			<h3 id='mn-subhd-h3'>Reviews</h3>
		</div>
		<div class="col-md-11" style='font-size:13px;'>
		Reviews are statements that individuals have made about you or your program. When individuals are trying to decide between different providers, they will often seek out reviews to see what makes one option better than another. You may add reviews that your clients have given for your services here. Additionally, visitors to your Therapy Insider profile will have the option of posting reviews on your behalf.
		</div>
	</div>
	
	
	<div id="outer_2" style='padding:35px;padding-bottom:0px;'>
	
	
		{include file="/core/back/viewsearchtestimonials.tpl"}
		
	</div>
	
	<div id="outer_2_2" style='padding:35px;padding-top:0px;'>
		
		<div class="content-box-content" style="border:none;">
			
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
					<button type="submit" name="Go" class="btn btn-default form-inline pull-left" style='margin-right:10px;'>+</button> Add Review
					<br />
					<span style='font-size:12px;color:red;'>(Add Reviews Below)</span>
					</div>
				</div>
			</div>

			<div id="addtest">
				<form id="AddTest" name="AddTest" onsubmit="return doHelper('AddTest','SearchListingTestimonial','outer_2',1,'',0);">
					<input type="hidden" id="Action" name="Action" value="add">

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
				        		<label for="Subject" class="">Review By:</label>
				        		<input type='text' class='text-input form-control' name='Subject' value='' />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
				        		<label for="Text" class="">Review:</label>
				        		<textarea name="Text" class='form-control' style="height:60px;"></textarea>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
							<button type="submit" name="Go" class="btn btn-default btn-warning form-inline pull-right">Save</button>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	
	
	</div>
	
    {/strip}
{include file="/core/back/backfooter.tpl"}