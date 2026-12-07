<?php
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/header.php';
?>
<main>
<section class="hero-section" id="home">
 <div class="container"><div class="hero-copy"><p class="eyebrow">PERSONALIZED NATUROPATHIC CARE</p><h1>Helping women<br><em>feel their best.</em></h1><p>Personalized healthcare to unleash your potential.</p><a class="btn btn-dark-green" href="#contact">Book a Free Discovery Call <i class="fa-solid fa-arrow-right ms-2"></i></a></div></div>
</section>

<section class="section-pad" id="meet"><div class="container"><div class="row align-items-center g-5">
 <div class="col-lg-6"><div class="portrait-frame"><img src="assets/images/dr-sophia.jpg" alt="Dr. Sophia Chachula" onerror="this.src='assets/images/placeholder.svg'"></div></div>
 <div class="col-lg-6"><p class="eyebrow">GET TO KNOW YOUR NATUROPATH</p><h2>Meet Dr. Sophia Chachula, ND</h2><p class="lead-copy">It’s time to unleash your potential.</p><p>Dr. Sophia Chachula, ND is passionate about helping women optimize their own health and wellness to become their best selves. Her clinical practice focuses on women’s health and wellness, with a special interest in optimizing fertility, pregnancy and newborn care, as well as addressing hormonal dysfunctions, including PCOS, acne, thyroid conditions and digestive disorders.</p><div class="credential-row"><span>OAND</span><span>CAND</span><span>CCNM</span><span>HBSc · ND</span></div><a class="text-link" href="#clinical-focus">Learn More <i class="fa-solid fa-arrow-right"></i></a></div>
</div></div></section>

<section class="section-pad soft-bg" id="clinical-focus"><div class="container"><div class="section-heading text-center"><p class="eyebrow">PERSONALIZED SUPPORT</p><h2>Clinical Focus</h2><p>Start your wellness journey.</p></div><div class="row g-4">
<?php foreach ($clinicalFocus as $focus): ?><div class="col-sm-6 col-lg-3"><article class="focus-card"><img src="<?= htmlspecialchars($focus['image']) ?>" alt="<?= htmlspecialchars($focus['title']) ?>" onerror="this.src='assets/images/placeholder.svg'"><div class="focus-body"><h3><?= htmlspecialchars($focus['title']) ?></h3><p><?= htmlspecialchars($focus['description']) ?></p><a href="#conditions" class="text-link">Click here <i class="fa-solid fa-arrow-right"></i></a></div></article></div><?php endforeach; ?>
</div></div></section>

<section class="connect-banner"><div class="container text-center"><p class="eyebrow">YOUR HEALTH, YOUR JOURNEY</p><h2>Let’s connect to explore how<br>we can work together.</h2><a href="#contact" class="btn btn-light-outline">Book a Discovery Call</a></div></section>

<section class="section-pad" id="services"><div class="container"><div class="section-heading"><p class="eyebrow">INDIVIDUALIZED NATUROPATHIC CARE</p><h2>Services</h2><p>Healing your body. <em>Inside. Out.</em></p></div>
<div id="servicesCarousel" class="carousel slide" data-bs-ride="false"><div class="carousel-inner">
<?php foreach (array_chunk($services, 2) as $chunkIndex => $chunk): ?><div class="carousel-item <?= $chunkIndex === 0 ? 'active' : '' ?>"><div class="row g-4"><?php foreach ($chunk as $service): ?><div class="col-md-6"><article class="service-card"><img src="<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['title']) ?>" onerror="this.src='assets/images/placeholder.svg'"><div class="service-content"><h3><?= htmlspecialchars($service['title']) ?></h3><p><?= htmlspecialchars($service['description']) ?></p><a href="#contact" class="text-link">Learn More <i class="fa-solid fa-arrow-right"></i></a></div></article></div><?php endforeach; ?></div></div><?php endforeach; ?>
</div><div class="carousel-controls"><button class="carousel-control-prev" type="button" data-bs-target="#servicesCarousel" data-bs-slide="prev" aria-label="Previous services"><span class="carousel-control-prev-icon"></span></button><button class="carousel-control-next" type="button" data-bs-target="#servicesCarousel" data-bs-slide="next" aria-label="Next services"><span class="carousel-control-next-icon"></span></button></div></div>
</div></section>

<section class="medicine-section section-pad"><div class="container narrow text-center"><p class="eyebrow">A WHOLE-PERSON APPROACH</p><h2>What is Naturopathic Medicine?</h2><p>Naturopathic medicine is a distinctive healthcare profession that combines natural and holistic treatments with modern scientific research. Naturopathic medicine supports the body by using natural therapies to promote healing and assist in disease treatment. Naturopathic doctors focus on treating the body as a whole and getting to the root cause of symptoms.</p><p class="small-note">In Ontario, naturopathic doctors are regulated healthcare professionals. For individual medical advice, consult an appropriately qualified healthcare provider.</p></div></section>

<section class="section-pad soft-bg" id="conditions"><div class="container"><div class="section-heading text-center"><p class="eyebrow">ROOT-CAUSE CARE</p><h2>Some of the Conditions Treated</h2></div>
<div class="condition-tabs" role="tablist" aria-label="Conditions treated"><?php foreach ($conditions as $i=>$condition): ?><button class="condition-tab <?= $i===0?'active':'' ?>" type="button" role="tab" aria-selected="<?= $i===0?'true':'false' ?>" data-condition="<?= $i ?>"><?= htmlspecialchars($condition['title']) ?></button><?php endforeach; ?></div>
<div class="condition-panel"><div class="condition-icon"><i class="fa-solid fa-leaf"></i></div><div><?php $first=$conditions[0]; ?><h3 id="conditionTitle"><?= htmlspecialchars($first['title']) ?></h3><p id="conditionDescription"><?= htmlspecialchars($first['description']) ?></p></div></div>
<script type="application/json" id="conditionData"><?= json_encode($conditions, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?></script>
</div></section>

<section class="section-pad" id="faqs"><div class="container narrow"><div class="section-heading text-center"><p class="eyebrow">GOOD TO KNOW</p><h2>Frequently Asked Questions</h2></div><div class="accordion" id="faqAccordion">
<?php $faqIndex=0; while ($faqIndex < count($faqs)): $faq=$faqs[$faqIndex]; ?>
<div class="accordion-item"><h3 class="accordion-header" id="faqHeading<?= $faqIndex ?>"><button class="accordion-button <?= $faqIndex===0?'':'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $faqIndex ?>" aria-expanded="<?= $faqIndex===0?'true':'false' ?>" aria-controls="faq<?= $faqIndex ?>"><?= htmlspecialchars($faq['question']) ?></button></h3><div id="faq<?= $faqIndex ?>" class="accordion-collapse collapse <?= $faqIndex===0?'show':'' ?>" data-bs-parent="#faqAccordion"><div class="accordion-body"><?= htmlspecialchars($faq['answer']) ?></div></div></div>
<?php $faqIndex++; endwhile; ?>
</div><div class="text-center mt-4"><a class="text-link" href="https://www.drsophiachachula.com/faqs/">View More FAQ’s <i class="fa-solid fa-arrow-right"></i></a></div></div></section>

<section class="section-pad soft-bg" id="blog"><div class="container"><div class="section-heading d-flex justify-content-between align-items-end flex-wrap"><div><p class="eyebrow">THE LATEST</p><h2>Recent Blog</h2></div><a class="text-link" href="https://www.drsophiachachula.com/blog/">See All Blogs <i class="fa-solid fa-arrow-right"></i></a></div><div class="row g-4">
<?php foreach ($blogs as $blog): ?><div class="col-md-4"><article class="blog-card"><img src="<?= htmlspecialchars($blog['image']) ?>" alt="" onerror="this.src='assets/images/placeholder.svg'"><div class="blog-body"><small><?= htmlspecialchars($blog['date']) ?></small><h3><?= htmlspecialchars($blog['title']) ?></h3><a class="text-link" href="https://www.drsophiachachula.com/blog/">Read More <i class="fa-solid fa-arrow-right"></i></a></div></article></div><?php endforeach; ?>
</div></div></section>

<section class="instagram-section section-pad" id="instagram"><div class="container text-center"><p class="eyebrow">FOLLOW ALONG</p><h2>Follow Me On Instagram</h2><a class="instagram-handle" href="#contact">@drsophiachachula <i class="fa-brands fa-instagram"></i></a><div class="instagram-grid"><div></div><div></div><div></div></div></div></section>
</main>
<?php require_once __DIR__ . '/footer.php'; ?>
