{strip}
	{assign var="subtopicTitle" value=$subTopics.TopicName}
	{assign var="subtopicURL" value=$subTopics.TopicName|replace:' ':'-'}
	{assign var="subtopicImage" value=$subTopics.FeedImage|default:{$ImgPlaceholder}}
	{assign var="subtopicDate" value=$subTopics.PostDate}
	{assign var="subtopicDescription" value=$subTopics.TopicDesc|strip|strip_tags:false|replace:'"':'&quot;'}
	{assign var="subtopicAuthor" value=$subTopics.AuthorName|default:'Admin User'}
	{assign var="subtopicAuthorURL" value=$subTopics.AuthorURL|default:'/Author/Admin-User-99/'}

	<div class="card card-sm{if $subTopics@index gte 6} d-none{/if}">
		<div class="row gutters-0">
			<div class="col-4 col-md-3 col-lg-3-half">
				<a class="position-relative d-block h-lg-80px" href="/SearchResult/q/{$subtopicURL}/" title="{$subtopicTitle}">
					<img class="lazyload cover-full h-100px h-lg-100" src="/img/1px.png" data-src="{$subtopicImage}" alt="{$subtopicTitle}" />
				</a>
			</div>

			<div class="col-8 col-md-9 col-lg-8-half align-self-center">
				<div class="card-body">
					<h6 class="card-title">
						<a class="d-block tap-target-12" href="/SearchResult/q/{$subtopicURL}/" name="{$subtopicTitle} post link">		
							{$subtopicTitle|truncate:50}
						</a>
					</h6>
					<ul class="separator-list separator-lg-list-none mb-0">
						<li class="card-text author"><i class="fad fa-user-edit mr-4"></i>
							<a class="d-sm-none text-muted" href="{$subtopicAuthorURL}" name="author link">{$subtopicAuthor|truncate:14:'..':true}</a>
							<a class="d-none d-sm-inline d-lg-none text-muted" href="{$subtopicAuthorURL}" name="author link">{$subtopicAuthor}</a>
							<a class="d-none d-lg-inline text-muted" href="{$subtopicAuthorURL}" name="author link">{$subtopicAuthor|truncate:19:'..':true}</a>
						</li>
						<li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-4"></i>
							<a class="d-sm-none text-muted" href="javascript:void(0)" name="disabled link">{$subtopicDate|date_format:'%b %d'}</a>
							<a class="d-none d-sm-inline text-muted" href="javascript:void(0)" name="disabled link">{$subtopicDate|date_format:'%b %d, %Y'}</a>
						</li>
					</ul>

					{*!----- blocked content -------
					<p class="d-md-none card-text">{$subtopicDescription|truncate:90:'..':true}</p>
					<p class="d-none d-md-block d-lg-none card-text">{$subtopicDescription|truncate:140:'..':true}</p>
					<p class="d-none d-lg-block card-text">{$subtopicDescription|truncate:48:'..':true}</p>
					-------------------------------------!*}
				</div><!-- /.card-body -->
			</div><!-- /.col -->
		</div><!-- /.row -->
	</div><!-- /.card.card-sm -->

{/strip}