{*<!-- staffList | staffMember variables -->*}
{assign var="hasSocial" value=($staffMember.TwitterURL neq '') or $staffMember.InstaURL neq '' or $staffMember.FacebookURL neq '' or $staffMember.LinkedURL neq '' scope=root}
{assign var="hasArticles" value={$staffMember.articleCount gte 1} scope=root}
{assign var="userID" value=$staffMember.UserID scope=root}
{assign var="userFirstName" value=$staffMember.FirstName scope=root}
{assign var="userFullName" value="{$staffMember.FirstName} {$staffMember.LastName}" scope=root}
{assign var="userURL" value=$staffMember.AuthorURL scope=root}
{assign var="userImage" value=$staffMember.ImageURL|default:'/img/staff-avatar.svg' scope=root}
{assign var="userJobTitle" value=$staffMember.JobTitle|default:'Employee' scope=root}
{assign var="userPhone" value=$staffMember.Phone scope=root}
{assign var="userVideo" value=$staffMember.VideoURL scope=root}
{assign var="userEmail" value=$staffMember.EmailAddress scope=root}
{assign var="userBioDefault" value="Currently, {$userFullName} has not published any biographical information. Check back later for any updates." scope=root}
{assign var="userBio" value=$staffMember.AuthorBio|strip|strip_tags:false|replace:'"':'&quot;'|truncate:140|default:{$userBioDefault} scope=root}
{assign var="userFacebook" value=$staffMember.FacebookURL|default:{$SocMedFacebookFull} scope=root}
{assign var="userTwitter" value=$staffMember.TwitterURL scope=root}
{assign var="userInstagram" value=$staffMember.InstaURL scope=root}
{assign var="userLinkedIn" value=$staffMember.LinkedURL scope=root}