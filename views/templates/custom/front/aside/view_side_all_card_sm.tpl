{strip}
	<!-- card-sm {counter} -->
	{assign var="postItemTitle" value=$blogPostItem.FeedItemTitle}
	{assign var="postItemURL" value=$blogPostItem.FeedItemURL}
	{assign var="postItemImage" value=$blogPostItem.FeedImage|default:{$ImgPlaceholder}}
	{assign var="postItemDate" value=$blogPostItem.FeedItem.PostDate|default:{$blogPostItem.CreatedDate}}
	{assign var="author" value=$blogPostItem.AuthorName|default:'Admin User'}
	{assign var="authorURL" value=$blogPostItem.AuthorURL|default:'/Author/Admin-User-99/'}

	<div class="card card-sm">
		<div class="row gutters-0">
			<div class="col-4 col-md-3 col-lg-3-half">
				<a class="position-relative d-block h-lg-80px" href="{$postItemURL}" title="{$postItemTitle}">
					<img class="lazyload cover-full h-100px h-lg-100" src="/img/1px.png" data-src="{$postItemImage}" alt="{$postItemTitle}" />
				</a>
			</div>

			<div class="col-8 col-md-9 col-lg-8-half align-self-center">
				<div class="card-body">
					<h6 class="card-title">
						<a class="d-block tap-target-12" href="{$postItemURL}" name="blog post link">{$postItemTitle|truncate:50}</a>
					</h6>
					<ul class="separator-list  separator-lg-list-none mb-0">
						<li class="card-text author"><i class="fad fa-user-edit mr-4"></i>
							<a class="d-sm-none text-muted" href="{$authorURL}" name="author link">{$author|truncate:14:'..':true}</a>
							<a class="d-none d-sm-inline d-lg-none text-muted" href="{$authorURL}" name="author link">{$author}</a>
							<a class="d-none d-lg-inline text-muted" href="{$authorURL}" name="author link">{$author|truncate:19:'..':true}</a>
						</li>
						<li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-4"></i>
							<a class="d-sm-none text-muted" href="javascript:void(0)" name="disabled link">{$postItemDate|date_format:'%b %d'}</a>
							<a class="d-none d-sm-inline text-muted" href="javascript:void(0)" name="disabled link">{$postItemDate|date_format:'%b %d, %Y'}</a>
						</li>
					</ul>
				</div><!-- /.card-body -->
			</div><!-- /.col -->
		</div><!-- /.row -->
	</div><!-- /.card.card-sm -->
{/strip}