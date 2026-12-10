<?php

class SearchAboutPageController extends YunkPageController 
{

	public $permission = 'searchaboutpage';
	
	/* Page specific code */
	public function makePage() {
		
		// get category list 
		$searchListing = Yunk::getModel('SearchListingData');
		$searchListingInsurance = Yunk::getModel('SearchListingInsuranceData');
		
		$listingDetails = $searchListing->getInfoAll(Yunk::getSessionUserVar('SearchListingID'));
		
		$params = explode('/',Yunk::getGetVar('var'));
		
		if (!isset($params[1]) || $params[1] == '') {
			$params[1] = 'description';
		}
		
		$this->arguments['subPage'] = $params[1];
		
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['pagename'] = 'About My Company'; // name of current page
		
		switch ($params[1]) {
			case 'staff':
				$this->arguments['searchaboutactivestaff'] = '_active'; // active nav item
			break;
			case 'clientfocus':
				$this->arguments['searchaboutactiveclient'] = '_active'; // active nav item
			break;
			case 'insurance':
			
				$checkInsList = $searchListingInsurance->getInsuranceByListing(Yunk::getSessionUserVar('SearchListingID'));
			
				// get insurance list
				$insuranceList['1199SEIU'] = 0;
				$insuranceList['AMERIGROUP'] = 0;
				$insuranceList['APS Healthcare'] = 0;
				$insuranceList['Aetna'] = 0;
				$insuranceList['Alliance'] = 0;
				$insuranceList['Ameri-Health'] = 0;
				$insuranceList['American Behavioral'] = 0;
				$insuranceList['Beech Street'] = 0;
				$insuranceList['Behavioral Health Systems'] = 0;
				$insuranceList['BlueCross and/or Blueshield'] = 0;
				$insuranceList['CCN'] = 0;
				$insuranceList['CHIPA / College Health'] = 0;
				$insuranceList['Cascade Health'] = 0;
				$insuranceList['Ceridian'] = 0;
				$insuranceList['ChoiceCare'] = 0;
				$insuranceList['Cigna'] = 0;
				$insuranceList['Cofinity'] = 0;
				$insuranceList['ComPsych'] = 0;
				$insuranceList['Corphealth'] = 0;
				$insuranceList['Coventry'] = 0;
				$insuranceList['First Choice Health'] = 0;
				$insuranceList['First Health'] = 0;
				$insuranceList['GHI / Group Health Incorporated'] = 0;
				$insuranceList['Great-West'] = 0;
				$insuranceList['Guardian'] = 0;
				$insuranceList['HFN'] = 0;
				$insuranceList['HIP / Health Insurance of New York'] = 0;
				$insuranceList['Harvard Pilgrim Health Care'] = 0;
				$insuranceList['Health Net'] = 0;
				$insuranceList['Holman Group'] = 0;
				$insuranceList['Horizon Healthcare'] = 0;
				$insuranceList['Humana'] = 0;
				$insuranceList['Integrated Health Plan'] = 0;
				$insuranceList['Interplan'] = 0;
				$insuranceList['Kaiser'] = 0;
				$insuranceList['LifeWise'] = 0;
				$insuranceList['MAMSI'] = 0;
				$insuranceList['MHN / Managed Health Network'] = 0;
				$insuranceList['Magellan Behavioral Health'] = 0;
				$insuranceList['MagnaCare'] = 0;
				$insuranceList['Medica'] = 0;
				$insuranceList['Medicaid'] = 0;
				$insuranceList['Medical Mutual'] = 0;
				$insuranceList['Medicare'] = 0;
				$insuranceList['Multiplan'] = 0;
				$insuranceList['NCPPO'] = 0;
				$insuranceList['ODS'] = 0;
				$insuranceList['Oxford'] = 0;
				$insuranceList['PHCS / Private Health Care Systems'] = 0;
				$insuranceList['Pacificare'] = 0;
				$insuranceList['PacificSource'] = 0;
				$insuranceList['PreferredOne'] = 0;
				$insuranceList['Providence'] = 0;
				$insuranceList['TRICARE'] = 0;
				$insuranceList['TriWest'] = 0;
				$insuranceList['Tufts'] = 0;
				$insuranceList['UniCare'] = 0;
				$insuranceList['Uniform'] = 0;
				$insuranceList['United'] = 0;
				$insuranceList['VMC'] = 0;
				$insuranceList['ValueOptions'] = 0;
				$insuranceList['WellPoint'] = 0;
				
				foreach ($checkInsList as $myIns) {
					$insuranceList[$myIns['InsuranceName']] = 1;
				}
			
				$this->arguments['insuranceList'] = $insuranceList;
			
				$this->arguments['searchaboutactiveinsurance'] = '_active';
			break;
			default:
				$this->arguments['searchaboutactive'] = '_active'; // active nav item
			break;
		}
		
		// set template
		$this->template = '/core/back/bodysearchabout.tpl';
		
	}	
	
	public function makeJS() {
		
		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
						
						tinymce.remove();
	$('textarea.tinymce').tinymce({
        plugins: [
			'advlist autolink lists link image charmap print preview anchor',
			'wordcount searchreplace visualblocks code fullscreen',
			'insertdatetime media table contextmenu paste jbimages emoticons textcolor'
		],
		toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons',
		convert_urls: 0,
		remove_script_host : 0,
		relative_urls: false,
		resize: 'both',
		extended_valid_elements: 'script[language|type|src]',
		rel_list: [
		    {title: 'Lightbox', value: 'lightbox'},
		    {title: 'Table of contents', value: 'toc'},
		    {title: 'Start', value: 'start'},
		    {title: 'Next', value: 'next'},
		    {title: 'Prev', value: 'prev'},
		    {title: 'No Follow', value: 'nofollow'}
		  ]
    });
					});
					
					function ethinicitySel() {
					
						var is1 = false;
						var is2 = false;
						
						$('#EditClientEthnicity1').val('');
						$('#EditClientEthnicity2').val('');
						
						if ($('#selEthAfrican').attr('checked')) { 
							if (is1) {
								$('#EditClientEthnicity2').val('African American'); 
								is2 = true;
							} else {
								$('#EditClientEthnicity1').val('African American'); 
								is1 = true;
							}
						} 
						
						if ($('#selEthLatino').attr('checked')) { 
							if (is1) {
								$('#EditClientEthnicity2').val('Latino'); 
								is2 = true;
							} else {
								$('#EditClientEthnicity1').val('Latino'); 
								is1 = true;
							}
						} 
						
						if (is2) {
							$('#selEthPacific').attr('checked',false);
							$('#selEthAsian').attr('checked',false);
							$('#selEthNative').attr('checked',false);
							$('#selEthOther').attr('checked',false);
							return;
						}
						
						if ($('#selEthPacific').attr('checked')) { 
							if (is1) {
								$('#EditClientEthnicity2').val('Pacific Islander'); 
								is2 = true;
							} else {
								$('#EditClientEthnicity1').val('Pacific Islander'); 
								is1 = true;
							}
						} 
						
						if (is2) {
							$('#selEthAsian').attr('checked',false);
							$('#selEthNative').attr('checked',false);
							$('#selEthOther').attr('checked',false);
							return;
						}
						
						if ($('#selEthAsian').attr('checked')) { 
							if (is1) {
								$('#EditClientEthnicity2').val('Asian'); 
								is2 = true;
							} else {
								$('#EditClientEthnicity1').val('Asian'); 
								is1 = true;
							}
						} 
						
						if (is2) {
							$('#selEthNative').attr('checked',false);
							$('#selEthOther').attr('checked',false);
							return;
						}
						
						if ($('#selEthNative').attr('checked')) { 
							if (is1) {
								$('#EditClientEthnicity2').val('Native American'); 
								is2 = true;
							} else {
								$('#EditClientEthnicity1').val('Native American'); 
								is1 = true;
							}
						} 
						
						if (is2) {
							$('#selEthOther').attr('checked',false);
							return;
						}
						
						if ($('#selEthOther').attr('checked')) { 
							if (is1) {
								$('#EditClientEthnicity2').val('Other'); 
								is2 = true;
							} else {
								$('#EditClientEthnicity1').val('Other'); 
								is1 = true;
							}
						} 
						
					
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