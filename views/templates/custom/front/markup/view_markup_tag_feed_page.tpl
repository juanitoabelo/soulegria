{*!-- Tag Feed Page - Schema Structured Data Markup --!*}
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
				"@id":"{/literal}{$THEFULLURL}Tag/{$domainKey}/{if $prevPage gte 1}page/{$nextPage - 1}/{/if}{literal}#blog",
				"url":"{/literal}{$THEFULLURL}Tag/{$domainKey}/{if $prevPage gte 1}page/{$nextPage - 1}/{/if}{literal}",
				"mainEntityOfPage":"{/literal}{$THEFULLURL}Tag/{$domainKey}{literal}/",
				"name":"Posts tagged {/literal}{$pageTitle}{literal}",
				"inLanguage":"en-US",
				"description":"Enjoy the engaging article content {/literal}{$CompanyName}{literal} offers on their posts tagged '{/literal}{$pageTitle}{literal}' content feed.",
				{/literal}{$AudienceScript}{literal},
				"publisher":{
					"@id":"{/literal}{$THEFULLURL}{literal}#organization"
				},
				"copyrightHolder":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"isPartOf":{
					{/literal}{if $prevPage gte 1}{literal}
					"@id":"{/literal}{$THEFULLURL}Tag/{$domainKey}/{literal}#blog"
					{/literal}{else}{literal}
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
					{/literal}{/if}{literal}
				},
				{/literal}{if $hasNext}{literal}
				"hasPart":"{/literal}{$THEFULLURL}Tag/{$domainKey}/page/{$nextPage}/{literal}",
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
							"@id":"{/literal}{$THEFULLURL}Tag/{$domainKey}{literal}/",
							"name":"Posts tagged {/literal}{$pageTitle}{literal}"
						}
					}{/literal}{if $prevPage eq 1}{literal},
					{
						"@type":"ListItem",
						"position":3,
						"item":{
							"@id":"{/literal}{$THEFULLURL}Tag/{$domainKey}/page/{$nextPage - 1}/{literal}",
							"name":"Posts tagged {/literal}{$pageTitle}{literal} (2)"
						}
					}{/literal}{/if}{literal}{/literal}{if $prevPage eq 2}{literal},
					{
						"@type":"ListItem",
						"position":4,
						"item":{
							"@id":"{/literal}{$THEFULLURL}Tag/{$domainKey}/page/{$nextPage - 1}/{literal}",
							"name":"Posts tagged {/literal}{$pageTitle}{literal} (3)"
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
<meta property="og:title" content="Posts tagged {$pageTitle}"/>
<meta property="og:url" content="{$THEFULLURL}Tag/{$domainKey}/{if $prevPage gte 1}page/{$nextPage - 1}/{/if}"/>
<meta property="og:image" content="{$ImgPlaceholder}"/>
<meta property="og:image:secure_url" content="{$ImgPlaceholder}"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="Posts tagged {$pageTitle}"/>
<meta property="og:description" content="Enjoy the engaging article content {$CompanyName} offers on their posts tagged '{$pageTitle}' content feed."/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="Posts tagged {$pageTitle}"/>
<meta name="twitter:description" content="Enjoy the engaging article content {$CompanyName} offers on their posts tagged '{$pageTitle}' content feed."/>
<meta name="twitter:image" content="{$ImgPlaceholder}"/>
<meta name="twitter:image:alt" content="Posts tagged {$pageTitle}"/>