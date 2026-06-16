<?php
$page_title = 'Huduma Zetu';
$page_desc  = 'Gundua huduma za teknolojia za NPTC CAMPAN LTD: maendeleo ya programu, AI, wingu, usalama wa mtandao, UX/UI na uchambuzi wa data.';
require_once 'includes/header.php';
?>

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="container">
    <span class="badge">🛠️ Huduma Zetu</span>
    <h1 style="margin-top:14px;">Ufumbuzi wa Kila<br><span class="text-gradient">Mahitaji ya Kidijitali</span></h1>
    <p>Tunatoa huduma kamili za teknolojia — kutoka kwa wazo hadi uzinduzi na zaidi ya hapo.</p>
  </div>
</section>

<!-- ===== MAIN SERVICES ===== -->
<?php
$main_services = [
  [
    'id'    => 'software',
    'icon'  => '💻',
    'title' => 'Maendeleo ya Programu',
    'badge' => 'Software Development',
    'desc'  => 'Tunajenga programu za biashara zinazokuwa nguzo kuu ya mafanikio yako ya kidijitali. Timu yetu ya wasanifu wa programu wenye uzoefu wa miaka mingi wanaandika msimbo wa ubora wa hali ya juu unaofaa, unaoweza kuendelea kukua, na rahisi kuhifadhi.',
    'items' => ['Programu za Wavuti (Web Apps)', 'Programu za Simu (iOS & Android)', 'Mifumo ya Biashara (ERP, CRM)', 'APIs na Mikubwa ya Huduma (Microservices)', 'Mifumo ya Malipo ya Kidijitali', 'Programu za Serikali na Taasisi'],
    'tech'  => ['React', 'Next.js', 'Laravel', 'PHP', 'Node.js', 'Flutter'],
    'color' => 'var(--accent)',
  ],
  [
    'id'    => 'ai',
    'icon'  => '🤖',
    'title' => 'Akili Bandia & Kujifunza kwa Mashine',
    'badge' => 'AI & Machine Learning',
    'desc'  => 'Tunaingiza nguvu ya akili bandia katika biashara yako. Kutoka kwa chatbots zinazozungumza kwa lugha za Afrika hadi mifumo ya utabiri inayoweza kusaidia maamuzi ya biashara, tunabadilisha data kuwa nguvu ya ushindani.',
    'items' => ['Chatbots na Wasaidizi wa AI', 'Uchambuzi wa Lugha Asilia (NLP)', 'Utambuzi wa Picha na Sauti', 'Mifumo ya Utabiri na Mapendekezo', 'Otomatiki ya Mchakato (RPA)', 'Uchambuzi wa Hisia za Wateja'],
    'tech'  => ['Python', 'TensorFlow', 'OpenAI API', 'PyTorch', 'Scikit-learn', 'LangChain'],
    'color' => 'var(--accent2)',
  ],
  [
    'id'    => 'cloud',
    'icon'  => '☁️',
    'title' => 'Huduma za Wingu (Cloud Computing)',
    'badge' => 'Cloud Services',
    'desc'  => 'Tunahamasisha biashara yako kwenda winguni — mahali ambapo unaweza kukua bila mipaka ya kiufundi. Tunahifadhi data yako, kudhibiti miundombinu, na kuhakikisha mifumo yako inafanya kazi masaa 24, siku 7.',
    'items' => ['Uhamiaji wa Wingu (Cloud Migration)', 'Usimamizi wa AWS / Google Cloud / Azure', 'Miundombinu ya Kipimo (Scalable Architecture)', 'Hifadhi na Uhifadhi wa Data', 'Uendeshaji wa DevOps na CI/CD', 'Mifumo ya Kujirekebisha (Auto-scaling)'],
    'tech'  => ['AWS', 'Google Cloud', 'Azure', 'Docker', 'Kubernetes', 'Terraform'],
    'color' => 'var(--accent3)',
  ],
  [
    'id'    => 'cybersecurity',
    'icon'  => '🔒',
    'title' => 'Usalama wa Mtandao',
    'badge' => 'Cybersecurity',
    'desc'  => 'Katika ulimwengu wa kidijitali, usalama si chaguo — ni hitaji. Tunalinda biashara yako kutoka kwa vitisho vya kisasa vya mtandao, tukihakikisha data ya wateja wako na taarifa za siri zinabaki salama kila wakati.',
    'items' => ['Ukaguzi wa Usalama (Security Audits)', 'Upimaji wa Uingiliaji (Penetration Testing)', 'Ufuatiliaji wa Vitisho (24/7 Monitoring)', 'Mafunzo ya Usalama kwa Timu', 'Usimamizi wa Utambulisho na Ufikiaji', 'Ukaguzi wa Utiifu wa Kanuni (Compliance)'],
    'tech'  => ['OWASP', 'Nessus', 'Wireshark', 'Metasploit', 'Splunk', 'HashiCorp Vault'],
    'color' => '#f59e0b',
  ],
  [
    'id'    => 'design',
    'icon'  => '🎨',
    'title' => 'Muundo wa UX/UI & Utambulisho',
    'badge' => 'Design & Branding',
    'desc'  => 'Muundo mzuri ni zaidi ya kupendeza kwa macho — ni uzoefu unaobadilisha mgeni kuwa mteja wa kudumu. Tunaunda miingiliano inayofaa watumiaji wa Afrika huku ikiwa ya kiwango cha kimataifa.',
    'items' => ['Utafiti wa Mtumiaji (UX Research)', 'Kielelezo na Mfano wa Haraka (Prototyping)', 'Muundo wa Miingiliano (UI Design)', 'Mfumo wa Muundo (Design System)', 'Utambulisho wa Chapa (Brand Identity)', 'Majaribio ya Mtumiaji (Usability Testing)'],
    'tech'  => ['Figma', 'Adobe XD', 'Framer', 'Illustrator', 'Photoshop', 'After Effects'],
    'color' => '#ec4899',
  ],
  [
    'id'    => 'data',
    'icon'  => '📊',
    'title' => 'Uchambuzi wa Data & Akili ya Biashara',
    'badge' => 'Data Analytics & BI',
    'desc'  => 'Data yako ina hadithi — tunaikusaidia kusimuliwa. Tunaunda mifumo ya uchambuzi wa data inayokupa maarifa ya wakati halisi, inayokusaidia kufanya maamuzi sahihi kwa wakati sahihi.',
    'items' => ['Hifadhidata za Data (Data Warehousing)', 'Dashibodi za Wakati Halisi', 'Ripoti za Kina na Maarifa', 'Uchambuzi wa Utabiri (Predictive Analytics)', 'Mkusanyiko wa Data (ETL Pipelines)', 'Visualizations za Kuvutia'],
    'tech'  => ['Python', 'Power BI', 'Tableau', 'Apache Spark', 'PostgreSQL', 'MongoDB'],
    'color' => '#10b981',
  ],
];

foreach ($main_services as $i => $service):
  $reverse = $i % 2 !== 0;
?>
<section class="section-padding" id="<?php echo $service['id']; ?>" style="<?php echo $i % 2 !== 0 ? 'background: linear-gradient(180deg, transparent, rgba(255,255,255,0.02), transparent);' : ''; ?>">
  <div class="container">
    <div class="about-grid" style="<?php echo $reverse ? 'direction: rtl;' : ''; ?>">
      <div style="<?php echo $reverse ? 'direction: ltr;' : ''; ?>">
        <span class="badge" style="--accent:<?php echo $service['color']; ?>;background:rgba(0,0,0,0.2);border-color:<?php echo $service['color']; ?>30;color:<?php echo $service['color']; ?>;"><?php echo $service['icon']; ?> <?php echo $service['badge']; ?></span>
        <h2 class="section-title" style="margin-top:14px;"><?php echo htmlspecialchars($service['title']); ?></h2>
        <p style="color:var(--text-muted);font-size:16px;line-height:1.8;margin-bottom:24px;"><?php echo htmlspecialchars($service['desc']); ?></p>

        <ul style="list-style:none;display:flex;flex-direction:column;gap:10px;margin-bottom:32px;">
          <?php foreach ($service['items'] as $item): ?>
          <li style="display:flex;align-items:center;gap:12px;font-size:15px;color:var(--text-light);">
            <span style="width:20px;height:20px;border-radius:50%;background:<?php echo $service['color']; ?>20;border:1px solid <?php echo $service['color']; ?>50;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;color:<?php echo $service['color']; ?>;">✓</span>
            <?php echo htmlspecialchars($item); ?>
          </li>
          <?php endforeach; ?>
        </ul>

        <a href="contact.php" class="btn-primary" style="background:linear-gradient(135deg, <?php echo $service['color']; ?>, <?php echo $service['color']; ?>aa);">Omba Huduma Hii →</a>
      </div>

      <div style="<?php echo $reverse ? 'direction: ltr;' : ''; ?>">
        <div class="card" style="border-color:<?php echo $service['color']; ?>30;">
          <h4 style="font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);margin-bottom:20px;">Teknolojia Tunazotumia</h4>
          <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <?php foreach ($service['tech'] as $t): ?>
            <span style="background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:8px;padding:8px 16px;font-size:14px;font-weight:600;color:var(--text-light);"><?php echo htmlspecialchars($t); ?></span>
            <?php endforeach; ?>
          </div>

          <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--border);">
            <div style="display:flex;gap:32px;">
              <div>
                <div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:800;color:<?php echo $service['color']; ?>;">100%</div>
                <div style="font-size:13px;color:var(--text-muted);">Kuridhika kwa Wateja</div>
              </div>
              <div>
                <div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:800;color:<?php echo $service['color']; ?>;">24/7</div>
                <div style="font-size:13px;color:var(--text-muted);">Msaada wa Kiufundi</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<!-- ===== WHY CHOOSE US ===== -->
<section class="section-padding" style="background: linear-gradient(180deg, transparent, rgba(124,58,237,0.05), transparent);">
  <div class="container">
    <div class="section-header centered">
      <span class="badge">🌟 Kwa Nini NPTC CAMPAN?</span>
      <h2 class="section-title" style="margin-top:14px;">Tofauti Yetu ni <span class="text-gradient">Athari Yetu</span></h2>
      <p class="section-subtitle">Makampuni mengi yanaweza kuandika msimbo. Sisi tunaandika siku zijazo.</p>
    </div>
    <div class="values-grid">
      <?php
      $reasons = [
        ['icon' => '🏃', 'title' => 'Haraka ya Utekelezaji', 'desc' => 'Tunatoa suluhisho kwa wakati uliopangwa au mapema zaidi. Hatuchelewesha bila sababu nzuri.'],
        ['icon' => '💰', 'title' => 'Bei za Busara', 'desc' => 'Tunaorodhesha bei za wazi na za haki. Hakuna gharama zilizofichwa au mshangao wa bajeti.'],
        ['icon' => '🔧', 'title' => 'Msaada Baada ya Kutoa', 'desc' => 'Uhusiano wetu hauishii baada ya kufungua mradi. Tunabaki nawe kwa muda wote unaohitajika.'],
        ['icon' => '📈', 'title' => 'Mifumo Inayokua', 'desc' => 'Tunajenga kwa kuzingatia ukuaji wa baadaye. Mifumo yetu inaweza kukua pamoja na biashara yako.'],
      ];
      foreach ($reasons as $r): ?>
      <div class="value-card">
        <div class="icon"><?php echo $r['icon']; ?></div>
        <h3><?php echo htmlspecialchars($r['title']); ?></h3>
        <p><?php echo htmlspecialchars($r['desc']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section class="section-padding">
  <div class="cta-section">
    <h2>Tayari Kuanza <span class="text-gradient">Mradi Wako?</span></h2>
    <p>Zungumza na timu yetu leo. Tunakupa ushauri wa bure na tathmini ya mahitaji yako.</p>
    <div class="cta-btns">
      <a href="contact.php" class="btn-primary">Pata Ushauri wa Bure →</a>
      <a href="about.php" class="btn-outline">Jua Zaidi Kuhusu Sisi</a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
