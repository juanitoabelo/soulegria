{strip}

	<div class="content-box row">
		<div class="col-sm-12">
			<h3 id='mn-subhd-h3' class="fntsz22 mgb50">
				<span class="disp-ib mgr5">Edit {$pDetails.ParameterName} Parameter</span>
				{if $pDetails.SystemID eq 1}{$TipAdminSystemToolsCSS}
				{else}{$TipAdminSystemToolsPIX}
				{/if}
			</h3>
		</div>

		<div class="content-box-content col-sm-12" >
			<div style='position:relative;' id='ImageDetails'>
				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","system","outer_content",1,"",0);'>
					<input type='hidden' id='SystemID' name='SystemID' value='{$pDetails.SystemID}' />
					<input type='hidden' id='Action' name='Action' value='edit' />

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditParameterValue" class="">Add {$pDetails.ParameterName} to Header</label>
								<textarea name='EditParameterValue' id='EditParameterValue' class='form-control hgt230' form='EditForm' placeholder="
								{if $pDetails.SystemID eq 1}
{/strip}
.img-class {
 position: relative;
 display: block;
 width: 100%;
 margin: 0 auto;
 padding: 0;
}
{strip}
								{else}
{/strip}
<script type='text/javascript'>
 $(function () {
  $('[data-toggle='popover']').popover();
  $('.popover-dismiss').popover( {
   trigger: 'focus'
  });
 });
</script>

<script src='https://unpkg.com/jarallax@1/dist/jarallax.min.js'></script>
{strip}
								{/if}">{$pDetails.ParameterValue}</textarea>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								{$ButtonSaveUpdateO}UPDATE/SAVE {$pDetails.ParameterName}{$ButtonClose}
							</div>
						</div>
					</div>

				</form>
			</div>
		</div>
	</div>
{/strip}