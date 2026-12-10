<?php

class GlossaryPageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		$params = explode('/',Yunk::getGetVar('var'));

		$glossaryWord = $params[1];

		$glossary = Yunk::getModel('GlossaryData');

		if ($glossaryWord == '' || strlen($glossaryWord) == 1) {
			if ($glossaryWord != '') {
				$glossaryList = $glossary->getWordList($glossaryWord);
			} else {
				$glossaryList = $glossary->getWordList($glossaryWord);
			}

			$this->arguments['glossaryLetter'] = $glossaryWord;

			$this->arguments['glossaryList'] = $glossaryList;

			if ($glossaryWord != '') {
				$glossaryLetter = $glossaryWord.'/';
				$glossaryWord = 'Letter '.$glossaryWord;
			} else {
				$glossaryLetter = '';
			}

			$this->arguments['title_append'] = 'Glossary '.$glossaryWord.' | '.RFC_CO_NAME;

			$this->arguments['meta_key'] = $glossaryWord;
			$this->arguments['meta_desc'] = 'Glossary: '.$glossaryWord.' at '.RFC_CO_NAME;

      $this->arguments['ScriptSchemaGlossary'] = '
      <script type="application/ld+json">
        {"@context":"https://schema.org",
          "@type":"CollectionPage",
          "mainEntityOfPage":"'.THEFULLURL.'Glossary/'.$glossaryLetter.'",
          "mainEntity":"'.PROP_MAIN_ENT.'",
          "headline":"'.RFC_CO_NAME.' Glossary: '.$glossaryWord.'",
          "description":"'.$this->arguments['meta_desc'].'"
        }
      </script>
      <script type="application/ld+json">
        {"@context": "https://schema.org",
         "@type":"BreadcrumbList",
         "itemListOrder":"Ascending",
         "itemListElement":
         [
          {"@type":"ListItem",
           "position": 1,
           "item":
           {"@id":"'.THEFULLURL.'",
            "name":"'.PAGE_HOME_TITLE.'"
           }
          },
          {"@type":"ListItem",
           "position": 2,
           "item":
           {"@id":"'.THEFULLURL.'Glossary/'.$glossaryLetter.'",
            "name":"'.$this->arguments['title_append'].'"
           }
          }
         ]
        }
      </script>
      ';

			$this->arguments['GlossaryPage'] = GLOSSARY_PAGE;
			$this->arguments['GlossaryPageCSS'] = '';
			$this->arguments['GlossaryPageJS'] = '';

			$this->template = 'core/front/bodyglossary.tpl';

		} else {
			$wordDetail = $glossary->getWordByDomainKey($glossaryWord);

			if (!$wordDetail) {
				header("HTTP/1.1 404 Not Found");
				$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
				$this->arguments['title_append'] = '404';
				$this->template = 'body404.tpl';
				return;
			} else {

				$this->arguments['wordDetail'] = $wordDetail;
				$this->arguments['title_append'] = $wordDetail['GlossaryWord'].' | '.RFC_CO_NAME;

				$this->arguments['meta_key'] = $wordDetail['GlossaryWord'];
				$this->arguments['meta_desc'] = 'Definition of '.$glossaryWord.' at '.RFC_CO_NAME;

        $this->arguments['ScriptSchemaGlossaryWord'] = '
        <script type="application/ld+json">
          {"@context":"https://schema.org",
            "@type":"ItemPage",
            "mainEntityOfPage":"'.THEFULLURL.'Glossary/'.$wordDetail['GlossaryWord'].'/",
            "mainEntity":"'.PROP_MAIN_ENT.'",
            "headline":"'.$wordDetail['GlossaryWord'].'",
            "description":"'.$this->arguments['meta_desc'].'"
          }
        </script>
        <script type="application/ld+json">
          {"@context": "https://schema.org",
           "@type":"BreadcrumbList",
           "itemListOrder":"Ascending",
           "itemListElement":
           [
            {"@type":"ListItem",
             "position": 1,
             "item":
             {"@id":"'.THEFULLURL.'",
              "name":"'.PAGE_HOME_TITLE.'"
             }
            },
            {"@type":"ListItem",
             "position": 2,
             "item":
             {"@id":"'.THEFULLURL.'Glossary/",
              "name":"Glossary | '.RFC_CO_NAME.'"
             }
            },
            {"@type":"ListItem",
             "position": 3,
             "item":
             {"@id":"'.THEFULLURL.'Glossary/'.$wordDetail['GlossaryWord'].'",
              "name":"'.$this->arguments['title_append'].'"
             }
            }
           ]
          }
        </script>
        ';

        $this->arguments['GlossaryPage'] = GLOSSARY_PAGE;

				$this->template = 'core/front/bodyglossaryword.tpl';
			}
		}

	}

	public function makeJS() {

		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() {
						jQuery.fx.off = true;
					});

					";

		// pack the javascript
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));

		$packed = $packer->pack();

		$headJS = $packed;

		$this->arguments['headJS'] = $headJS;

	}

}

?>