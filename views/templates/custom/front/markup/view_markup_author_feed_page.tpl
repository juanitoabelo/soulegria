{*!-- Author Feed Page - Schema Structured Data Markup --!*}
{literal}
<script type="application/ld+json">
	{
		"@context":"https://schema.org",
		"@graph": [
			{
				"@type":"WebSite",
				"@id":"{/literal}{$THEFULLURL}{literal}#website",
				"url":"{/literal}{$THEFULLURL}{literal}",
				"name":"{/literal}{$CompanyName}{literal}"
			},
			{
				"@type":"Blog",
				"@id":"{/literal}{$FullUrlNoSlash}{$authorURL}Articles/{if $prevPage gte 1}page/{$nextPage - 1}/{/if}{literal}#blog",
				"url":"{/literal}{$FullUrlNoSlash}{$authorURL}Articles/{if $prevPage gte 1}page/{$nextPage - 1}/{/if}{literal}",
				"mainEntityOfPage":"{/literal}{$FullUrlNoSlash}{$authorURL}Articles/{literal}",
				"name":"Posts by {/literal}{$authorName}{literal}",
				"inLanguage":"en-US",
				"description":"Enjoy this {/literal}{$CompanyName}{literal} article content feed, featuring engaging posts by author {/literal}{$authorName}{literal}.",
				{/literal}{$AudienceScript}{literal},
				"publisher":{
					"@id":"{/literal}{$THEFULLURL}{literal}#organization"
				},
				"copyrightHolder":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"isPartOf":{
					{/literal}{if $prevPage gte 1}{literal}
					"@id":"{/literal}{$FullUrlNoSlash}{$authorURL}Articles/{literal}#blog"
					{/literal}{else}{literal}
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
					{/literal}{/if}{literal}
				},
				{/literal}{if $hasNext}{literal}
				"hasPart":"{/literal}{$FullUrlNoSlash}{$authorURL}Articles/page/{$nextPage}/{literal}",
				{/literal}{/if}{literal}
				"blogPost":[
					{/literal}{foreach from=$feedList item=myFeed}{literal}
					{
						"@type":"BlogPosting",
						"url":"{/literal}{$myFeed.FeedItemURL}{literal}",
						"mainEntityOfPage":"{/literal}{$myFeed.FeedItemURL}{literal}",
						"name":"{/literal}{$myFeed.FeedItemTitle}{literal}",
						"headline":"{/literal}{$myFeed.FeedItemTitle}{literal}",
						"inLanguage":"en-US",
						"datePublished":"{/literal}{$myFeed.FeedItem.PostDate|date_format:'%Y-%m-%d'}{literal}",
						"dateModified":"{/literal}{$myFeed.FeedItem.ModDate|date_format:'%Y-%m-%d'}{literal}",
						"image":{
							"@type":"ImageObject",
							"url":"{/literal}{$FullUrlNoSlash}{$myFeed.FeedImage}{literal}",
							"width": 850,
							"height": 475
						},
						"publisher":{
							"@id":"{/literal}{$THEFULLURL}{literal}#organization"
						},
						"author":{
						"@type":"Person",
						"name":"{/literal}{$myFeed.AuthorName|default:'Admin User'}{literal}",
						"url":"{/literal}{$FullUrlNoSlash}{$myFeed.AuthorURL|default:'/Author/Admin-User-99/'}{literal}"
						}
					}{/literal}{if $myFeed@last}{else},{/if}{literal}
					{/literal}{/foreach}{literal}
				]
			},
			{
				"@type":"BreadcrumbList",
				"itemListElement":[
					{
						"@type":"ListItem",
						"position":1,
						"item":{
							"@type":"Organization",
							"@id":"{/literal}{$THEFULLURL}{literal}#organization",
							"url":"{/literal}{$THEFULLURL}{literal}",
							"name":"{/literal}{$CompanyName}{literal}",
							"logo":{
								"@type":"ImageObject",
								"url":[
									"{/literal}{$Logo1x1}{literal}",
									"{/literal}{$Logo4x3}{literal}",
									"{/literal}{$Logo16x9}{literal}"
								]
							}
						}
					},
					{
						"@type":"ListItem",
						"position":2,
						"item":{
							"@id":"{/literal}{$FullUrlNoSlash}{$authorURL}{literal}",
							"name":"{/literal}{$authorName}{literal} profile"
						}
					},
					{
						"@type":"ListItem",
						"position":3,
						"item":{
							"@id":"{/literal}{$FullUrlNoSlash}{$authorURL}Articles/{literal}",
							"name":"Posts by {/literal}{$authorName}{literal}"
						}
					}{/literal}{if $prevPage eq 1}{literal},
					{
						"@type":"ListItem",
						"position":4,
						"item":{
							"@id":"{/literal}{$FullUrlNoSlash}{$authorURL}Articles/page/{$nextPage - 1}/{literal}",
							"name":"Posts by {/literal}{$authorName}{literal}"
						}
					}{/literal}{/if}{literal}{/literal}{if $prevPage eq 2}{literal},
					{
						"@type":"ListItem",
						"position":5,
						"item":{
							"@id":"{/literal}{$FullUrlNoSlash}{$authorURL}Articles/page/{$nextPage - 1}/{literal}",
							"name":"Posts by {/literal}{$authorName}{literal}"
						}
					}{/literal}{/if}{literal}
				]
			}
		]
	}
</script>
{/literal}

{*!-- OG/Facebook Structured Data Markup --!*}
<meta property="og:site_name" content="{$CompanyName}"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:type" content="website"/>
<meta property="og:title" content="Posts by {$authorName}"/>
<meta property="og:url" content="{$FullUrlNoSlash}{$authorURL}Articles/{if $prevPage gte 1}page/{$nextPage - 1}/{/if}"/>
<meta property="og:image" content="{$FullUrlNoSlash}{$authorDetails.ImageURL}"/>
<meta property="og:image:secure_url" content="{$FullUrlNoSlash}{$authorDetails.ImageURL}"/>
<meta property="og:image:width" content="500"/>
<meta property="og:image:height" content="500"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="Posts by {$authorName}"/>
<meta property="og:description" content="Enjoy this {$CompanyName} article content feed, featuring engaging posts by author {$authorName}."/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary_large_image"/>
<meta name="twitter:site:id" content="{$authorDetails.TwitterURL|default:{$SocMedTwitterFull}|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="Posts by {$authorName}"/>
<meta name="twitter:description" content="Enjoy this {$CompanyName} article content feed, featuring engaging posts by author {$authorName}."/>
<meta name="twitter:image" content="{$FullUrlNoSlash}{$authorDetails.ImageURL}"/>
<meta name="twitter:image:alt" content="Posts by {$authorName}"/>