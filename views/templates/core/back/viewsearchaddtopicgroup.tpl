{strip}

	<div class="content-box row">
		<div class="{$Columns12}">
			<h3 id='mn-subhd-h3'>Add New Topic {$TipAdminTopicAdd}{$TipLinkSEOTips}</h3>
		</div>
		<div class="{$Columns12}">
			<div class='pos-rel' id='TopicDetails'>
				<form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);'>
					<input form='AddForm' type='hidden' id='Action' name='Action' value='addtopicgroup' />

					<!--=====PAGE TITLE=====-->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='AddForm' for="GroupName"><span class="emph vertalignm">New Topic Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
									{$TipAdminTopicAddTitle}
								</label>
								<input form='AddForm' name='GroupName' required='' type='text' class='text-input form-control' id='GroupName' value='' pattern="[A-Za-z0-9-\s]{ldelim}8,75{rdelim}" title="This field can only contain letters, numbers, hyphens, & spaces (min 8 to max 75 characters)." />
							</div>
						</div>
					</div><!--/Page Title-->

					<!--=====PAGE CONTENT=====-->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group mgb30">
								<hr class="mgt15 mgb15" />
								<label form='AddForm' for="GroupDesc" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">New Topic Content</span>
									{$TipAdminTopicAddContent}
								</label>
								<textarea form='AddForm' id='GroupDesc' name='GroupDesc' class='tinymce form-control hgt300'></textarea>
							</div>
						</div>
					</div><!--/Page Content-->

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<button form='AddForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE NEW TOPIC</button>
							</div>
						</div>
					</div>
				</form>
			</div>
			{$WordCounterEmbed}
		</div>
	</div>
{/strip}