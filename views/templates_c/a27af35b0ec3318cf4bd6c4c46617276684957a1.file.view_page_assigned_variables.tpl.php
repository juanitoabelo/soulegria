<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:13:51
         compiled from "/var/www/html/soulegria/views/templates/custom/front/view_page_assigned_variables.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1220344609652c01af3d8e95-33455731%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a27af35b0ec3318cf4bd6c4c46617276684957a1' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/view_page_assigned_variables.tpl',
      1 => 1696912493,
    ),
  ),
  'nocache_hash' => '1220344609652c01af3d8e95-33455731',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/soulegria/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_relative_date')) include '/var/www/html/soulegria/views/libs/plugins/modifier.relative_date.php';
?>
<?php $_smarty_tpl->tpl_vars["FacebookURL"] = new Smarty_variable(($_smarty_tpl->getVariable('SocMedFacebookFull')->value), null, 2);?>
<?php $_smarty_tpl->tpl_vars["TwitterURL"] = new Smarty_variable($_smarty_tpl->getVariable('SocMedTwitterFull')->value, null, 2);?>
<?php $_smarty_tpl->tpl_vars["InstagramURL"] = new Smarty_variable($_smarty_tpl->getVariable('SocMedInstagram')->value, null, 2);?>
<?php $_smarty_tpl->tpl_vars["YouTubeURL"] = new Smarty_variable($_smarty_tpl->getVariable('SocMedYouTube')->value, null, 2);?>
<?php $_smarty_tpl->tpl_vars["PinterestURL"] = new Smarty_variable($_smarty_tpl->getVariable('SocMedPinterest')->value, null, 2);?>
<?php $_smarty_tpl->tpl_vars["LinkedinURL"] = new Smarty_variable($_smarty_tpl->getVariable('SocMedLinkedin')->value, null, 2);?>

<?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('HomePage')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageTitle'], null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('pageDetails')->value['HeadImage'],$_tmp1), null, 2);?>
	<?php ob_start();?><?php echo smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['PageHTML']),false),160);?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_default(smarty_modifier_replace($_smarty_tpl->getVariable('pageDetails')->value['MetaDesc'],'"','&quot;'),$_tmp2), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["modifiedDate"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('pageDetails')->value['ModifiedDate'],'%Y-%m-%d'), null, 2);?>
<?php }?>
<?php if ($_smarty_tpl->getVariable('FoundationPage')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('FoundationPage')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageID'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageTitle'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageSubtitle"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['HeadText1']),38), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['DomainKey'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["modifiedDate"] = new Smarty_variable(smarty_modifier_relative_date($_smarty_tpl->getVariable('pageDetails')->value['ModifiedDate']), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["postDateMarkup"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('pageDetails')->value['CreatedDate'],'%Y-%m-%d'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["modifiedDateMarkup"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('pageDetails')->value['ModifiedDate'],'%Y-%m-%d'), null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('pageDetails')->value['HeadImage'],$_tmp3), null, 2);?>
	<?php ob_start();?><?php echo smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['PageHTML']),false),160);?>
<?php $_tmp4=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_default(smarty_modifier_replace($_smarty_tpl->getVariable('pageDetails')->value['MetaDesc'],'"','&quot;'),$_tmp4), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent1"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageHTML'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent2"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['Block2'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["ctaStatement"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['HeadText2']),76), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["ctaButtonText"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['Block3']),22,''), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["ctaButtonURL"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['Block4'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["sidebarRight"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['RightContent'], null, 2);?>
<?php }?>
<?php if ($_smarty_tpl->getVariable('ArticlePage')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('ArticlePage')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["currentName"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['SearchArticleID'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['DomainKey'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["postDate"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],'%b %d, %Y'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["modifiedDate"] = new Smarty_variable(smarty_modifier_relative_date($_smarty_tpl->getVariable('articleDetails')->value['ModDate']), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["postDateMarkup"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],'%Y-%m-%d'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["modifiedDateMarkup"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['ModDate'],'%Y-%m-%d'), null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp5=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('articleDetails')->value['FeedImage'],$_tmp5), null, 2);?>
	<?php ob_start();?><?php echo smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('articleDetails')->value['ArticleText']),false),160);?>
<?php $_tmp6=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_default(smarty_modifier_replace($_smarty_tpl->getVariable('articleDetails')->value['MetaDesc'],'"','&quot;'),$_tmp6), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['ArticleText'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent2"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['Page2'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["approved"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['IsApproved'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["rejected"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['IsRejected'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorName"] = new Smarty_variable(((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['FirstName'],'Admin')))." ".((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['LastName'],'User'))), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'],'/Author/Admin-User-99/'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['ImageURL'],'/img/staff-avatar.svg'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorJobTitle"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['JobTitle'],'Content writer'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorBio"] = new Smarty_variable(smarty_modifier_strip(smarty_modifier_strip_tags($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio'],false)), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["articleSection"] = new Smarty_variable($_smarty_tpl->getVariable('feedDetails')->value['FeedName'], null, 2);?>
<?php }?>
<?php if ($_smarty_tpl->getVariable('GeocatPage')->value!=''){?>
	<?php ob_start();?><?php if ($_smarty_tpl->getVariable('region')->value!=''){?><?php echo " ";?><?php echo $_smarty_tpl->getVariable('region')->value;?><?php }?><?php $_tmp7=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Geocategory".$_tmp7." Page", null, 2);?>
	<?php $_smarty_tpl->tpl_vars["currentName"] = new Smarty_variable($_smarty_tpl->getVariable('c')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('catID')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('c')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('catDK')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_replace(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('cdesc')->value),false),'"','&quot;'),160), null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp8=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('seoImageUrl')->value,$_tmp8), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["parentPage"] = new Smarty_variable($_smarty_tpl->getVariable('showStates')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContentAll"] = new Smarty_variable($_smarty_tpl->getVariable('cdesc')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["statePage"] = new Smarty_variable($_smarty_tpl->getVariable('showCities')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContentState"] = new Smarty_variable($_smarty_tpl->getVariable('cdescs')->value, null, 2);?>
	<?php ob_start();?><?php if (($_smarty_tpl->getVariable('showStates')->value=='')&&$_smarty_tpl->getVariable('showCities')->value==''){?><?php echo "1";?><?php }else{ ?><?php }?><?php $_tmp9=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["cityPage"] = new Smarty_variable($_tmp9, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContentCity"] = new Smarty_variable($_smarty_tpl->getVariable('cdescc')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContentRegion1"] = new Smarty_variable($_smarty_tpl->getVariable('rcustom1')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContentRegion2"] = new Smarty_variable($_smarty_tpl->getVariable('rcustom2')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["regionID"] = new Smarty_variable($_smarty_tpl->getVariable('myCurrentRegion')->value['RegionID'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["regionDomainKey"] = new Smarty_variable($_smarty_tpl->getVariable('myCurrentRegion')->value['DomainKey'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["regionStateAbbrev"] = new Smarty_variable($_smarty_tpl->getVariable('myCurrentRegion')->value['RegionState'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["regionCityOnly"] = new Smarty_variable($_smarty_tpl->getVariable('myCurrentRegion')->value['RegionCity'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["regionArea"] = new Smarty_variable($_smarty_tpl->getVariable('myCurrentRegion')->value['RegionStatePart'], null, 2);?>
<?php }?>
<?php if ($_smarty_tpl->getVariable('TopicPage')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('TopicPage')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['GroupName'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['DomainKey'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["postDate"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('groupDetails')->value['PostDate'],'%b %d, %Y'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["modifiedDate"] = new Smarty_variable(smarty_modifier_relative_date($_smarty_tpl->getVariable('groupDetails')->value['ModDate']), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["postDateMarkup"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('groupDetails')->value['PostDate'],'%Y-%m-%d'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["modifiedDateMarkup"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('groupDetails')->value['ModDate'],'%Y-%m-%d'), null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp10=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('groupDetails')->value['FeedImage'],$_tmp10), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorName"] = new Smarty_variable(((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['FirstName'],'Admin')))." ".((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['LastName'],'User'))), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'],'/Author/Admin-User-99/'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['ImageURL'],'/img/staff-avatar.svg'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_replace(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('groupDetails')->value['GroupDesc']),false),'"','&quot;'),160), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent1"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['GroupDesc'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent2"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['Section2'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent3"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['Section3'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent4"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['Section4'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent5"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['Section5'], null, 2);?>
<?php }?>
<?php if ($_smarty_tpl->getVariable('SubtopicPage')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('SubtopicPage')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["currentName"] = new Smarty_variable($_smarty_tpl->getVariable('topicDetails')->value['TopicName'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('topicDetails')->value['SearchTopicID'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('topicDetails')->value['TopicName'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageURL"] = new Smarty_variable($_smarty_tpl->getVariable('baseURL')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["postDate"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('topicDetails')->value['PostDate'],'%b %d, %Y'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["modifiedDate"] = new Smarty_variable(smarty_modifier_relative_date($_smarty_tpl->getVariable('topicDetails')->value['ModDate']), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["postDateMarkup"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('topicDetails')->value['PostDate'],'%Y-%m-%d'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["modifiedDateMarkup"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('topicDetails')->value['ModDate'],'%Y-%m-%d'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorName"] = new Smarty_variable(((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['FirstName'],'Admin')))." ".((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['LastName'],'User'))), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'],'/Author/Admin-User-99/'), null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp11=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('topicDetails')->value['FeedImage'],$_tmp11), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip(smarty_modifier_replace($_smarty_tpl->getVariable('topicDetails')->value['TopicDesc'],'"','&quot;')),false),160), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["pageContent"] = new Smarty_variable($_smarty_tpl->getVariable('topicDetails')->value['TopicDesc'], null, 2);?>
<?php }?>
<?php if ($_smarty_tpl->getVariable('FeedPage')->value!=''){?>
	<?php if ($_smarty_tpl->getVariable('pagetype')->value=='Feed Page'){?>
		<?php $_smarty_tpl->tpl_vars["currentID"] = new Smarty_variable($_smarty_tpl->getVariable('feedDetails')->value['FeedID'], null, 2);?>
		<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('feedDetails')->value['FeedID'], null, 2);?>
		<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('feedDetails')->value['FeedName'], null, 2);?>
		<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('feedDetails')->value['DomainKey'], null, 2);?>
		<?php $_smarty_tpl->tpl_vars["path"] = new Smarty_variable("Feed", null, 2);?>
	<?php }elseif($_smarty_tpl->getVariable('pagetype')->value=='Author Feed Page'){?>
		<?php $_smarty_tpl->tpl_vars["authorID"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['UserID'], null, 2);?>
		<?php $_smarty_tpl->tpl_vars["authorName"] = new Smarty_variable(($_smarty_tpl->getVariable('authorDetails')->value['FirstName'])." ".($_smarty_tpl->getVariable('authorDetails')->value['LastName']), null, 2);?>
		<?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'], null, 2);?>
	<?php }elseif($_smarty_tpl->getVariable('pagetype')->value=='Tag Page'){?>
		<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('tagDisplay')->value, null, 2);?>
		<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('tag')->value, null, 2);?>
		<?php $_smarty_tpl->tpl_vars["path"] = new Smarty_variable("Tag", null, 2);?>
	<?php }else{ ?><?php }?>
<?php }?>
<?php if ($_smarty_tpl->getVariable('AuthorPage')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('AuthorPage')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userID"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['UserID'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userFirstName"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['FirstName'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userLastName"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['LastName'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userFullName"] = new Smarty_variable(($_smarty_tpl->getVariable('authorDetails')->value['FirstName'])." ".($_smarty_tpl->getVariable('authorDetails')->value['LastName']), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userURL"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userEmail"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['EmailAddress'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['ImageURL'],'/img/staff-avatar.svg'), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userJobTitle"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['JobTitle'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userPhone"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['Phone'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["userBioDefault"] = new Smarty_variable("Currently, ".($_smarty_tpl->getVariable('userFullName')->value)." has not published any biographical information. Check back later for any updates. Thanks!", null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('userBioDefault')->value;?>
<?php $_tmp12=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userBio"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio'],$_tmp12), null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
<?php $_tmp13=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userFacebook"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['FacebookURL'],$_tmp13), null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
<?php $_tmp14=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userTwitter"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'],$_tmp14), null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedInstagram')->value;?>
<?php $_tmp15=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userInstagram"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['InstaURL'],$_tmp15), null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedLinkedin')->value;?>
<?php $_tmp16=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userLinkedIn"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['LinkedURL'],$_tmp16), null, 2);?>
<?php }?>
<?php if (($_smarty_tpl->getVariable('ListingPageFree')->value!='')||$_smarty_tpl->getVariable('ListingPagePrem')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["listingID"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['SearchListingID'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingURL"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['ListingURL'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingTitle"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['ListingTitle'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingSubTitle"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['SubTitle'], null, 2);?>
	<?php ob_start();?><?php echo $_smarty_tpl->getVariable('listingPlaceholder')->value;?>
<?php $_tmp17=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["listingLogo"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('listingDetails')->value['FeedImage'],$_tmp17), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingStreet"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['CompanyAddress'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingCity"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['CompanyCity'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingState"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['CompanyState'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingZip"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['CompanyZip'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingAddress"] = new Smarty_variable(((smarty_modifier_replace($_smarty_tpl->getVariable('listingDetails')->value['CompanyAddress'],' ','+'))).",".((smarty_modifier_replace($_smarty_tpl->getVariable('listingDetails')->value['CompanyCity'],' ','+')))."+".((smarty_modifier_replace($_smarty_tpl->getVariable('listingDetails')->value['CompanyState'],' ','+'))), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingPhone"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['CompanyPhone'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingWebsite"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['CompanyURL'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingDescription"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('listingDetails')->value['ListingDesc']),false),160), null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingContent"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['ListingDesc'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingVideo"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['VideoURL'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingFacebook"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['FBURL'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingInstagram"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['IGURL'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingTwitter"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['TWURL'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingYouTube"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['YTURL'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["listingLinkedIn"] = new Smarty_variable($_smarty_tpl->getVariable('listingDetails')->value['LIURL'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["hasSocial"] = new Smarty_variable(($_smarty_tpl->getVariable('listingFacebook')->value!='')||$_smarty_tpl->getVariable('listingInstagram')->value!=''||$_smarty_tpl->getVariable('listingTwitter')->value!=''||$_smarty_tpl->getVariable('listingYouTube')->value!=''||$_smarty_tpl->getVariable('listingLinkedIn')->value!='', null, 2);?>
<?php }?>
<?php if ($_smarty_tpl->getVariable('StaffPage')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('StaffPage')->value, null, 2);?>
<?php }?>

<?php if ($_smarty_tpl->getVariable('ContactPage')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('ContactPage')->value, null, 2);?>
<?php }?>

<?php if ($_smarty_tpl->getVariable('PreAppPage')->value!=''){?>
	<?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable($_smarty_tpl->getVariable('PreAppPage')->value, null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadID"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['LeadID'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadFirstName"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['FirstName'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadLastName"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['LastName'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadState"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['ShippingState'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadChildName"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['ChildName'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadIsPG"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['GuardPG'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadRelationToChild"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['GuardRelationship'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadContactMethod"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['GuardMethod'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadContactTime"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['BestContact'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadMonthlyBudget"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['MonthlyBudget'], null, 2);?>
	<?php $_smarty_tpl->tpl_vars["leadHowHear"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['HowHear'], null, 2);?>
<?php }?>
