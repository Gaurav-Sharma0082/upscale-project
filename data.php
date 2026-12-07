<?php
// Shared clinic content and reusable data for the homepage.
$clinic = [
  'name' => 'Dr. Sophia Chachula, ND',
  'email' => 'info@drsophiachachula.com',
  'phone' => '(905) 555-0180',
  'address' => 'Mississauga, Ontario, Canada',
  'booking_url' => 'https://www.drsophiachachula.com/',
  'website' => 'https://www.drsophiachachula.com/'
];

$navigation = [
  ['label' => 'Home', 'url' => '#home'],
  ['label' => 'Meet Dr. Sophia', 'url' => '#meet'],
  ['label' => 'Clinical Focus', 'url' => '#clinical-focus', 'children' => [
    ['label' => 'Hormones & Fertility', 'url' => '#hormones'],
    ['label' => 'Pregnancy & Newborn', 'url' => '#pregnancy'],
    ['label' => 'Skin', 'url' => '#skin'],
    ['label' => 'Digestion', 'url' => '#digestion']
  ]],
  ['label' => 'Services', 'url' => '#services', 'children' => [
    ['label' => 'Botanical Medicine', 'url' => '#services'],
    ['label' => 'Lifestyle Counselling', 'url' => '#services'],
    ['label' => 'Clinical Testing', 'url' => '#services']
  ]],
  ['label' => 'FAQs', 'url' => '#faqs'],
  ['label' => 'Blog', 'url' => '#blog']
];

$clinicalFocus = [
 ['title'=>'Hormones & Fertility','description'=>"Balancing hormones and optimizing women’s and men’s health for fertility.",'image'=>'assets/images/hormones.jpg','id'=>'hormones'],
 ['title'=>'Pregnancy & New Born','description'=>'Supporting your pregnancy journey from prenatal to postpartum & newborn care.','image'=>'assets/images/pregnancy.jpg','id'=>'pregnancy'],
 ['title'=>'Skin','description'=>'Healing your skin from within. Discovering the root cause of skin conditions.','image'=>'assets/images/skin.jpg','id'=>'skin'],
 ['title'=>'Digestion','description'=>'Focusing on finding the root cause and healing digestive concerns.','image'=>'assets/images/digestion.jpg','id'=>'digestion']
];

$services = [
 ['title'=>'Botanical Medicine','description'=>'Botanical, or herbal, medicine uses plants and botanical extracts therapeutically to support overall wellbeing and assist in treating acute and chronic diseases. By combining evidence-based research with traditional knowledge, botanical medicine assists in the body’s natural healing process.','image'=>'assets/images/botanical.jpg'],
 ['title'=>'Lifestyle Counselling','description'=>'To optimize your health and wellness, lifestyle counselling focuses on techniques for mindfulness and stress management, improving activity levels and movement, and reducing the effects of environmental health risks.','image'=>'assets/images/lifestyle.jpg'],
 ['title'=>'Laboratory & Clinical Testing','description'=>'Test, don’t guess! Laboratory and clinical testing can help identify hormonal imbalances, SIBO, gut microbiome dysfunctions, and more.','image'=>'assets/images/testing.jpg'],
 ['title'=>'Nutritional Counselling','description'=>'Individualized nutritional therapies tailored to your personal needs, aiming to optimize nutritional status and reduce foods that may aggravate conditions.','image'=>'assets/images/nutrition.jpg'],
 ['title'=>'Acupuncture & Traditional Chinese Medicine','description'=>'Acupuncture involves stimulating strategic points of the body and may be used to alleviate pain or support the treatment of certain conditions.','image'=>'assets/images/acupuncture.jpg']
];

$conditions = [
 ['title'=>'PCOS Treatment','description'=>'PCOS is a hormonal disorder that can involve irregular menstruation, excess androgen levels, acne, weight changes and fertility challenges. A naturopathic approach may include individualized dietary and lifestyle support.'],
 ['title'=>'Infertility Treatments','description'=>'Fertility care considers underlying factors that may affect conception, including hormonal and reproductive health.'],
 ['title'=>'IVF Treatment','description'=>'Support alongside IVF may include nutrition, lifestyle counselling, acupuncture and selected supplemental therapies.'],
 ['title'=>'Hormones Imbalance','description'=>'Hormonal changes can be associated with thyroid conditions, PCOS, fibroids, endometriosis and other factors. Assessment helps guide next steps.'],
 ['title'=>'Menopause Treatment','description'=>'Perimenopause and menopause can bring changes such as hot flashes, sleep disruption and mood changes. Individualized care can help support wellbeing.'],
 ['title'=>'Gut Disorders','description'=>'Digestive concerns may include bloating, IBS, IBD and constipation. Care focuses on understanding symptoms and supporting digestive health.'],
 ['title'=>'Post Birth Control Syndrome','description'=>'After stopping hormonal birth control, some people notice changes in cycles, skin, mood or hair. Support can focus on individual symptoms and health history.'],
 ['title'=>'Postpartum Treatment','description'=>'The postpartum period can involve physical recovery, hormonal changes, mood concerns and nutritional needs. Support is tailored to each person.'],
 ['title'=>'Skin Care and Treatment','description'=>'Acne, rosacea, eczema and other skin concerns can be connected with broader health factors. Care may consider nutrition, lifestyle and underlying conditions.']
];

$faqs = [
 ['question'=>'What is Naturopathic Medicine?','answer'=>'Naturopathic medicine combines traditional medicines with evidence-based science to create natural and holistic approaches to health. It focuses on prevention and understanding the root causes of symptoms.'],
 ['question'=>'What are the signs and symptoms of infertility?','answer'=>'Possible signs of an underlying issue include irregular or painful periods, absent periods, skin changes, changes in sex drive, unexplained weight changes and other changes. Speak with a qualified healthcare professional for an assessment.'],
 ['question'=>'Does age impact a woman’s fertility?','answer'=>'Yes. Age can be one factor in fertility, but it is not the only factor. Individual circumstances and health history also matter.'],
 ['question'=>'What are the symptoms of postpartum depression?','answer'=>'Symptoms can include persistent sadness, loss of interest, irritability, sleep or appetite changes, anxiety and difficulty concentrating. Seek prompt professional support if you are concerned.'],
 ['question'=>'What causes Polycystic Ovarian Syndrome (PCOS)?','answer'=>'The exact cause of PCOS is not fully understood. Genetics and insulin-related factors may play a role. A healthcare professional can assess symptoms and discuss care.'],
 ['question'=>'Are Acne and Rosacea the Same Thing?','answer'=>'No. Acne and rosacea are different skin conditions, although some of their visible features can look similar.']
];

$blogs = [
 ['title'=>'Can a Plant-Based Diet Be the Secret to Clear Skin?','date'=>'June 4, 2021','image'=>'assets/images/blog-plant-based.jpg'],
 ['title'=>'The Sugar-Skin Connection','date'=>'May 21, 2021','image'=>'assets/images/blog-sugar.jpg'],
 ['title'=>'What to Look for in a Prenatal Vitamin','date'=>'May 7, 2021','image'=>'assets/images/blog-prenatal.jpg']
];
