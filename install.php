<?php
/**
 * Rhodium CMS Installer
 * Run once: php install.php  (or visit in browser)
 * Creates the database schema and seeds all content from the original static site.
 */

require_once __DIR__ . '/config.php';

$errors = [];
$done   = [];

// ── 1. Connect without DB name to create DB ──────────────────────────────────
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . DB_NAME . '`');
    $done[] = 'Database "' . DB_NAME . '" ready.';
} catch (PDOException $e) {
    die('<pre>DB connection failed: ' . $e->getMessage() . '</pre>');
}

// ── 2. Create tables ──────────────────────────────────────────────────────────
$tables = [

'admin_users' => 'CREATE TABLE IF NOT EXISTS admin_users (
    id            INT          AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email         VARCHAR(255),
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB',

'hero' => 'CREATE TABLE IF NOT EXISTS hero (
    id                INT          AUTO_INCREMENT PRIMARY KEY,
    badge_text        VARCHAR(255),
    heading           VARCHAR(500),
    subheading        TEXT,
    cta_text          VARCHAR(100),
    cta_link          VARCHAR(255),
    background_image  VARCHAR(255)
) ENGINE=InnoDB',

'stats' => 'CREATE TABLE IF NOT EXISTS stats (
    id          INT          AUTO_INCREMENT PRIMARY KEY,
    value       VARCHAR(50)  NOT NULL,
    label       VARCHAR(100) NOT NULL,
    sort_order  INT          DEFAULT 0
) ENGINE=InnoDB',

'services' => 'CREATE TABLE IF NOT EXISTS services (
    id          INT          AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    description TEXT,
    image       VARCHAR(255),
    anchor_id   VARCHAR(100) NOT NULL UNIQUE,
    sort_order  INT          DEFAULT 0,
    active      TINYINT(1)   DEFAULT 1
) ENGINE=InnoDB',

'page_heroes' => 'CREATE TABLE IF NOT EXISTS page_heroes (
    id                INT          AUTO_INCREMENT PRIMARY KEY,
    page_slug         VARCHAR(100) NOT NULL UNIQUE,
    heading           VARCHAR(255) NOT NULL,
    background_image  VARCHAR(255),
    breadcrumb_label  VARCHAR(100)
) ENGINE=InnoDB',

'about_us' => 'CREATE TABLE IF NOT EXISTS about_us (
    id                    INT  AUTO_INCREMENT PRIMARY KEY,
    eyebrow               VARCHAR(100),
    heading               VARCHAR(255),
    body_para1            TEXT,
    body_para2            TEXT,
    pull_quote            TEXT,
    flip_section_eyebrow  VARCHAR(100),
    flip_section_heading  VARCHAR(255),
    flip_hint             VARCHAR(255)
) ENGINE=InnoDB',

'flip_cards' => 'CREATE TABLE IF NOT EXISTS flip_cards (
    id                INT          AUTO_INCREMENT PRIMARY KEY,
    front_title       VARCHAR(100) NOT NULL,
    front_hint        VARCHAR(255) DEFAULT "Hover to learn more",
    front_icon_svg    TEXT,
    back_title        VARCHAR(100),
    back_content      TEXT,
    back_content_type ENUM("text","list") DEFAULT "text",
    sort_order        INT          DEFAULT 0
) ENGINE=InnoDB',

'team_categories' => 'CREATE TABLE IF NOT EXISTS team_categories (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(255) NOT NULL,
    sort_order INT          DEFAULT 0
) ENGINE=InnoDB',

'team_members' => 'CREATE TABLE IF NOT EXISTS team_members (
    id          INT          AUTO_INCREMENT PRIMARY KEY,
    category_id INT          NOT NULL,
    name        VARCHAR(255) NOT NULL,
    title       TEXT,
    image       VARCHAR(255),
    sort_order  INT          DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES team_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB',

'gallery_images' => 'CREATE TABLE IF NOT EXISTS gallery_images (
    id          INT          AUTO_INCREMENT PRIMARY KEY,
    image_path  VARCHAR(255) NOT NULL,
    caption     TEXT,
    alt_text    VARCHAR(255),
    sort_order  INT          DEFAULT 0
) ENGINE=InnoDB',

'pre_footer' => 'CREATE TABLE IF NOT EXISTS pre_footer (
    id            INT  AUTO_INCREMENT PRIMARY KEY,
    company_name  VARCHAR(255),
    description   TEXT,
    address       TEXT,
    phone_numbers TEXT,
    email         VARCHAR(255)
) ENGINE=InnoDB',

'footer_content' => 'CREATE TABLE IF NOT EXISTS footer_content (
    id             INT  AUTO_INCREMENT PRIMARY KEY,
    copyright_text TEXT
) ENGINE=InnoDB',

];

foreach ($tables as $name => $sql) {
    try {
        $pdo->exec($sql);
        $done[] = "Table '$name' OK.";
    } catch (PDOException $e) {
        $errors[] = "Table '$name' failed: " . $e->getMessage();
    }
}

// ── 3. Seed data (only if table is empty) ─────────────────────────────────────

// Admin user
if (!$pdo->query('SELECT COUNT(*) FROM admin_users')->fetchColumn()) {
    $pdo->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?,?)')
        ->execute([DEFAULT_ADMIN_USER, password_hash(DEFAULT_ADMIN_PASS, PASSWORD_DEFAULT)]);
    $done[] = 'Admin user created. Username: ' . DEFAULT_ADMIN_USER . ' / Password: ' . DEFAULT_ADMIN_PASS;
}

// Hero
if (!$pdo->query('SELECT COUNT(*) FROM hero')->fetchColumn()) {
    $pdo->prepare('INSERT INTO hero (badge_text,heading,subheading,cta_text,cta_link,background_image) VALUES (?,?,?,?,?,?)')
        ->execute([
            "Uganda's Premier Mental Health Specialists",
            "Private Comprehensive Specialist Mental Health Care",
            "We provide evidence-based mental health care tailored to your individual needs — right here in Uganda.",
            "Book a Consultation →",
            "#footer",
            "img/rhodium_hero_photo.jpg",
        ]);
    $done[] = 'Hero seeded.';
}

// Stats
if (!$pdo->query('SELECT COUNT(*) FROM stats')->fetchColumn()) {
    $statsData = [
        ['10+', 'Specialists',    1],
        ['9',   'Core Services',  2],
        ['5+',  'Years of Care',  3],
        ['500+','Clients Served', 4],
    ];
    $st = $pdo->prepare('INSERT INTO stats (value,label,sort_order) VALUES (?,?,?)');
    foreach ($statsData as $row) $st->execute($row);
    $done[] = 'Stats seeded.';
}

// Services
if (!$pdo->query('SELECT COUNT(*) FROM services')->fetchColumn()) {
    $servicesData = [
        ['Acute Treatment Interventions',
         "Treatment for acute symptoms of mental illnesses that can't be managed at home — helping families through crises and charting the next steps.",
         'img/acute_treatment_interventions.jpg', 'acute', 1],
        ['Day Care Services',
         'Short-term interventions that allow clients to stabilize and recover in a supportive environment while maintaining daily life.',
         'img/daycare_mental_health_services.jpg', 'daycare', 2],
        ['Outpatient Consultations',
         'Continuous, cost-effective care that lets clients work, study, and remain productive while receiving the interventions they need.',
         'img/francisco-venancio-M4Xloxsg0Gw-unsplash_v2.jpg', 'outpatient', 3],
        ['Psychometric Testing',
         'Standardized assessments to arrive at a final diagnosis, track treatment progress, and monitor response to interventions.',
         'img/psychometric_test.jpg', 'psychometric', 4],
        ['Family Therapy',
         'Our families play a vital role in mental wellbeing. We incorporate family members as active partners in the therapy process.',
         'img/family_therapy_v2.jpg', 'family', 5],
        ['Screening, Brief Intervention & Referral',
         'Evidence-based early intervention for substance use problems, including detoxification services and referral to long-stay facilities.',
         'img/screening_treatment_v2.jpg', 'screening', 6],
        ['Laboratory Tests & Imaging',
         'We monitor organ health, medication levels, and identify toxins to ensure safe and effective treatment at every stage.',
         'img/lab_and_imaging_v2.jpg', 'lab', 7],
        ['Mental Health Wellness',
         'Age-appropriate exercise regimens, dietary guidance, and weight management to complement your mental health journey.',
         'img/mental_health_wellness_v2.jpg', 'mental', 8],
        ['Report Writing',
         'Professional, comprehensive reports provided in response to requests by clients or external organisations.',
         'img/vitaly-gariev-x2j6lj09DhM-unsplash_v2.jpg', 'report', 9],
    ];
    $st = $pdo->prepare('INSERT INTO services (title,description,image,anchor_id,sort_order,active) VALUES (?,?,?,?,?,1)');
    foreach ($servicesData as $row) $st->execute($row);
    $done[] = 'Services seeded (9 services).';
}

// Page heroes
if (!$pdo->query('SELECT COUNT(*) FROM page_heroes')->fetchColumn()) {
    $ph = [
        ['about-us', 'About Us',     'img/nappy-0fzhWloZ8Rc-unsplash_v2.jpg', 'About Us'],
        ['our-team', 'Our Team',     'img/our_team_v2.jpg',                   'Our Team'],
        ['gallery',  'Photo Gallery','img/our_team_v2.jpg',                   'Gallery'],
    ];
    $st = $pdo->prepare('INSERT INTO page_heroes (page_slug,heading,background_image,breadcrumb_label) VALUES (?,?,?,?)');
    foreach ($ph as $row) $st->execute($row);
    $done[] = 'Page heroes seeded.';
}

// About Us content
if (!$pdo->query('SELECT COUNT(*) FROM about_us')->fetchColumn()) {
    $pdo->prepare('INSERT INTO about_us (eyebrow,heading,body_para1,body_para2,pull_quote,flip_section_eyebrow,flip_section_heading,flip_hint) VALUES (?,?,?,?,?,?,?,?)')
        ->execute([
            'Our Story',
            'Who We Are',
            'The Rhodium Mental Health Specialist Center (RMH) is among the first providers of comprehensive mental health care services in Uganda — using a research-driven bio-psycho-social model to deliver care. There is robust scientific evidence supporting collaborative care approaches that involve clients, their family members, and wider social networks.',
            'At RMH, we document and track the progress of our clients using valid scientific approaches — clinical interviews, rating scales, laboratory and imaging assessments. We share these findings with our clients and discuss next steps together. This is what we call evidence-based care.',
            'Involving clients, their families, and their communities in the care process — that is the foundation of everything we do.',
            'Our Foundation',
            'Vision, Mission & Values',
            'Hover over each card to reveal details',
        ]);
    $done[] = 'About Us content seeded.';
}

// Flip cards
if (!$pdo->query('SELECT COUNT(*) FROM flip_cards')->fetchColumn()) {
    $cards = [
        ['Vision', 'Hover to learn more',
         '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
         'Vision',
         'To be the leading provider of private mental health care services in sub-Saharan Africa.',
         'text', 1],
        ['Mission', 'Hover to learn more',
         '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
         'Mission',
         'To deliver evidence-based comprehensive mental health care services — including treatment, stigma reduction, and accurate mental health information.',
         'text', 2],
        ['Core Values', 'Hover to learn more',
         '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
         'Core Values',
         "Evidence-based interventions\nEmpathy towards clients\nEthical practices and behaviour\nEquity and social justice\nContinuous innovative practice",
         'list', 3],
    ];
    $st = $pdo->prepare('INSERT INTO flip_cards (front_title,front_hint,front_icon_svg,back_title,back_content,back_content_type,sort_order) VALUES (?,?,?,?,?,?,?)');
    foreach ($cards as $row) $st->execute($row);
    $done[] = 'Flip cards seeded.';
}

// Team categories & members
if (!$pdo->query('SELECT COUNT(*) FROM team_categories')->fetchColumn()) {
    $catSt = $pdo->prepare('INSERT INTO team_categories (name,sort_order) VALUES (?,?)');
    $memSt = $pdo->prepare('INSERT INTO team_members (category_id,name,title,image,sort_order) VALUES (?,?,?,?,?)');

    $catSt->execute(['Consultant Psychiatrists', 1]);
    $catId = $pdo->lastInsertId();
    $psychiatrists = [
        ['Dr. Dickens Akena',        'M.Med Psych (PhD)',  'photos/staff/Dr_Dickens_Akena.JPG'],
        ['Prof. Noeline Nakasujja',   'M.Med Psych (PhD)',  'photos/staff/Prof_Noeline_Nakasujja.JPG'],
        ['Dr. Brian Byamah Mutamba', 'M.Med Psych (PhD)',  'img/placeholder_male.jpg'],
        ['Dr. Emmanuel K Mwesiga',   'M.Med Psych (PhD)',  'photos/staff/Dr_Emmanuel_K_Mwesiga.JPG'],
        ['Dr. Martina Kabenge',      'M.Med Psych',        'photos/staff/Dr_Matina_Kabenge.JPG'],
        ['Dr. Andrea Kaddu Kaggwa',  'M.Med Psych',        'photos/staff/Dr_Andrea_Kaggwa_Kaddu.JPG'],
        ['Dr. Diana Among',          'M.Med Psych',        'photos/staff/Dr_Diana_Among.JPG'],
    ];
    foreach ($psychiatrists as $i => $m) $memSt->execute([$catId, $m[0], $m[1], $m[2], $i+1]);

    $catSt->execute(['Clinical Psychologists', 2]);
    $catId = $pdo->lastInsertId();
    $psychologists = [
        ['Dr. Linda Nakalawa',       "Consultant Psychologist\nMsc Clinical Psychology, (PhD)", 'photos/staff/Dr_Lynda_Esther_Nakalawa.JPG'],
        ['Dr. Joy Louise Gumikiriza',"Consultant Psychologist\nMsc Clinical Psychology, (PhD)", 'photos/staff/Dr_Joy_Louise_Onoria.JPG'],
        ['Cissy Tabingwa',           "In-house Clinical Psychologist\nMsc Clinical Psychology", 'photos/staff/Cissy_Tabingwa.JPG'],
        ['Yvonne Zabu',              "In-house Clinical Psychologist\nMsc Clinical Psychology", 'photos/staff/Yvonne_Zabu.JPG'],
        ['Winston Obeka',            "In-house Clinical Psychologist\nMsc Clinical Psychology", 'photos/staff/Wilson_Obeka.JPG'],
        ['Rose Kadhuba',             "In-house Clinical Psychologist\nMsc Clinical Psychology", 'photos/staff/Rose_Kadubha.JPG'],
        ['Liz Atim',                 "In-house Clinical Psychologist\nMsc Clinical Psychology", 'photos/staff/Liz_Atim.JPG'],
    ];
    foreach ($psychologists as $i => $m) $memSt->execute([$catId, $m[0], $m[1], $m[2], $i+1]);

    $catSt->execute(['Nurses', 3]);
    $catId = $pdo->lastInsertId();
    $nurses = [
        ['Mary Ampiire',    'In-house Psychiatry Nurse', 'photos/staff/Mary_Ampiire.JPG'],
        ['Isaac Jjemba',    'In-house Psychiatry Nurse', 'photos/staff/Isaac_Jjemba.JPG'],
        ['Dennis Ssempenya','In-house Psychiatry Nurse', 'photos/staff/Dennis_Ssempenya.JPG'],
        ['Sarah Mukisa',    'In-house Psychiatry Nurse', 'photos/staff/Sarah_Mukisa.JPG'],
    ];
    foreach ($nurses as $i => $m) $memSt->execute([$catId, $m[0], $m[1], $m[2], $i+1]);

    $catSt->execute(['Laboratory', 4]);
    $catId = $pdo->lastInsertId();
    $memSt->execute([$catId, 'Sylvia Byoona', 'Lab Technician', 'photos/staff/Sylvia_Byoona.JPG', 1]);

    $catSt->execute(['Quality Control', 5]);
    $catId = $pdo->lastInsertId();
    $qc = [
        ['Dr Yosam Nsubuga',        "M.Med OBGYN\nPatient Care & Quality Consultant", 'img/placeholder_male.jpg'],
        ['Dr Dan Namuguzi',         "M.Med Surg\nFinancial Systems Consultant",       'img/placeholder_male.jpg'],
        ['Dr Dennis Otto Odokonyero',"M.Med Surg\nElectronic Health Records",          'img/placeholder_male.jpg'],
    ];
    foreach ($qc as $i => $m) $memSt->execute([$catId, $m[0], $m[1], $m[2], $i+1]);

    $done[] = 'Team categories and members seeded (22 members across 5 categories).';
}

// Gallery images
if (!$pdo->query('SELECT COUNT(*) FROM gallery_images')->fetchColumn()) {
    $galleryData = [
        ['gallery/wellness-flyer.png',           'Join our wellness program',                    'Wellness Flyer',   1],
        ['gallery/rhodium_hospital_wall.JPG',    'A healthy family is a happy family',          'Hospital Wall',    2],
        ['gallery/rhodium_hospital_beds.JPG',    'Day care services to meet your needs',        'Day Care Beds',    3],
        ['gallery/rhodium_hospital_pharmacy.JPG','Medication available on-site at the facility','Pharmacy',         4],
        ['gallery/rhodium_hospital_chairs.JPG',  'A safe, welcoming space for you',             'Waiting Area',     5],
        ['gallery/rhodium_hospital_sign.JPG',    'Find us opposite Ambrosoli, Bugolobi',        'Hospital Sign',    6],
        ['gallery/rhodium_hospital_office.JPG',  "You'll feel right at home",                   'Consultation Office',7],
        ['gallery/rhodium_hospital_lab.JPG',     'Full laboratory services at your convenience','Laboratory',       8],
        ['gallery/rhodium_hospital_exterior.JPG','A home away from home',                       'Exterior',         9],
    ];
    $st = $pdo->prepare('INSERT INTO gallery_images (image_path,caption,alt_text,sort_order) VALUES (?,?,?,?)');
    foreach ($galleryData as $row) $st->execute($row);
    $done[] = 'Gallery seeded (9 images).';
}

// Pre-footer
if (!$pdo->query('SELECT COUNT(*) FROM pre_footer')->fetchColumn()) {
    $pdo->prepare('INSERT INTO pre_footer (company_name,description,address,phone_numbers,email) VALUES (?,?,?,?,?)')
        ->execute([
            'Rhodium Mental Health Specialists',
            "Uganda's premier private provider of comprehensive, evidence-based mental health care — serving individuals, families, and organisations.",
            "Plot 11 Binayomba Road\nBugolobi, Kampala\nUganda",
            "+256 394 894 252\n+256 200 904 485",
            'info@rhodiumhospital.org',
        ]);
    $done[] = 'Pre-footer seeded.';
}

// Footer
if (!$pdo->query('SELECT COUNT(*) FROM footer_content')->fetchColumn()) {
    $pdo->prepare('INSERT INTO footer_content (copyright_text) VALUES (?)')
        ->execute(['© 2025 Rhodium Mental Health Specialists · Plot 11 Binayomba Road, Bugolobi · All rights reserved.']);
    $done[] = 'Footer content seeded.';
}

// ── 4. Create symlinks for static assets ──────────────────────────────────────
$publicDir  = __DIR__ . '/public';
$rhodiumDir = RHODIUM_SITE_PATH;

$links = ['img', 'gallery', 'photos', 'favicon.ico'];
foreach ($links as $link) {
    $target = $rhodiumDir . '/' . $link;
    $dest   = $publicDir  . '/' . $link;
    if (!file_exists($dest) && !is_link($dest)) {
        if (file_exists($target)) {
            if (@symlink($target, $dest)) {
                $done[] = "Symlink created: public/$link → $target";
            } else {
                $errors[] = "Could not create symlink for '$link'. You may need to copy it manually: cp -r $target $dest";
            }
        } else {
            $errors[] = "Source not found for symlink: $target";
        }
    } else {
        $done[] = "public/$link already exists (skipped).";
    }
}

// Uploads dir
$uploadsDir = $publicDir . '/uploads';
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0755, true);
    $done[] = 'Uploads directory created at public/uploads/';
}

?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Rhodium CMS — Install</title>
  <style>
    body { font-family: 'Inter', system-ui, sans-serif; background: #f1f5f9; color: #1a1a2e; max-width: 700px; margin: 3rem auto; padding: 0 1.5rem; }
    h1 { font-size: 1.5rem; margin-bottom: 1.5rem; }
    .ok  { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; padding: 0.6rem 0.9rem; border-radius: 8px; margin-bottom: 0.5rem; font-size: 0.875rem; }
    .err { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 0.6rem 0.9rem; border-radius: 8px; margin-bottom: 0.5rem; font-size: 0.875rem; }
    .box { background: #fff; border-radius: 12px; padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 1.5rem; }
    a.btn { display: inline-block; background: #2E7D32; color: #fff; padding: 0.65rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 700; margin-top: 1rem; }
    a.btn:hover { background: #1B5E20; }
  </style>
</head>
<body>
  <h1>Rhodium CMS — Installation</h1>

  <?php if (!empty($errors)): ?>
  <div class="box">
    <strong style="color:#dc2626;">Errors:</strong>
    <?php foreach ($errors as $e): ?><div class="err"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="box">
    <strong>Completed steps:</strong>
    <div style="margin-top:0.75rem;">
      <?php foreach ($done as $d): ?><div class="ok">✓ <?= htmlspecialchars($d) ?></div><?php endforeach; ?>
    </div>
  </div>

  <?php if (empty($errors)): ?>
  <div class="box" style="background:#f0fdf4;border:1px solid #bbf7d0;">
    <strong>Installation complete!</strong><br><br>
    <strong>Admin login:</strong> <code>admin</code> / <code>rhodium2025</code><br>
    <strong>Important:</strong> Delete or rename <code>install.php</code> after setup to prevent re-running.<br><br>
    <a class="btn" href="admin/login.php">Go to Admin Panel →</a>
    &nbsp;
    <a class="btn" href="public/index.php" style="background:#235A7C;">View Website →</a>
  </div>
  <?php endif; ?>
</body>
</html>
