{strip}
{literal}
<style type="text/css">
.sidebar-content .card.card-lg{margin-bottom:1.5rem}
@media (min-width:768px) and (max-width:991.98px) {
.sidebar-content .date{left:-.1rem;bottom:-.1rem}
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 14px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 2px)}
}
@media (min-width:992px) {
.sidebar-content .carousel-item .card.card-lg .card-body{height:245px}
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 13px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 1px)}
}
.sidebar-content .sidebar-author-latest .card-title a{color:var(--light)}
.sidebar-content .sidebar-author-latest .card-title a:hover,
.sidebar-content .sidebar-author-latest [class*="btn-link"],
.sidebar-content .sidebar-author-latest [class*="btn-link"]:hover{color:var(--white)}
.sidebar-content .sidebar-author-latest .card-text{color:var(--gray_t5)}
</style>
{/literal}

	<!-- Sidebar latest by author (carousel, card-lg) -->
	{if ($authorList|count gte 1) and $authorDetails.FirstName neq ''}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="{$authorURL}Articles/" name="Latest by {$authorName}">Latest by {$authorName}</a>
		</h5>
		<div id="sidebarLatest" class="carousel slide mb-70" data-ride="carousel">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$authorList item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarLatest" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$authorList item=blogPostItem}
					{assign var="postItemTitle" value=$blogPostItem.FeedItemTitle}{assign var="postItemURL" value=$blogPostItem.FeedItemURL}{assign var="postItemImage" value=$blogPostItem.FeedImage|default:{$ImgPlaceholder}}{assign var="postItemDate" value=$blogPostItem.FeedItem.PostDate|default:{$blogPostItem.CreatedDate}}{assign var="postItemDescription" value=$blogPostItem.FeedItem.MetaDesc|default:{$blogPostItem.FeedItemDesc|strip_tags:false}}
					<!-- carousel item -->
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
											<a class="d-block tap-target-12" href="{$postItemURL}" name="blog post link">
												{$postItemTitle|strip|wordwrap|truncate:50}
											</a>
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
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$authorList|count gte 1 -->
{/strip}