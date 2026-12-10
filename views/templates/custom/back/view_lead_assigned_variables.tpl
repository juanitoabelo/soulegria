{*
	<!--==============================
	# LEAD ASSIGNED VARIABLES - ADMIN
	================================-->
*}

{assign var="leadID" value=$leadDetails.LeadID scope=root}
{assign var="leadStatus" value=$leadDetails.Status scope=root}
{assign var="leadDisposition" value=$leadDetails.Disposition scope=root}
{assign var="leadFirstName" value=$leadDetails.FirstName scope=root}
{assign var="leadLastName" value=$leadDetails.LastName scope=root}
{assign var="leadState" value=$leadDetails.ShippingState scope=root}
{assign var="leadChildName" value=$leadDetails.ChildName scope=root}
{assign var="leadIsPG" value=$leadDetails.GuardPG scope=root}
{assign var="leadRelationToChild" value=$leadDetails.GuardRelationship scope=root}
{assign var="leadContactMethod" value=$leadDetails.GuardMethod scope=root}
{assign var="leadContactTime" value=$leadDetails.BestContact scope=root}
{assign var="leadMonthlyBudget" value=$leadDetails.MonthlyBudget scope=root}
{assign var="leadHowHear" value=$leadDetails.HowHear scope=root}

{assign var="leadStatus1" value="Applicant" scope=root}
{assign var="leadStatus2" value="Assigned" scope=root}
{assign var="leadStatus3" value="Buyer" scope=root}
{assign var="leadStatus4" value="Deactivated" scope=root}
{assign var="leadStatus5" value="Enrolled" scope=root}
{assign var="leadStatus6" value="Filed" scope=root}
{assign var="leadStatus7" value="Prospect" scope=root}
{assign var="leadStatus8" value="Referred" scope=root}

{assign var="leadDisposition1" value="High Priority" scope=root}
{assign var="leadDisposition2" value="HPL" scope=root}
{assign var="leadDisposition3" value="Low Priority" scope=root}
{assign var="leadDisposition4" value="Missed Call" scope=root}
{assign var="leadDisposition5" value="Web-Form" scope=root}
{assign var="leadDisposition6" value="Phone Call" scope=root}
{assign var="leadDisposition7" value="YOQ" scope=root}
{assign var="leadDisposition8" value="" scope=root}




