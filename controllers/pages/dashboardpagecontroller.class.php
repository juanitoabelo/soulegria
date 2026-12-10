<?php

class DashboardPageController extends YunkPageController 
{
	
	public $permission = 'dashboardpage';
	
	/* Page specific code */
	public function makePage() {
	
		// get todo list and trouble tickets
		$toDo = Yunk::getModel('ToDoData');
		$troubleTicket = Yunk::getModel('TroubleTicketData');
		$user = Yunk::getModel('UserData');
		$lead = Yunk::getModel('LeadData');
		
		$userList = $user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		$tempList = $toDo->getToDo(Yunk::getSessionUserVar('UserID'));
		$troubleTicketList = $troubleTicket->getTroubleTickets(Yunk::getSessionUserVar('UserID'));
		
		$toDoList = array();
		
		foreach ($tempList as $toDoItem) {
				
			if ($toDoItem['LeadID']) {
				$leadDisposition = $lead->getInfo('Disposition',$toDoItem['LeadID']);
				
				$toDoItem['LastModifiedDate'] = $lead->getInfo('LastModifiedDate',$toDoItem['LeadID']);
				
				$toDoItem['Disposition'] = $leadDisposition;
				$toDoList[] = $toDoItem;
				
			} else {
				$toDoItem['Disposition'] = 0;
				$toDoList[] = $toDoItem;
			}
			
		}
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Dashboard'; // name of current page
		$this->arguments['dashboardactive'] = '_active'; // active nav item
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['troubleTicketList'] = $troubleTicketList;
		$this->arguments['coUserList'] = $userList;
		$this->arguments['disposition'] = '0';
		$this->arguments['toDoUserID'] = Yunk::getSessionUserVar('UserID');
	
		// set template
		$this->template = '/core/back/bodydashboard.tpl';
		
	}	
	
	public function makeJS() {
	
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
			$(window).load(function() { 
				jQuery.fx.off = true;
				
				$('#ReminderDate').datepicker({ dateFormat: 'MM d, yy' });
				doPage();
			});
			
			function doDashHelper(formID,ajaxName,viewDiv,isView,showID,isPage) {
				var formdata = $('#'+formID).serialize();
				formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
				
				var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
				if (isView) {
					$('#'+viewDiv).html(tempsection);
				}
				$.ajax({
					type: 'POST',
					url: '".THEFULLURL."ajax/'+ajaxName+'/',
					data: formdata,
					timeout: 20000000,
					error: function (XMLHttpRequest, textStatus, errorThrown) {},
					success: function (data) {
						if (isView) {
							(showID != '') ? $('#'+viewDiv).html('<div id=\''+showID+'\'>'+$(data).find('#'+showID).html()+'</div>') : $('#'+viewDiv).html(data);
							
							$('#ReminderDate').datepicker({ dateFormat: 'MM d, yy' });
							
							if (isPage) {
								doPage();
							}
						} else {
							var n = noty({text: 'Done',type: 'success',timeout: 3000,}); 
						}
					}
				});
				return false;
			}
			
			function doLeadHelper(formID,ajaxName,viewDiv,isView,showID,isPage) {
					var formdata = $('#'+formID).serialize();
					formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
					
					var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
					if (isView) {
						$('#'+viewDiv).html(tempsection);
					}
					$.ajax({
						type: 'POST',
						url: '".THEFULLURL."ajax/'+ajaxName+'/',
						data: formdata,
						timeout: 20000000,
						error: function (XMLHttpRequest, textStatus, errorThrown) {},
						success: function (data) {
							if (isView) {
								(showID != '') ? $('#'+viewDiv).html('<div id=\''+showID+'\'>'+$(data).find('#'+showID).html()+'</div>') : $('#'+viewDiv).html(data);
								if (isPage) {
									doPage();
								}
								$('#ReminderDate').datepicker({ dateFormat: 'MM d, yy' });
							} else {
								var n = noty({text: 'Done',type: 'success',timeout: 3000,}); 
							}
						}
					});
					return false;
				}
				
			function selDisp(theDisp) {	
				$('#SelD'+$('#Disposition-View').val()).attr('class', 'rbutton');
							
				$('input[name=\"Disposition\"]').val(theDisp);
						
				$('#SelD'+theDisp).attr('class', 'rbutton_active');
						
				doDashHelper('ViewNoteToDoD','ToDo','ToDoList',1,'InnerNoteToDoList',1);
						
				return false;
			}
				
			function convertLead() {
						var formdata = $('#AddAClientForm').serialize();
						formdata = formdata+'&TheHash={$tempHash}&apikey=".APIKEY."&token=".Yunk::getSessionVar('YunkToken')."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
		
						$('#submit-wrapper').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."api/NewClientSimple/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								
								//alert(data);
								
								var dataArray = data.split('-');
								
								if (dataArray[0] == 0) {
									alert(dataArray[2]);
									
									var tempsection = '<input class=\"button\" value=\"Submit\" id=\"rush\" name=\"continue\" type=\"submit\" ><br />';
		
									$('#submit-wrapper').html(tempsection);
									
								} else {
									
									window.location = '".THEFULLURL."protected/client/&LVC='+dataArray[0];
									
								}
								
							}
						});
						
						return false;
					}
					
					function changeCoType() {
						
						var typeID = $('#ChangeCoTypeID').val();
						
						$('#CompanyType').val(typeID);
						
						return doHelper('GetReferCo','Lead','SelectCompanyHold',1,'',0);
						
					}
					
					function doRefer(companyID) {
						
						var productID = $('#ProductID'+companyID).val();
						
						$('#CompanyID').val(companyID);
						$('#ProductID').val(productID);
						
						return doHelper('DoRefer','Lead','outer_content',1,'',0);
						
					}
			
			";
		

		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));

		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>