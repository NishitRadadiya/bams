<?php
$zip = new ZipArchive;
$res = $zip->open('file.zip');
if ($res === TRUE) {
  $zip->extractTo('/var/www/vhosts/letsrecycle.in/bams.letsrecycle.in/');
  $zip->close();
  echo 'woot!';
} else {
  echo 'doh!';
}
?>