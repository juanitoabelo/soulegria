{strip}

	<div class="content-box row">
		<div class="{$Columns12}">
			<h3 id='mn-subhd-h3'>Add New SubTopic {$TipAdminSubTopicAdd}{$TipLinkSEOTips}</h3>
		</div> 
		<div class="{$Columns12}">
			<div class='pos-rel' id='TopicDetails'>
				<form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);'>
					<input form='AddForm' type='hidden' id='Action' name='Action' value='addtopic' />

					<!--=====PAGE TITLE=====-->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='AddForm' for="TopicName"><span class="emph vertalignm">New SubTopic Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
									{$TipAdminSubTopicAddTitle}
								</label>
								<input form='AddForm' name='TopicName' id='TopicName' required='' type='text' class='text-input form-control' value='' pattern="[A-Za-z0-9-\s]{ldelim}8,75{rdelim}" title="This field can only contain letters, numbers, hyphens, & spaces (min 8 - max 75 characters)." />
							</div>
						</div>
					</div><!--/Page Title-->

					<!--=====PAGE CONTENT=====-->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group mgb10">
								<hr class="mgt15 mgb15" />
								<label form='AddForm' for="TopicDesc" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">New SubTopic Content</span>
									{$TipAdminSubTopicAddContent}
								</label>
								<textarea form='AddForm' id='TopicDesc' name='TopicDesc' class='tinymce form-control hgt300'>{$topicDetails.TopicDesc}</textarea>
							</div>
						</div>
					</div><!--/Page Content-->

					<!--=====CHOOSE TOPIC=====-->
					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='AddForm' for="TopicGroup" class="mgb10"><span class="fntsz15 lnhgt8 fntwgt5 vertalignm">Choose Related Topic</span>
									{$TipAdminSubTopicAddTopic}
								</label>
								<select form='AddForm' name='TopicGroup' class="form-control">
									<option value='0'>None</option>
									{foreach from=$groupList item='myGroup'}
										<option value='{$myGroup.TopicGroupID}'>{$myGroup.GroupName}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div><!--/Choose Topic-->

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group mgt20">
								<button form='AddForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE NEW SUBTOPIC PAGE</button>
							</div>
						</div>
					</div>
				</form>
			</div>
			{$WordCounterEmbed}
		</div>
	</div>
{/strip}