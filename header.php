<?php if (!isset($clinic)) require_once __DIR__ . '/data.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Personalized naturopathic healthcare focused on women's health, fertility, pregnancy, skin and digestion.">
  <title>Dr. Sophia Chachula, ND | Helping Women Feel Their Best</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/js/script.js">
</head>
<body>
<div class="topbar">
 <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div class="top-book"><a href="#contact">Accepting New Patients</a><span>|</span><a href="#contact">Returning Patients</a></div>
  <div class="top-contact"><a href="mailto:<?= htmlspecialchars($clinic['email']) ?>"><i class="fa-regular fa-envelope"></i> <?= htmlspecialchars($clinic['email']) ?></a><a href="tel:<?= preg_replace('/[^0-9+]/','',$clinic['phone']) ?>"><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($clinic['phone']) ?></a><a aria-label="Instagram" href="#instagram"><i class="fa-brands fa-instagram"></i></a><a aria-label="Facebook" href="#instagram"><i class="fa-brands fa-facebook-f"></i></a></div>
 </div>
</div>
<header class="site-header sticky-top">
 <nav class="navbar navbar-expand-lg">
  <div class="container">
   <a class="navbar-brand" href="#home"><span class="brand-script">Dr. Sophia</span><small>CHACHULA, ND</small></a>
   <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
   <div class="collapse navbar-collapse" id="mainNav">
    <ul class="navbar-nav ms-auto align-items-lg-center">
     <?php foreach ($navigation as $item): ?>
      <?php if (!empty($item['children'])): ?>
       <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="<?= htmlspecialchars($item['url']) ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= htmlspecialchars($item['label']) ?></a>
        <ul class="dropdown-menu"><?php foreach ($item['children'] as $child): ?><li><a class="dropdown-item" href="<?= htmlspecialchars($child['url']) ?>"><?= htmlspecialchars($child['label']) ?></a></li><?php endforeach; ?></ul>
       </li>
      <?php else: ?><li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($item['url']) ?>"><?= htmlspecialchars($item['label']) ?></a></li><?php endif; ?>
     <?php endforeach; ?>
     <li class="nav-item ms-lg-3"><a class="btn btn-dark-green" href="<?= htmlspecialchars($clinic['booking_url']) ?>">Book a Free Discovery Call</a></li>
    </ul>
   </div>
  </div>
 </nav>
</header>
