<?php
$page_title = 'Wasiliana Nasi';
$page_desc  = 'Wasiliana na NPTC CAMPAN LTD leo. Tuko tayari kukusaidia kuanza safari yako ya kidijitali.';

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
    $email   = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $phone   = trim(filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS));
    $service = trim(filter_input(INPUT_POST, 'service', FILTER_SANITIZE_SPECIAL_CHARS));
    $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS));

    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Tafadhali jaza sehemu zote zinazohitajika (*)';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Barua pepe uliyoingiza si sahihi.';
    } else {
        // In production: send email via mail() or PHPMailer
        $success = true;
    }
}

require_once 'includes/header.php';
?>

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="container">
    <span class="badge">📬 Wasiliana Nasi</span>
    <h1 style="margin-top:14px;">Tuzungumze Kuhusu<br><span class="text-gradient">Mradi Wako</span></h1>
    <p>Timu yetu ipo tayari kukusaidia kubadilisha wazo lako kuwa ukweli wa kidijitali. Jibu lako linakuja haraka.</p>
  </div>
</section>

<!-- ===== CONTACT ===== -->
<section class="section-padding">
  <div class="container">
    <div class="contact-grid">

      <!-- Contact Info -->
      <div class="contact-info">
        <h3>Njia za Kuwasiliana Nasi</h3>
        <p>Tunafurahi kuzungumza nawe. Chagua njia yoyote inayokufaa zaidi au ujaze fomu upande wa kulia.</p>

        <div class="contact-item">
          <div class="contact-item-icon">📧</div>
          <div>
            <h4>Barua Pepe</h4>
            <p>info@nptccampan.co.tz</p>
            <p style="font-size:13px;color:var(--text-muted);margin-top:2px;">Tunajibu ndani ya masaa 2</p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-item-icon">📞</div>
          <div>
            <h4>Simu / WhatsApp</h4>
            <p>+255 700 000 000</p>
            <p style="font-size:13px;color:var(--text-muted);margin-top:2px;">Jumatatu - Ijumaa, 8:00 - 18:00</p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-item-icon">📍</div>
          <div>
            <h4>Ofisi Kuu</h4>
            <p>Dar es Salaam, Tanzania</p>
            <p style="font-size:13px;color:var(--text-muted);margin-top:2px;">Karibu kutembelea kwa miadi</p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-item-icon">🕐</div>
          <div>
            <h4>Muda wa Kazi</h4>
            <p>Jumatatu - Ijumaa: 8:00 - 18:00</p>
            <p style="font-size:13px;color:var(--text-muted);margin-top:2px;">Jumamosi: 9:00 - 14:00</p>
          </div>
        </div>

        <!-- Quick Facts -->
        <div class="card" style="margin-top:40px;">
          <h4 style="font-size:16px;font-weight:700;margin-bottom:16px;">Kwa Nini Wasiliana Nasi?</h4>
          <?php
          $reasons = [
            '✅ Ushauri wa bure wa kwanza',
            '✅ Jibu haraka ndani ya masaa 2',
            '✅ Tathmini ya bure ya mradi wako',
            '✅ Hakuna malipo ya siri',
            '✅ Wataalamu wa uzoefu wa miaka 7+',
          ];
          foreach ($reasons as $r): ?>
          <p style="font-size:14px;color:var(--text-muted);margin-bottom:8px;"><?php echo $r; ?></p>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Contact Form -->
      <div>
        <div class="card" style="padding:40px;">
          <h3 style="margin-bottom:8px;">Tuma Ujumbe</h3>
          <p style="color:var(--text-muted);font-size:14px;margin-bottom:28px;">Jaza fomu hii na tutawasiliana nawe haraka iwezekanavyo.</p>

          <?php if ($success): ?>
          <div class="alert alert-success">
            ✅ Asante <?php echo htmlspecialchars($_POST['name']); ?>! Ujumbe wako umepokelewa. Tutawasiliana nawe hivi karibuni.
          </div>
          <?php endif; ?>

          <?php if ($error): ?>
          <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
          <?php endif; ?>

          <form class="form" method="POST" action="contact.php" id="contactForm">
            <div class="form-row">
              <div class="form-group">
                <label for="name">Jina Lako *</label>
                <input type="text" id="name" name="name" placeholder="Mfano: John Mkwawa" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" />
              </div>
              <div class="form-group">
                <label for="email">Barua Pepe *</label>
                <input type="email" id="email" name="email" placeholder="jina@kampuni.co.tz" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" />
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="phone">Nambari ya Simu</label>
                <input type="tel" id="phone" name="phone" placeholder="+255 700 000 000" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" />
              </div>
              <div class="form-group">
                <label for="service">Huduma Unayohitaji</label>
                <select id="service" name="service">
                  <option value="">-- Chagua Huduma --</option>
                  <option value="software" <?php echo (isset($_POST['service']) && $_POST['service']==='software') ? 'selected' : ''; ?>>Maendeleo ya Programu</option>
                  <option value="ai" <?php echo (isset($_POST['service']) && $_POST['service']==='ai') ? 'selected' : ''; ?>>Akili Bandia (AI/ML)</option>
                  <option value="cloud" <?php echo (isset($_POST['service']) && $_POST['service']==='cloud') ? 'selected' : ''; ?>>Huduma za Wingu</option>
                  <option value="cybersecurity" <?php echo (isset($_POST['service']) && $_POST['service']==='cybersecurity') ? 'selected' : ''; ?>>Usalama wa Mtandao</option>
                  <option value="design" <?php echo (isset($_POST['service']) && $_POST['service']==='design') ? 'selected' : ''; ?>>Muundo wa UX/UI</option>
                  <option value="data" <?php echo (isset($_POST['service']) && $_POST['service']==='data') ? 'selected' : ''; ?>>Uchambuzi wa Data</option>
                  <option value="other" <?php echo (isset($_POST['service']) && $_POST['service']==='other') ? 'selected' : ''; ?>>Nyingine</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="message">Maelezo ya Mradi Wako *</label>
              <textarea id="message" name="message" placeholder="Eleza kwa ufupi mradi au changamoto unayokabiliana nayo..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
            </div>

            <button type="submit" class="btn-submit">📨 Tuma Ujumbe →</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FAQ ===== -->
<section class="section-padding" style="background: linear-gradient(180deg, transparent, rgba(124,58,237,0.04), transparent);">
  <div class="container">
    <div class="section-header centered">
      <span class="badge">❓ Maswali Yanayoulizwa Mara Kwa Mara</span>
      <h2 class="section-title" style="margin-top:14px;">Tunaelewa <span class="text-gradient">Maswali Yako</span></h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(500px,1fr));gap:20px;max-width:1100px;margin:0 auto;">
      <?php
      $faqs = [
        ['q' => 'Ni bei gani za huduma zenu?', 'a' => 'Bei zinategemea aina na ukubwa wa mradi. Tunakupa nukuu ya bure baada ya mazungumzo ya kwanza. Tunakusudia kutoa thamani ya juu kwa bei ya busara.'],
        ['q' => 'Mradi huchukua muda gani kukamilika?', 'a' => 'Inategemea ukubwa wake. Programu ndogo inaweza kukamilika wiki 2-4. Mifumo mikubwa inaweza kuchukua miezi 3-6. Daima tunakupatia ratiba ya wazi.'],
        ['q' => 'Je, mnasaidia baada ya kutoa mradi?', 'a' => 'Ndiyo! Tunatoa msaada wa baada ya uzinduzi. Tuna mipango mbalimbali ya matengenezo na msaada wa kiufundi wa masaa 24 kwa siku.'],
        ['q' => 'Je, mnafanya kazi na wateja wa nje ya Tanzania?', 'a' => 'Kabisa! Tunafanya kazi na wateja kutoka nchi mbalimbali za Afrika na nje ya bara. Teknolojia haijui mipaka ya kijiografia.'],
        ['q' => 'Data ya wateja wangu itakuwa salama?', 'a' => 'Usalama wa data ni kipaumbele chetu cha kwanza. Tunafuata viwango vya kimataifa vya usalama na tunakupa mkataba wa usiri wa data (NDA).'],
        ['q' => 'Mnaweza kunisaidia kuboresha mfumo uliopo tayari?', 'a' => 'Ndiyo kabisa! Tunaweza kukagua, kuboresha na kupanua mifumo iliyopo. Hatuhitaji kuanza upya kila wakati.'],
      ];
      foreach ($faqs as $faq): ?>
      <div class="card">
        <h4 style="font-size:16px;font-weight:700;margin-bottom:12px;color:var(--accent);">❓ <?php echo htmlspecialchars($faq['q']); ?></h4>
        <p style="font-size:14px;color:var(--text-muted);"><?php echo htmlspecialchars($faq['a']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
