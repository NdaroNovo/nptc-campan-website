<?php
$page_title = 'Teknolojia ya Kesho, Leo';
$page_desc  = 'NPTC CAMPAN LTD ni kampuni ya teknolojia inayoongoza katika uvumbuzi, ubunifu na ufumbuzi wa kidijitali Africa Mashariki. Tunabadilisha biashara kupitia AI, programu za kisasa na mikakati ya kidijitali.';
require_once 'includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="grid-lines"></div>
  <div class="container">
    <div class="hero-content">
      <div class="hero-badge animate-fadeup">
        <span class="badge">⚡ Uvumbuzi &amp; Ubunifu</span>
      </div>
      <h1 class="animate-fadeup delay-1">
        Teknolojia<br>
        Inayobadilisha<br>
        <span class="text-gradient">Mustakabali</span>
      </h1>
      <p class="animate-fadeup delay-2">
        NPTC CAMPAN LTD ni gari lako la kidijitali. Tunajenga programu za kisasa, 
        suluhisho za akili bandia na mifumo ya kidijitali inayosaidia biashara yako 
        kukua kwa kasi katika ulimwengu wa teknolojia.
      </p>
      <div class="hero-btns animate-fadeup delay-3">
        <a href="services.php" class="btn-primary">Gundua Huduma Zetu →</a>
        <a href="about.php" class="btn-outline">Jua Zaidi Kuhusu Sisi</a>
      </div>
      <div class="hero-stats animate-fadeup delay-4">
        <div class="stat-item">
          <h3 class="text-gradient"><span class="counter" data-target="150" data-suffix="+">0+</span></h3>
          <p>Miradi Iliyokamilika</p>
        </div>
        <div class="stat-item">
          <h3 class="text-gradient2"><span class="counter" data-target="80" data-suffix="+">0+</span></h3>
          <p>Wateja Wanaoridhika</p>
        </div>
        <div class="stat-item">
          <h3 class="text-gradient"><span class="counter" data-target="7" data-suffix="">0</span></h3>
          <p>Miaka ya Uzoefu</p>
        </div>
        <div class="stat-item">
          <h3 class="text-gradient2"><span class="counter" data-target="24" data-suffix="/7">0/7</span></h3>
          <p>Msaada wa Kiufundi</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== SERVICES OVERVIEW ===== -->
<section class="section-padding" id="services">
  <div class="container">
    <div class="section-header centered">
      <span class="badge">🛠️ Huduma Zetu</span>
      <h2 class="section-title" style="margin-top:14px;">
        Ufumbuzi wa Teknolojia<br>
        <span class="text-gradient">Kwa Kila Mahitaji</span>
      </h2>
      <p class="section-subtitle">
        Kutoka kwa programu za simu hadi mifumo ya akili bandia — tunakupa teknolojia 
        inayofanya biashara yako iwe mbele ya wengine.
      </p>
    </div>

    <div class="services-grid">
      <?php
      $services = [
        ['icon' => '💻', 'title' => 'Maendeleo ya Programu', 'desc' => 'Tunajenga programu za wavuti na simu zinazokuwa sehemu ya msingi wa biashara yako. Kwa kutumia mfumo wa kisasa kama React, Laravel, na Node.js, tunahakikisha ubora wa hali ya juu.'],
        ['icon' => '🤖', 'title' => 'Akili Bandia (AI & ML)', 'desc' => 'Tunajumuisha nguvu ya akili bandia katika biashara yako — chatbots, uchambuzi wa data, utabiri wa tabia za wateja, na otomatiki ya mchakato.'],
        ['icon' => '☁️', 'title' => 'Huduma za Wingu (Cloud)', 'desc' => 'Tunahamisha na kudhibiti mifumo ya biashara kwenye wingu kwa usalama na ufanisi. AWS, Google Cloud, na Azure ni nyumba zetu za kidijitali.'],
        ['icon' => '🔒', 'title' => 'Usalama wa Mtandao', 'desc' => 'Tunalinda data na mifumo ya biashara yako dhidi ya vitisho vya kisasa vya mtandao. Ukaguzi, ufuatiliaji, na majibu ya dharura.'],
        ['icon' => '🎨', 'title' => 'Muundo wa UX/UI', 'desc' => 'Tunaunda miingiliano ya watumiaji inayovutia na rahisi kutumia. Uzoefu bora wa mtumiaji unasababisha ukuaji wa biashara.'],
        ['icon' => '📊', 'title' => 'Uchambuzi wa Data', 'desc' => 'Tunageuza data ghafi kuwa maarifa ya biashara yenye thamani. Dashibodi za wakati halisi, ripoti za kina, na maamuzi yanayoongozwa na data.'],
      ];
      foreach ($services as $s): ?>
      <div class="card">
        <div class="card-icon"><?php echo $s['icon']; ?></div>
        <h3><?php echo htmlspecialchars($s['title']); ?></h3>
        <p><?php echo htmlspecialchars($s['desc']); ?></p>
        <a href="services.php" style="display:inline-block;margin-top:20px;color:var(--accent);text-decoration:none;font-weight:600;font-size:14px;">Soma Zaidi →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== ABOUT SNIPPET ===== -->
<section class="section-padding" style="background: linear-gradient(180deg, transparent, rgba(124,58,237,0.05), transparent);">
  <div class="container">
    <div class="about-grid">
      <div class="about-text">
        <span class="badge">🏢 Kuhusu NPTC CAMPAN</span>
        <h2 class="section-title" style="margin-top:14px;">
          Tunachanganya<br>
          <span class="text-gradient">Teknolojia na Ubunifu</span>
        </h2>
        <p>NPTC CAMPAN LTD ilianzishwa na ndoto moja: kutengeneza teknolojia inayofanya kazi kwa watu wa Afrika. Hatujali tu nambari na msimbo — tunajali athari halisi maishani.</p>
        <p>Timu yetu ya wataalamu walioidadi ina uzoefu wa miaka mingi katika tasnia mbalimbali, kutoka afya, elimu, biashara hadi serikali. Tunajua jinsi ya kubadilisha changamoto za Afrika kuwa fursa za kidijitali.</p>

        <div class="about-features">
          <div class="feature-item">
            <div class="feature-icon">🚀</div>
            <div>
              <h4>Uvumbuzi wa Kweli</h4>
              <p>Hatuandiki tu msimbo — tunaunda suluhisho zinazobadilisha hali ya kawaida.</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">🌍</div>
            <div>
              <h4>Mizizi ya Afrika, Fikira za Kimataifa</h4>
              <p>Tunajua mazingira ya Afrika lakini tunafikiria kwa kiwango cha kimataifa.</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">🤝</div>
            <div>
              <h4>Ushirikiano wa Kweli</h4>
              <p>Tukifanya kazi nawe, tunakuwa sehemu ya timu yako, si msambazaji tu.</p>
            </div>
          </div>
        </div>

        <a href="about.php" class="btn-primary" style="margin-top:36px; display:inline-flex;">Jua Zaidi →</a>
      </div>

      <div class="about-visual">
        <div class="tech-card floating">
          <h4 style="font-family:'Space Grotesk',sans-serif;font-size:18px;font-weight:700;">Teknolojia Tunazotumia</h4>
          <p style="color:var(--text-muted);font-size:13px;margin-top:8px;">Zana za kisasa kwa matokeo ya kisasa</p>
          <div class="tech-grid">
            <div class="tech-item"><span class="icon">⚛️</span>React</div>
            <div class="tech-item"><span class="icon">🐘</span>PHP/Laravel</div>
            <div class="tech-item"><span class="icon">🟢</span>Node.js</div>
            <div class="tech-item"><span class="icon">🐍</span>Python</div>
            <div class="tech-item"><span class="icon">☁️</span>AWS</div>
            <div class="tech-item"><span class="icon">🤖</span>AI/ML</div>
            <div class="tech-item"><span class="icon">📱</span>Flutter</div>
            <div class="tech-item"><span class="icon">🔗</span>Blockchain</div>
            <div class="tech-item"><span class="icon">🗄️</span>MySQL</div>
          </div>
        </div>

        <div class="card" style="margin-top:20px;display:flex;gap:20px;align-items:center;">
          <span style="font-size:40px;">🏆</span>
          <div>
            <h4 style="font-size:16px;font-weight:700;">Kampuni Bora Nchini</h4>
            <p style="font-size:13px;color:var(--text-muted);">Tumetambuliwa kama watoa huduma wa teknolojia wazuri zaidi Tanzania 2024</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== PROCESS ===== -->
<section class="section-padding">
  <div class="container">
    <div class="section-header centered">
      <span class="badge">⚙️ Jinsi Tunavyofanya Kazi</span>
      <h2 class="section-title" style="margin-top:14px;">
        Mchakato Wetu wa <span class="text-gradient">Ufumbuzi</span>
      </h2>
      <p class="section-subtitle">Tunaanza na kusikiliza, tunakamilisha kwa kutoa.</p>
    </div>
    <div class="process-steps">
      <?php
      $steps = [
        ['num' => '01', 'title' => 'Kusikiliza & Kuchunguza', 'desc' => 'Tunaanza kwa kuelewa kwa kina mahitaji yako ya biashara na changamoto unazokabiliana nazo.'],
        ['num' => '02', 'title' => 'Kupanga & Kubuni', 'desc' => 'Timu yetu ya wataalamu inaandaa mpango wa kina na muundo wa suluhisho linalofaa.'],
        ['num' => '03', 'title' => 'Kujenga & Kuumba', 'desc' => 'Tunaendeleza suluhisho kwa hatua ndogo zinazoweza kupimwa na kukaguliwa.'],
        ['num' => '04', 'title' => 'Kupima & Kuboresha', 'desc' => 'Kila kitu kinapimwa kwa makini kabla ya kufika kwako. Ubora ni kipaumbele.'],
        ['num' => '05', 'title' => 'Kutoa & Kusaidia', 'desc' => 'Tunakabidhi mradi na kukusaidia baada ya kutoa kwa muda wote unaohitajika.'],
        ['num' => '06', 'title' => 'Kukua Pamoja', 'desc' => 'Uhusiano wetu hauishii baada ya mradi — tunakua pamoja nawe kwa muda mrefu.'],
      ];
      foreach ($steps as $st): ?>
      <div class="step">
        <div class="step-num"><?php echo $st['num']; ?></div>
        <h3><?php echo htmlspecialchars($st['title']); ?></h3>
        <p><?php echo htmlspecialchars($st['desc']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section class="section-padding">
  <div class="cta-section">
    <h2>Uko Tayari Kubadilisha<br><span class="text-gradient">Biashara Yako?</span></h2>
    <p>Jiunge na kampuni zaidi ya 80 zinazotumia teknolojia yetu kukua haraka na kwa uhakika zaidi.</p>
    <div class="cta-btns">
      <a href="contact.php" class="btn-primary">Anza Sasa Hivi →</a>
      <a href="services.php" class="btn-outline">Angalia Huduma Zetu</a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
