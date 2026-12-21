<?php
// Slaat de vinkjes "Dit wil ik" van Ester op (alieke.design/ester).
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-LiteSpeed-Cache-Control: no-cache');

// Bewaar het bestand buiten de websitemap, zodat een nieuwe deploy het niet wist.
$buiten = dirname(__DIR__, 2);
$map = is_writable($buiten) ? $buiten : __DIR__;
$bestand = $map . '/ester-keuzes.json';

function lees($fh) { rewind($fh); $t = stream_get_contents($fh); $d = json_decode($t ?: '{}', true); return is_array($d) ? $d : []; }

$fh = fopen($bestand, 'c+');
if (!$fh) { http_response_code(500); echo '{}'; exit; }
flock($fh, LOCK_EX);
$data = lees($fh);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $in = json_decode(file_get_contents('php://input'), true);
  $k = is_array($in) && isset($in['k']) ? $in['k'] : '';
  if (!is_string($k) || !preg_match('/^[0-9]{1,2}[A-E]$/', $k)) { flock($fh, LOCK_UN); fclose($fh); http_response_code(400); echo '{}'; exit; }
  if (!empty($in['v'])) { $data[$k] = date('c'); } else { unset($data[$k]); }
  ftruncate($fh, 0); rewind($fh); fwrite($fh, json_encode($data)); fflush($fh);
}
flock($fh, LOCK_UN); fclose($fh);
echo json_encode((object)$data);
