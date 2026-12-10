{strip}

	<div class="content-box row">

		<div class="col-sm-12">
			<h3 id='mn-subhd-h3'>Edit Glossary Term: {$glossaryDetails.GlossaryWord}</h3>
		</div>

		<div class="content-box-content col-sm-12" >
			<div class='pos-rel' id='WordDetails'>
				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","glossary","outer_content",1,"",0);'>
					<input type='hidden' id='GlossaryID' name='GlossaryID' value='{$glossaryDetails.GlossaryID}' />
					<input type='hidden' id='Action' name='Action' value='edit' />

					<!-- GLOSSARY TERM URL -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label for="GlossaryURL" class='hidden-xs hidden-sm'>Glossary Term URL</label>
								<label for="GlossaryURL" class='hidden-md hidden-lg'>View Your Glossary Term</label>
								<span class='fntsz14 form-control hidden-xs hidden-sm'>{$THEFULLURL}Glossary/{$glossaryDetails.GlossaryWord|replace:' ':'-'}/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview Page</i><a href='{$THEFULLURL}Glossary/{$glossaryDetails.GlossaryWord|replace:' ':'-'}/' target='_blank' class='faHlp fa-eye'></a></span>
								<span class='fntsz14 form-control hidden-md hidden-lg'>Preview Glossary Term <a href='{$THEFULLURL}Glossary/{$glossaryDetails.GlossaryWord|replace:' ':'-'}/' target='_blank' class='faHlp fa-eye'></a></span>
							</div>
						</div>
					</div><!--/Term URL-->

					<!-- GLOSSARY TERM -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditGlossaryWord" class="mgb10"><span class="emph vertalignm">Glossary Term</span></label>
								<input type='text' class='textbox form-control' id='EditGlossaryWord' name='EditGlossaryWord' value='{$glossaryDetails.GlossaryWord}' maxlength="30" />
							</div>
						</div>
					</div><!--/Glossary Term-->
					<hr class="mgt20 mgb20" />

					<!-- GLOSSARY TERM DEFINITION -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label for="EditGlossaryDef" class="mgb10"><span class="emph vertalignm">Glossary Term Definition</span></label>
								<textarea name='EditGlossaryDef' id='EditGlossaryDef' class='tinymce form-control hgt200'>{$glossaryDetails.GlossaryDef}</textarea>
							</div>
						</div>
					</div><!--/Glossary Term Definition-->

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								{$ButtonSaveUpdateO}UPDATE/SAVE {$glossaryDetails.GlossaryWord}{$ButtonClose}
							</div>
						</div>
					</div>

				</form>
			</div>
		</div>
	</div>
{/strip}