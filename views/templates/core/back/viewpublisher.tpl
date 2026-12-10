<div class='page_head'>Publisher Info</div>
<form id='ViewPublisher' name='ViewPublisher'>
	<input type='hidden' id='Action' name='Action' value='view' />
	<input type='hidden' id='PublisherID' name='PublisherID' value='{$publisherDetails.PublisherID}' />
</form>
<div style='position:relative;float:left;padding:10px;width:500px;' id='PublisherDetails'>
	<form id='EditPublisher' name='EditPublisher' onsubmit='return doHelper("EditPublisher","publisher","",0,"",0);'>
    	<input type='hidden' id='Action' name='Action' value='edit' />
    	<input type='hidden' name='PublisherID' value='{$publisherDetails.PublisherID}' />
        <div style='position:relative;float:left;width:250px;'>
        	<div>Publisher Name:</div>
        	<div><input type='text' class='textbox' name='EditPubName' value='{$publisherDetails.PubName}' /></div>
        </div>
        <div style='position:relative;float:left;width:250px;'>
            <div>Created:</div>
        	<div>{$publisherDetails.CreatedDate}</div>
        </div>
        <div style='position:relative;float:left;width:500px;height:20px;'></div>
        <div style='position:relative;float:left;width:250px;'>
        	<div>Email:</div>
        	<div><input type='text' class='textbox' name='EditEmailAddress' value='{$publisherDetails.EmailAddress}' /></div>
        </div>
        <div style='position:relative;float:left;width:250px;'>
        	<div>Password:</div>
        	<div><input type='password' class='textbox' name='EditPassword' value='{$publisherDetails.Password}' /></div>
        </div>
        <div style='clear:both;'></div>
        <div style='position:relative;width:500px;height:20px;'></div>
        <div><input type='submit' class='button' name='save' value='Save' /></div>
    </form>
</div>

<div style='position:relative;clear:both;'></div>

{include file="viewpublishercampaignlist.tpl"}