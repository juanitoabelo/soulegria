<form id='EditArticle' name='EditArticle' onsubmit='return doHelper("EditArticle","SearchArticle","outer_2",1,"",0);'>
	<input type='hidden' id='Action' name='Action' value='edit' />
	<input type='hidden' name='SearchArticleID' value='{$articleDetails.SearchArticleID}' />
	<input type='hidden' id='submitbtn' name='submitbtn' value='publish' />
	
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="EditArticleTitle" class="">Article Title</label>
        		<input type='text' class='text-input form-control' name='EditArticleTitle' value='{$articleDetails.ArticleTitle}' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="EditArticleText" class="">Article Text</label>
        		<textarea name='EditArticleText' id='EditArticleText' class='tinymce form-control' style='height:600px;'>{$articleDetails.ArticleText}</textarea>
			</div>
		</div>
	</div>
	<div class="row" style="margin-bottom:10px;">
		<div class="col-md-12">
			<div class="form-group">
				<button type="submit" name="save" class="btn btn-primary form-inline pull-right" style="margin-right:5px;" onclick='$("#submitbtn").val("save");' >Save</button>
				<button type="submit" name='preview' class="btn btn-primary form-inline pull-right" style="margin-right:5px;" value='Preview' onclick='$("#submitbtn").val("preview");' >Preview</button>
				<button type="submit" name='publish' class="btn btn-primary form-inline pull-right" style="margin-right:5px;" value='Publish' onclick='$("#submitbtn").val("publish");' >Publish</button> - {if $articleDetails.IsRejected == 1}Draft{else}Published{/if}
				<button type="submit" name='applied' class="btn btn-primary form-inline pull-right" style="margin-right:5px;" value='applied' onclick='$("#submitbtn").val("applied");' >Submit to T.I.</button>{if $articleDetails.IsApplied == 1} - Submitted for Review{/if}
			</div>
		</div>
	</div>
	
	<div class="row">
		<div class="col-md-12"> 
			{if $articleDetails.ArticleFeedback != ''}
				<p><br /><span style='color:red;'>Feedback From Therapy Insider:</span> {$articleDetails.ArticleFeedback}<br /><br /></p>
			{/if}
			<p>
				As you are writing your article, you can click Preview Article, to make sure that it appears the way that you want it to. Once you are happy with your article, you can click publish. You will be taken to your finished article at this time, and from there, you can click on one of the social media buttons to share your article automatically on your social networks. After your article is published, a link to that article will first appear on your profile page. If you would like to submit your article to be considered for publishing in one of Therapy Insider's streams, you'll need to submit it for review.
			</p>
			<p>
				What we look for when considering articles for wider syndication:
			</p>
			<ul style='list-style-type: disc;padding-left:40px;'>
				<li>A great headline that will make visitors feel that they simply have to click on it to find out more.</li>
				<li>Interesting subject matter. This can be very broad. We're looking for content that can truly help people, whether that means a diverting moment for laughter, or the advice that could save their life. Telling authentic and true stories of relatable individuals makes for profound emotional connections with readers. Talking about stuff that's going on in the news or is a hot topic in pop culture has a magnetic effect for many readers.</li>
				<li>It goes without saying, that good grammar and spelling make your writing look and feel more professional.</li>
				<li>If we've accepted your article, we will add or review your images to make sure they are the proper size and for copyright.</li>
			</ul>
			<p>
				Reasons that we might NOT choose to syndicate your article:
			</p>
			<ul style='list-style-type: disc;padding-left:40px;'>
				<li>People don't want to read sales copy. Marketing is a subtle art. A gentle touch is all most people can tolerate. Telling great stories and seeking authentic connections by contributing meaningful content, will allow people to find their own way to your business.</li>
				<li>Plagiarism or duplicate content. Therapy Insider accepts only first-use material. If you are citing outside sources in your work, you must make sure that they are properly quoted and attributed.</li>
				<li>You must use images for which you are the rights holder. If you are seeking free images, you can find many online. This <a href="http://search.creativecommons.org">website</a>, is a good start.</li>
			</ul>
		</div>
	</div>
</form>	