{*<!-- feedList | myFeed variables -->*}
{assign var="postItemTitle" value=$myFeed.FeedItemTitle scope=root}
{assign var="postItemURL" value=$myFeed.FeedItemURL scope=root}
{assign var="postItemImage" value=$myFeed.FeedImage|default:{$ImgPlaceholder} scope=root}
{assign var="postItemDate" value=$myFeed.FeedItem.PostDate scope=root}
{assign var="postItemDescription" value=$myFeed.FeedItem.MetaDesc|replace:'"':'&quot;'|default:{$myFeed.FeedItemDesc|strip_tags:false} scope=root}
{assign var="authorName" value=$myFeed.AuthorName|default:'Admin User' scope=root}
{assign var="authorURL" value=$myFeed.AuthorURL|default:'/Author/Admin-User-99/' scope=root}
{assign var="authorImage" value=$myFeed.AuthorImage|default:'/img/staff-avatar.svg' scope=root}