{strip}

	<div class="card card-sm">
		<div class="row gutters-0">
			<div class="col-4 col-md-3 col-lg-3-half">
				<a class="position-relative d-block h-lg-80px" href="{$blogPostItem.FeedItemURL}" title="{$blogPostItem.FeedItemTitle}">
					<img class="lazyload cover-full h-100px h-lg-100"
					{if $blogPostItem.FeedImage neq ''}src="{$blogPostItem.FeedThumb}" data-src="{$blogPostItem.FeedImage}"
					{else}src="{$ImgPlaceholderThumb}" data-src="{$ImgPlaceholder}"{/if} alt="{$blogPostItem.FeedItemTitle}" />
				</a>
			</div><!-- /.col-auto -->
			<div class="col-8 col-md-9 col-lg-8-half align-self-center">
				<div class="card-body">
					<h6 class="card-title">
						<a class="d-block tap-target-12" href="{$blogPostItem.FeedItemURL}" name="blog post link">
							{$blogPostItem.FeedItemTitle|wordwrap|truncate:50}
						</a>
					</h6>
					<ul class="separator-list  separator-lg-list-none mb-0">
						<li class="card-text author"><i class="fad fa-user-edit mr-4"></i>
							<a class="text-muted" href="{$blogPostItem.AuthorURL}" name="author link">
								{$blogPostItem.AuthorName}
							</a>
						</li>
						<li class="card-text date d-lg-none"><i class="fad fa-calendar-alt mr-4"></i>
							<a class="text-muted" href="javascript:void(0)" name="disabled link">
								{$blogPostItem.CreatedDate|date_format:'%b %d'}
							</a>
						</li>
					</ul>
				</div><!-- /.card-body -->
			</div><!-- /.col -->
		</div><!-- /.row -->
	</div><!-- /.card.card-sm -->
{/strip}