<?
include('inc.header.php');
include('inc.menu.php');
include('class/class.social.php');
$Social = new Social();
?>
  <script src="js/video_app.js" type="text/javascript"></script>
<?

$_SESSION['developerKey'] = $Social->getYoutubeDeveloperKey();






?>
<?php
        // if $_GET['status'] is populated then we have a response
        // about a syndicated upload from YouTube's servers
        if (isset($_GET['status'])) {
            (isset($_GET['code']) ? $code = $_GET['code'] : $code = null);
            (isset($_GET['id']) ? $id = $_GET['id'] : $id = null);
            print '<div id="generalStatus">' .
                   $Social->uploadStatus($_GET['status'], $code, $id) .
                  '<div id="detailedUploadStatus"></div></div>';
         }
    ?>
<!-- Authentication status -->
    <div id="authStatus">Authentication status:
    <?php
      if ($Social->authenticated()) {
          print 'authenticated <br />';
      } else {
        echo '<div id="generateAuthSubLink"><a href="#"
                    onclick="ytVideoApp.presentAuthLink();
                    return false;">Click here to generate authentication link</a>
              </div>';
		
    }
    ?>
      <!-- General status -->
    <?php
        if ($Social->authenticated()){
             $Social->printAuthenticatedActions();
        }
    ?>