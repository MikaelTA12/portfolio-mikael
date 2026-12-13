<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $name ?> - Portfolio</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:system-ui,sans-serif;background:#0f172a;color:#e2e8f0;line-height:1.6}
.container{max-width:800px;margin:0 auto;padding:20px}
header{text-align:center;padding:60px 20px 40px}
header h1{font-size:32px;color:#fff}
header p{color:#38bdf8;font-size:18px;margin-top:8px}
section{background:#1e293b;padding:24px;border-radius:12px;margin-bottom:20px}
h2{color:#38bdf8;margin-bottom:12px;font-size:20px}
.skills{display:flex;flex-wrap:wrap;gap:8px}
.skill{background:#0ea5e9;color:#fff;padding:6px 14px;border-radius:20px;font-size:14px}
.project{background:#0f172a;padding:16px;border-radius:8px;margin-bottom:12px}
.project h3{color:#fff}
.project small{color:#38bdf8}
.project p{margin-top:6px;color:#cbd5e1}
footer{text-align:center;color:#64748b;padding:20px;font-size:14px}
</style>
</head>
<body>
<div class="container">
<header>
<h1><?= $name ?></h1>
<p><?= $role ?></p>
</header>

<section>
<h2>Tentang Saya</h2>
<p><?= $about ?></p>
</section>

<section>
<h2>Skills</h2>
<div class="skills">
<?php foreach($skills as $s): ?>
<span class="skill"><?= $s ?></span>
<?php endforeach; ?>
</div>
</section>

<section>
<h2>Projects</h2>
<?php foreach($projects as $p): ?>
<div class="project">
<h3><?= $p['title'] ?></h3>
<small><?= $p['tech'] ?></small>
<p><?= $p['desc'] ?></p>
</div>
<?php endforeach; ?>
</section>
  
  <section>
<h2>Contact</h2>
<p style="margin-bottom:12px">Tertarik kerja sama? Hubungi saya:</p>
<p>📧 Email: <a href="mailto:mikaeltigana@gmail.com" style="color:#38bdf8">mikaeltigana@gmail.com</a></p>
<p>💬 WhatsApp: <a href="https://wa.me/62895359973561" style="color:#38bdf8">0895-3599-73561</a></p>
  </section>

<footer>&copy; 2026 <?= $name ?> - Dibuat dengan CodeIgniter 4 dari HP</footer>
</div>
</body>
</html>