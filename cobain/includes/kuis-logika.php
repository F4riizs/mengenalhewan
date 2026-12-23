<?php
/* =====================================================================
   LOGIKA KUIS (sesi + redirect setelah POST)
   Dijalankan sebelum HTML apa pun dikirim, karena memakai header().
   Isi soal disimpan di $_SESSION['q']:
     s = daftar 5 soal [id jawaban, o = 4 pilihan], i = nomor soal,
     skor = jumlah benar, a = pilihan yang dijawab (null = belum)
   Tampilan halaman kuis ada di index.php (bagian $p === 'kuis').
   ===================================================================== */

if ($p === 'kuis') {
  $aksi = $_GET['aksi'] ?? '';
  $valid = isset($_SESSION['q']);
  if ($valid) foreach ($_SESSION['q']['s'] as $x)
    if (!isset($A[$x['id']]) || array_diff($x['o'], array_keys($A))) { $valid = false; break; }

  if ($aksi === 'mulai' || !$valid) {
    $ids = array_keys($A); shuffle($ids); $soal = [];
    foreach (array_slice($ids, 0, 5) as $id) {
      $o = array_diff(array_keys($A), [$id]); shuffle($o);
      $o = array_slice($o, 0, 3); $o[] = $id; shuffle($o);
      $soal[] = ['id'=>$id, 'o'=>$o];
    }
    $_SESSION['q'] = ['s'=>$soal, 'i'=>0, 'skor'=>0, 'a'=>null];
    if ($aksi === 'mulai') { header('Location: '.url('kuis')); exit; }
  }
  $Q = &$_SESSION['q'];
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && $Q['a'] === null && isset($Q['s'][$Q['i']])) {
    $pil = (int)($_POST['pilih'] ?? -1); $s = $Q['s'][$Q['i']];
    if (isset($s['o'][$pil])) { $Q['a'] = $pil; if ($s['o'][$pil] === $s['id']) $Q['skor']++; }
    header('Location: '.url('kuis')); exit;
  }
  if ($aksi === 'lanjut' && $Q['a'] !== null) { $Q['i']++; $Q['a'] = null; header('Location: '.url('kuis')); exit; }
  unset($Q);
}
