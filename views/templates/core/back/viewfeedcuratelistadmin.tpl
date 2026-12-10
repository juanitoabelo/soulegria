<table id='sorttable' cellspacing='1' class='curate table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
      <th>Select Feed</th>
			<th>Test Feed</th>
			<th>RSS Feed URL</th>
			<th>Feed Keywords</th>
			<th>Min Char</th>
			<th>Status</th>
		</tr>
	</thead>

	<tbody>
		{foreach from=$feedList item=myFeed}
		<tr>
			<td>
				<a href='#' onclick='return doHelper("ViewFeedCurate{$myFeed.FeedCurateID}","FeedCurate","outer_content",1,"",0);'>View/Edit</a>
				<form id='ViewFeedCurate{$myFeed.FeedCurateID}' name='ViewFeedCurate{$myFeed.FeedCurateID}'>
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' id='FeedCurateID' name='FeedCurateID' value='{$myFeed.FeedCurateID}' />
				</form>
			</td>
			<td><a class="clr-primary" target="_blank" href='/local/feedread/cron/testsingle.php?FeedCurateID={$myFeed.FeedCurateID}'>Test Link</a></td>
			<td><a class="clr-dgry" target="_blank" href="{$myFeed.RSSURL}" rel="nofollow">{$myFeed.RSSURL|regex_replace:'/\w+\:\/\//':''}</a></td>
			<td>{$myFeed.Keywords|wordwrap|truncate:200}</td>
			<td>{$myFeed.MinChar} Characters</td>
			<td>
        {if $myFeed.Status == 'Active'}
        <span class="clr-success">{$myFeed.Status}</span>
        {else}
        <span class="clr-warning">{$myFeed.Status}</span>
        {/if}
      </td>
		</tr>
		{/foreach}
	</tbody>
</table>

<div id="pager" class="pager">
  <form class='form-inline'>
    <img src='{$THEFULLURL}img/pager/first.png' class='first' />
    <img src='{$THEFULLURL}img/pager/prev.png' class='prev' />
    <input type='text' class='pagedisplay form-control wdt100' />
    <img src='{$THEFULLURL}img/pager/next.png' class='next' />
    <img src='{$THEFULLURL}img/pager/last.png' class='last' />
    <select class='pagesize form-control wdt100'>
      <option selected='selected'  value='10'>10</option>
      <option value='20'>20</option>
      <option value='30'>30</option>
      <option  value='40'>40</option>
    </select>
  </form>
</div>