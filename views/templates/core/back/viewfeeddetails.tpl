{strip}

	<div class="content-box row">

		<div class="col-md-12">
			<h3 id='mn-subhd-h3' class='fntsz22'>Edit: <span class='clr-primary'>{$feedDetails.FeedName} Section <span class="fntsz18">(ID #{$feedDetails.FeedID})</span></span></h3>
		</div>

		<div class="content-box-content col-md-12">

			<form id='EditFeed' name='EditFeed' onsubmit='return doHelper("EditFeed","Feed","outer_content",1,"",0);'>
				<input form='EditFeed' type='hidden' name='Action' value='edit' />
				<input form='EditFeed' type='hidden' name='FeedID' value='{$feedDetails.FeedID}' />

				<!-- SECTION URL -->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label form='EditFeed' for="FeedURL" class="">Section Page URL</label>
							<span class='fntsz14 form-control'>{$THEFULLURL}Feed/{$feedDetails.DomainKey}/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Section Page</i><a href='{$THEFULLURL}Feed/{$feedDetails.DomainKey}/' target='_blank' class='faHlp fa-eye'></a></span>
						</div>
					</div>
				</div><!--/Section URL-->

				<!-- SECTION NAME -->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label form='EditFeed' for="EditFeedName" class="">Section Name</label>
							<input form='EditFeed' name='EditFeedName' required='' type='text' class='text-input form-control' value='{$feedDetails.FeedName}' minlength='3' maxlength='25' />
						</div>
					</div>
				</div><!--/Section Name-->

				<div class="row mgt10">
					<div class="col-md-12">
						<div class="form-group">
							<button form='EditFeed' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">UPDATE/SAVE {$feedDetails.FeedName}</button>
						</div>
					</div>
				</div>

			</form>
		</div>
	</div>
{/strip}