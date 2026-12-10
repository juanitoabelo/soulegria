<?php 
	class YRSS
	{
		public function GetFeed()
		{
			return $this->getDetails() . $this->getItems();
		}

		public function GetFeedByFeed($feedID)
		{
			return $this->getDetails() . $this->getItemsFeed($feedID);
		}

		private function dbConnect()
		{
			DEFINE ('LINK', mysql_connect (DB_HOST, DB_USER, DB_PASS));
		}

		private function getDetails()
		{
			$detailsTable = "tblSearchArticles";
			$this->dbConnect($detailsTable);
			$query = "SELECT * FROM ". $detailsTable." ORDER BY SearchArticleID DESC";
			$result = mysql_db_query (DB_NAME, $query, LINK);

			while($row = mysql_fetch_array($result))
			{
				$details ='<?xml version="1.0" encoding="ISO-8859-1" ?>
				<rss xmlns:atom="http://www.w3.org/2005/Atom" version="2.0">
					<channel>
						<title>'.RSSSITENAME.'</title>
						<link>'.THEFULLURL.'rss.php</link>
						<atom:link href="'.THEFULLURL.'rss.php" rel="self" type="application/rss+xml" />
						<category>'.PROP_SPECIALTY1.'</category>
						<image>
						<url>'.RFC_CO_BANNER_COLOR_PNG.'</url>
							<title>'.RSSSITENAME.'</title>
							<link>'.THEFULLURL.'rss.php</link>
						</image>
						<description>'.RSSSITENAME.' RSS Feed</description>
						<language>en-us</language>';
			}
			return $details;
		}

		private function getItems()
		{
			$itemsTable = "tblSearchArticles";
			$this->dbConnect($itemsTable);
			$query = "SELECT * FROM ". $itemsTable." WHERE IsApproved=1 ORDER BY SearchArticleID DESC";
			$result = mysql_db_query (DB_NAME, $query, LINK);
			$items = '';

			$useURL =substr(THEFULLURL,0,(strlen(THEFULLURL)-1));

			while($row = mysql_fetch_array($result))
			{
				$tmpTitle = str_ireplace('&', 'and', $row['ArticleTitle']);
				$items .= '
				<item>
					<title>'.$tmpTitle.'</title>
					<link>'.THEFULLURL.'FeedItem/'. $row['DomainKey'] .'/</link>
					<guid>'.THEFULLURL.'FeedItem/'. $row['DomainKey'] .'/</guid>
					<description><![CDATA['. $row["MetaDesc"] .']]></description>
					<pubDate>'.date(DATE_RSS, strtotime($row['PostDate'])).'</pubDate>
				</item>';
			}
			$items .= '
			</channel>
			</rss>';
			return $items;
		}

		private function getItemsFeed($feedID)
		{
			$itemsTable = "tblSearchArticles";
			$this->dbConnect($itemsTable);

			$query = "SELECT tblSearchArticles.* FROM tblSearchArticles INNER JOIN tblFeedListings ON tblSearchArticles.SearchArticleID=tblFeedListings.SearchArticleID WHERE IsApproved=1 AND FeedID=".$feedID." ORDER BY tblSearchArticles.SearchArticleID DESC";

			//$query = "SELECT * FROM ". $itemsTable." WHERE IsApproved=1 ORDER BY SearchArticleID DESC";
			$result = mysql_db_query (DB_NAME, $query, LINK);
			$items = '';

			$useURL =substr(THEFULLURL,0,(strlen(THEFULLURL)-1));


			while($row = mysql_fetch_array($result))
			{
				$tmpTitle = str_ireplace('&', 'and', $row['ArticleTitle']);
				$items .= '
				<item>
					<title>'. $tmpTitle .'</title>
					<link>'.THEFULLURL.'FeedItem/'. $row['DomainKey'] .'/</link>
					<guid>'.THEFULLURL.'FeedItem/'. $row['DomainKey'] .'/</guid>
					<description><![CDATA['.$row["MetaDesc"].']]></description>
					<pubdate>'.date(DATE_RSS, strtotime($row['PostDate'])).'</pubdate>
				</item>';
			}
			$items .= '
			</channel>
			</rss>';
			return $items;
		}

	}
 
?>