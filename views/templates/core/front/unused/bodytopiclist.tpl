{include file="/custom/front/header.tpl"}
<div class="mh-el page-sidebar single-regular">
	<div class="container">		
		<div class="row">
			<div class="col-12 col-lg-12">
				<div class="main-content">
					<div class="maha-crumbs"><span itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><a href="/"  itemprop="url"><span itemprop="title">Home</span></a></span> <i class="icon-right-open-mini"></i> <span class="current">Topic List</span></div><!-- .breadcrumbs -->
					<article id="post-2729" class="main-content single-post-box" itemscope="" itemtype="http://schema.org/Article">
						
					</article> 	
					<div class='column' style='width:100%;'>
						<div class='ja-content-main clearfix'>
							<div class='item-page clearfix'>
								<div id="searchboxwrap">
									<div class="searchboxcontent">
										
										
										<hr style="border:0; width:100&; color:#E8E9EA; background-color:#E8E9EA; height:1px; margin:0 0 10px; 0;">

										{foreach from=$topicList item=myTopic}

<div class="box1">
	
	<a href="{$THEFULLURL}SearchResult/q/{$myTopic.TopicName|replace:' ':'-'}" style="font-size:18px; color:#485073;">{$myTopic.TopicName}</a>
	<div style="margin:4px 0;">
		
	</div>
	
</div>

{/foreach}
										

									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- main end -->				
				</div>
			</div>
		</div>
	</div>
</div>
{include file="/custom/front/footer.tpl"}