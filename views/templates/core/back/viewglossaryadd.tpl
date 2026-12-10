{strip}

	<div class="content-box row">

		<div class="{$Columns12}">
			<h3 id='mn-subhd-h3'>Add Glossary Term {$TipAdminGlossaryAdd}</h3>
		</div>

		<div class="{$Columns12}">
			<div class='pos-rel' id='CatDetails'>
				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","glossary","outer_content",1,"",0);'>
					<input type='hidden' id='CatImage' name='CatImage' value='' />
					<input type='hidden' id='Action' name='Action' value='add' />

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label for="GlossaryWord" class="mgb10"><span class="emph vertalignm">New Glossary Term</span></label>
								<input required='' type='text' class='textbox form-control' id='GlossaryWord' name='GlossaryWord' value='' pattern="[A-Za-z0-9-\s]{ldelim}2,30{rdelim}" title="This field can only contain letters, numbers, hyphens, & spaces (min 2 - max 30 characters)." />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label for="GlossaryDef" class="mgb10"><span class="emph vertalignm">New Glossary Term Definition</span></label>
								<textarea name='GlossaryDef' id='GlossaryDef' class='tinymce form-control hgt200'></textarea>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								{$ButtonSaveNewO}SAVE NEW GLOSSARY TERM{$ButtonClose}
							</div>
						</div>
					</div>

				</form>
			</div>
		</div>
	</div>
{/strip}