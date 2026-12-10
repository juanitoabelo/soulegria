{strip}
	<!-- carousel item {counter} -->
	{assign var="postItemTitle" value=$blogPostItem.FeedItemTitle}{assign var="postItemURL" value=$blogPostItem.FeedItemURL}{assign var="postItemImage" value=$blogPostItem.FeedImage|default:{$ImgPlaceholder}}{assign var="postItemDate" value=$blogPostItem.FeedItem.PostDate|default:{$blogPostItem.CreatedDate}}{assign var="postItemDescription" value=$blogPostItem.FeedItem.MetaDesc|default:{$blogPostItem.FeedItemDesc|strip_tags:false}}{assign var="author" value=$blogPostItem.AuthorName|default:'Admin User'}{assign var="authorURL" value=$blogPostItem.AuthorURL|default:'javascript:void(0)'}
	<div class="carousel-item{if $blogPostItem@first} active{/if}">
		<div class="card card-lg">
			<div class="row gutters-0">
				<div class="col-12 col-md-4 col-lg-12">
					<a class="position-relative d-block" href="{$postItemURL}" title="{$postItemTitle}">
						<img class="lazyload cover card-img-top h-200px h-sm-275px h-md-175px" src="/img/1px.png" data-src="{$postItemImage}" alt="{$postItemTitle}" />
						<div class="date">
							<span class="day">{$postItemDate|date_format:'%d'}</span>
							<span class="month">{$postItemDate|date_format:'%B'}</span>
						</div>
					</a>
				</div><!-- /.col -->
				<div class="col-12 col-md-8 col-lg-12">
					<div class="card-body">
						<h6 class="card-title">
							<a class="d-block tap-target-12" href="{$postItemURL}" name="blog post link">{$postItemTitle|wordwrap|truncate:50}</a>
						</h6>
						<p class="card-text">{$postItemDescription|strip|wordwrap|truncate:140}</p>
						<p class="card-text mb-0">
							<a class="d-block btn-link hover-arrow tap-target-15" href="{$postItemURL}" name="blog post link">Read More</a>
						</p>
					</div><!-- /.card-body -->
				</div><!-- /.col -->
			</div><!-- /.row -->
		</div><!-- /.card.card-lg -->
	</div><!-- /.carousel-item -->
{/strip}