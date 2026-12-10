{strip}

<div class="content-box row">

	<div class="{$Columns12}">
		<h3 id='mn-subhd-h3'>Add New Page {$TipAdminPagesAdd}{$TipLinkSEOTips}</h3>
	</div>

	<div class="{$Columns12}">

		<form id='AddPage' name='AddPage' onsubmit='return doHelper("AddPage","Page","outer_content",1,"",0);'>
			<input form='AddPage' type='hidden' id='Action' name='Action' value='add' />
			<input form='AddPage' type='hidden' name="MetaDesc" value='' />
			<input form='AddPage' type='hidden' name='OtherTags' value='' />

      <!--== PAGE TITLE ==-->
			<div class="row">
				<div class="{$Columns12}">
					<div class="form-group">
						<label form='AddPage' for="PageTitle" class="mgb10"><span class="emph vertalignm">New Page Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
              {$TipAdminPagesAddTitle}
            </label>
            <input form='AddPage' name='PageTitle' required='' type='text' class='text-input form-control' value='' pattern="[A-Za-z0-9-\s]{ldelim}4,75{rdelim}" title="This field can only contain letters, numbers, hyphens, & spaces (min 4 - max 75 characters)." />
					</div>
				</div>
			</div><!--/Page Title-->

      <!--== PAGE CONTENT ==-->
			<div class="row">
				<div class="{$Columns12}">
					<div class="form-group mgb10">
            <hr class="mgt15 mgb15" />
						<label form='AddPage' for="PageHTML" class="mgb10"><span class="emph vertalignm">New Page Content</span>
              {$TipAdminPagesAddContent}
            </label>
						<textarea form='AddPage' name='PageHTML' id='PageHTML' class='tinymce form-control hgt300'></textarea>
					</div>
				</div>
			</div><!--/Page Content-->

			<div class="row mgt20">
				<div class="{$Columns12}">
					<div class="form-group">
						<button form='AddPage' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE NEW PAGE</button>
					</div>
				</div>
			</div>

		</form>
    {$WordCounterEmbed}
	</div>
</div>
{/strip}