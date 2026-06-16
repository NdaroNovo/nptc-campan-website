<?php
$page_title = 'Kuhusu Sisi';
$page_desc  = 'Jua zaidi kuhusu NPTC CAMPAN LTD — historia yetu, dhamira, maono, maadili na timu ya wataalamu wanaobadilisha Afrika kwa teknolojia.';
require_once 'includes/header.php';
?>

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="container">
    <span class="badge">🏢 Kuhusu Sisi</span>
    <h1 style="margin-top:14px;">Tunajulikana kwa<br><span class="text-gradient">Ubunifu wa Kweli</span></h1>
    <p>Sio kampuni tu — ni harakati ya kubadilisha Afrika kwa nguvu ya teknolojia.</p>
  </div>
</section>

<!-- ===== STORY ===== -->
<section class="section-padding">
  <div class="container">
    <div class="about-grid">
      <div class="about-text">
        <span class="badge">📖 Hadithi Yetu</span>
        <h2 class="section-title" style="margin-top:14px;">
          Ilianza na <span class="text-gradient">Ndoto Moja</span>
        </h2>
        <p>NPTC CAMPAN LTD ilianzishwa na wataalamu wa teknolojia waliokuwa na imani moja: teknolojia bora inaweza kubadilisha maisha ya watu wa Afrika. Tulianza katika chumba kidogo chenye kompyuta chache na ndoto kubwa. Leo, tumekua na kuwa moja ya kampuni zinazoongoza katika ufumbuzi wa kidijitali Tanzania.</p>
        <p>Jina "NPTC CAMPAN" linawakilisha nguvu, uthabiti, na mabadiliko ya kiteknolojia. Kila barua katika jina letu ina maana — New Possibilities Through Code, Creating Africa's Modern Progress And Networks.</p>
        <p>Tunafanya kazi na biashara za kila ukubwa, kuanzia makampuni madogo ya vijana hadi mashirika makubwa ya serikali, tukitoa suluhisho za kidijitali zinazofaa mahitaji halisi.</p>
      </div>

      <div>
        <div class="card" style="margin-bottom:20px;">
          <div style="display:flex;gap:24px;align-items:center;">
            <span style="font-size:48px;">🎯</span>
            <div>
              <h3 style="margin-bottom:8px;">Dhamira Yetu</h3>
              <p>Kutoa ufumbuzi wa teknolojia wa hali ya juu unaowezesha biashara, taasisi na watu binafsi kufikia uwezekano wao kamili katika ulimwengu wa kidijitali.</p>
            </div>
          </div>
        </div>
        <div class="card" style="margin-bottom:20px;">
          <div style="display:flex;gap:24px;align-items:center;">
            <span style="font-size:48px;">🔭</span>
            <div>
              <h3 style="margin-bottom:8px;">Maono Yetu</h3>
              <p>Kuwa kampuni ya teknolojia ya kwanza ya Afrika inayotambuliwa kimataifa kwa uvumbuzi wa mara kwa mara na athari chanya katika jamii.</p>
            </div>
          </div>
        </div>
        <div class="card">
          <div style="display:flex;gap:24px;align-items:center;">
            <span style="font-size:48px;">⭐</span>
            <div>
              <h3 style="margin-bottom:8px;">Ahadi Yetu</h3>
              <p>Kila mradi tunaowasilisha unaakisi ubora wa hali ya juu, uwazi kamili, na kujitolea kwa mafanikio ya mteja wetu.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== VALUES ===== -->
<section class="section-padding" id="values" style="background: linear-gradient(180deg, transparent, rgba(124,58,237,0.05), transparent);">
  <div class="container">
    <div class="section-header centered">
      <span class="badge">💎 Maadili Yetu</span>
      <h2 class="section-title" style="margin-top:14px;">
        Tunayoamini <span class="text-gradient">Kweli Kweli</span>
      </h2>
      <p class="section-subtitle">Maadili yetu si maneno ya ukutani — yanaongoza kila uamuzi tunaoufanya.</p>
    </div>
    <div class="values-grid">
      <?php
      $values = [
        ['icon' => '💡', 'title' => 'Uvumbuzi', 'desc' => 'Tunakataa hali ya kawaida. Siku zote tunauliza "tunaweza kufanya hili kwa njia bora zaidi?"'],
        ['icon' => '🎯', 'title' => 'Ubora', 'desc' => 'Hatutolea kitu chochote ambacho hatukiridhika nacho wenyewe. Viwango vyetu ni vya juu.'],
        ['icon' => '🤝', 'title' => 'Uaminifu', 'desc' => 'Tunazungumza ukweli hata pale ambapo ni mgumu kusikia. Uaminifu ni msingi wa imani.'],
        ['icon' => '🌱', 'title' => 'Ukuaji', 'desc' => 'Tunajifunza kila siku. Teknolojia inabadilika na sisi tunabadilika pamoja nayo.'],
        ['icon' => '🌍', 'title' => 'Athari ya Jamii', 'desc' => 'Kila kitu tunachofanya kinapaswa kuwa na athari chanya kwa jamii inayotuzunguka.'],
        ['icon' => '⚡', 'title' => 'Kasi na Ufanisi', 'desc' => 'Tunatoa kwa wakati bila kushuka kwa ubora. Tunaelewa kwamba wakati ni fedha.'],
        ['icon' => '🔬', 'title' => 'Utafiti wa Kina', 'desc' => 'Hatufanyi kazi kwa nadharia tu — tunathibitisha kila suluhisho kwa data na uthibitisho.'],
        ['icon' => '♻️', 'title' => 'Uendelevu', 'desc' => 'Tunajenga teknolojia zinazodumu — zinazoendelea kufanya kazi vizuri baada ya miaka mingi.'],
      ];
      foreach ($values as $v): ?>
      <div class="value-card">
        <div class="icon"><?php echo $v['icon']; ?></div>
        <h3><?php echo htmlspecialchars($v['title']); ?></h3>
        <p><?php echo htmlspecialchars($v['desc']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== TEAM ===== -->
<section class="section-padding" id="team">
  <div class="container">
    <div class="section-header centered">
      <span class="badge">👥 Timu Yetu</span>
      <h2 class="section-title" style="margin-top:14px;">
        Akili Zinazoendesha <span class="text-gradient">Uvumbuzi</span>
      </h2>
      <p class="section-subtitle">Timu yetu ni mseto wa wataalamu kutoka nyanja mbalimbali wenye shauku moja — teknolojia inayobadilisha maisha.</p>
    </div>

    <div class="services-grid">
      <?php
      $team = [
        ['icon' => '👨‍💼', 'name' => 'Mkurugenzi Mkuu (CEO)', 'role' => 'Uongozi wa Kimkakati & Maono', 'desc' => 'Kiongozi mwenye uzoefu wa miaka 12+ katika teknolojia na biashara. Anaongoza mkakati wa ukuaji wa kampuni na ujenzi wa ushirikiano wa kimataifa.'],
        ['icon' => '👩‍💻', 'name' => 'Mkuu wa Teknolojia (CTO)', 'role' => 'Usanifu wa Mifumo & Uongozi wa Kiufundi', 'desc' => 'Mtaalamu wa usanifu wa mifumo changamano. Ana shahada ya uzamili katika Computer Science na amefanya kazi na makampuni ya Fortune 500.'],
        ['icon' => '👨‍🎨', 'name' => 'Mkuu wa Ubunifu (CDO)', 'role' => 'Muundo wa Uzoefu & Utambulisho wa Bidhaa', 'desc' => 'Mtaalamu wa UX/UI mwenye tuzo kadhaa za kimataifa. Anaamini kwamba muundo mzuri ni ule ambao mtumiaji hauhisi kabisa.'],
        ['icon' => '👩‍🔬', 'name' => 'Mkuu wa AI/Data', 'role' => 'Akili Bandia & Sayansi ya Data', 'desc' => 'Mtafiti na mhandisi wa AI mwenye uzoefu katika machine learning, NLP, na mifumo ya utabiri. Anaongoza timu ya data scientists.'],
        ['icon' => '👨‍🔒', 'name' => 'Mkuu wa Usalama', 'role' => 'Usalama wa Mtandao & Miundombinu', 'desc' => 'Mtaalamu wa usalama wa kidijitali mwenye vyeti vya kimataifa. Analinda mifumo ya wateja wetu dhidi ya vitisho vya kisasa.'],
        ['icon' => '👩‍📊', 'name' => 'Mkuu wa Biashara (COO)', 'role' => 'Uendeshaji & Uzoefu wa Mteja', 'desc' => 'Anafanya kazi zote zifanye kazi vizuri ndani ya kampuni. Anahakikisha kila mteja anapata huduma bora zaidi kwa wakati wote.'],
      ];
      foreach ($team as $t): ?>
      <div class="card" style="text-align:center;">
        <div style="font-size:64px;margin-bottom:16px;"><?php echo $t['icon']; ?></div>
        <h3 style="font-size:18px;margin-bottom:4px;"><?php echo htmlspecialchars($t['name']); ?></h3>
        <p style="color:var(--accent);font-size:13px;font-weight:600;margin-bottom:12px;"><?php echo htmlspecialchars($t['role']); ?></p>
        <p style="font-size:14px;"><?php echo htmlspecialchars($t['desc']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== ACHIEVEMENTS ===== -->
<section class="section-padding" style="background: linear-gradient(180deg, transparent, rgba(0,212,255,0.03), transparent);">
  <div class="container">
    <div class="section-header centered">
      <span class="badge">🏆 Mafanikio Yetu</span>
      <h2 class="section-title" style="margin-top:14px;">Tunaposimama <span class="text-gradient">Kwa Nambari</span></h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:24px;">
      <?php
      $achievements = [
        ['num' => '150+', 'label' => 'Miradi Iliyokamilika', 'icon' => '📦'],
        ['num' => '80+', 'label' => 'Wateja Wanaoridhika', 'icon' => '😊'],
        ['num' => '7+', 'label' => 'Miaka ya Uzoefu', 'icon' => '📅'],
        ['num' => '15+', 'label' => 'Wataalamu Waliobobea', 'icon' => '👩‍💻'],
        ['num' => '5', 'label' => 'Nchi za Afrika', 'icon' => '🌍'],
        ['num' => '12', 'label' => 'Tuzo za Kimataifa', 'icon' => '🥇'],
      ];
      foreach ($achievements as $a): ?>
      <div class="value-card">
        <div class="icon"><?php echo $a['icon']; ?></div>
        <h3 class="text-gradient" style="font-size:36px;font-weight:800;"><?php echo $a['num']; ?></h3>
        <p><?php echo htmlspecialchars($a['label']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section class="section-padding">
  <div class="cta-section">
    <h2>Una Mradi Moyoni Mwako?<br><span class="text-gradient">Tuzungumze!</span></h2>
    <p>Hatua moja tu inayokuseparesha na teknolojia inayobadilisha biashara yako.</p>
    <div class="cta-btns">
      <a href="contact.php" class="btn-primary">Wasiliana Nasi →</a>
      <a href="services.php" class="btn-outline">Angalia Huduma</a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
