
<table id="sorttable" cellspacing="1" class="table table-condensed table-striped">
	<colgroup>
		<col style="width: 98px;">
		<col style="width: 449px;">
		<col style="width: 145px;">
	</colgroup>
    <thead>
        <tr>
        	<th class="header"></th>
            <th class="header">Article Title</th>
            <th class="header">Date</th>
        </tr>
    </thead>
    <tbody>


{foreach from=$articleList item=myArticle}
	<tr>
        <td>
            <form id='ViewArticle{$myArticle.SearchArticleID}' name='ViewArticle{$myArticle.SearchArticleID}' >
				<input type='hidden' id='Action' name='Action' value='view' />
				<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
				<input type='hidden' name='ArticleID' value='{$myArticle.SearchArticleID}' />
            </form>	
			<a href="#" onclick='return doHelper("ViewArticle{$myArticle.SearchArticleID}","SearchArticle","outer_2",1,"",0);'>View/Edit</a>
        </td>
        <td><a onclick='return doHelper("ViewArticle{$myArticle.SearchArticleID}","SearchArticle","outer_2",1,"",0);' href='#'>{$myArticle.ArticleTitle}</a></td>
        <td>{$myArticle.PostDate|date_format:"%D"}</td>
    </tr>
{/foreach}

 </tbody>
</table>

<form id='ViewAddArticle' name='ViewAddArticle' onsubmit='return doHelper("ViewAddArticle","SearchArticle","addarticle",1,"",0);'>
	<input type='hidden' id='Action' name='Action' value='viewadd' />
	<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
			<button type="submit" name="Go" class="btn btn-default form-inline pull-right" style='margin-right:10px;'>+</button> Add Article
			<br />
			<span style='font-size:12px;color:red;'>(Click the plus sign to add an Article)</span>
			</div>
		</div>
	</div>
</form>

<div id='addarticle'></div>