<?php
/**
 * Redesigned view for PagesController::pageDetails
 * Install to: app/View/Pages/page_details.ctp  (back up the old file first)
 * Uses only variables the controller already sets. Styles are scoped under .hg-page.
 */
// ---- EDIT ME --------------------------------------------------------------
$hgAccent    = '#5754f6';          // brand indigo (sampled from your homepage)
$hgCtaUrl    = 'https://www.homeworkguru.com/find-experts';
$hgCtaText   = 'Get expert help';
$hgTutorUrl  = 'https://homeworkguru.com/';
$hgTutorText = 'Find A Tutor';
$hgExpertUrl  = 'https://homeworkguru.com/find-experts';
$hgExpertText = 'Talk to an expert';
$hgSite      = 'https://homeworkguru.com';   // same host as your existing canonical tags
$hgQuestionPath = '/';   // question pages live at homeworkguru.com/Question-Name
// ---------------------------------------------------------------------------
$page   = isset($pageData['Page']) ? $pageData['Page'] : array();
$title  = isset($page['name']) ? $page['name'] : '';
$body   = isset($page['content']) ? $page['content'] : '';
$cats   = array(1=>'Thesis Help',2=>'Homework Help',3=>'Online Tutoring',4=>'Exam Preparations',5=>'Admission Help',6=>'Research Paper Help');
$catKey = isset($pageCategory) ? $pageCategory : '';
$catTxt = isset($cats[$catKey]) ? $cats[$catKey] : '';
$comments = (isset($questioncommentcount['Page']['comment_count'])) ? (int)$questioncommentcount['Page']['comment_count'] : 0;

$chips = array();
if (!empty($sub) && is_array($sub))           foreach ($sub as $r)      if (!empty($r['Pagesubject']['subject'])) $chips[] = $r['Pagesubject']['subject'];
$services2 = array();
if (!empty($services) && is_array($services)) foreach ($services as $r) if (!empty($r['Pageservice']['services'])) $services2[] = $r['Pageservice']['services'];
$countryNames = array();
if (!empty($countries) && is_array($countries)) foreach ($countries as $r) if (!empty($r['countries']['country_name'])) $countryNames[] = $r['countries']['country_name'];
$related = array();
if (!empty($questions) && is_array($questions)) foreach ($questions as $r) if (!empty($r['subjects']['title'])) $related[] = $r['subjects']['title'];
$related = array_slice($related, 0, 12);
$reqUri  = isset($_SERVER['REQUEST_URI']) ? strtok($_SERVER['REQUEST_URI'], '?') : '/';
$pageUrl = $hgSite . $reqUri;
// Decode entities (&quot; &#39; &amp; &nbsp; ...) once, so the text is plain; h() and json_encode() escape it again on output.
$plain   = html_entity_decode(strip_tags($body), ENT_QUOTES | ENT_HTML5, 'UTF-8');
$plain   = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $plain));
// "Quick answer": the first one or two sentences, for readers, Google snippets and AI answer engines
$short = '';
if ($plain !== '') {
    $parts = preg_split('/(?<=[.!?])\s+/', $plain, 4);
    foreach ($parts as $sent) { if (strlen($short) >= 160) { break; } $short .= ($short === '' ? '' : ' ') . $sent; if (strlen($short) > 320) { break; } }
    if (strlen($short) > 320) { $short = rtrim(function_exists('mb_strcut') ? mb_strcut($short, 0, 317, 'UTF-8') : substr($short, 0, 317)) . '...'; }
}
$showQuick = ($short !== '' && strlen($plain) > strlen($short) + 120);
$modTs = (!empty($page['modified']) && strtotime($page['modified'])) ? strtotime($page['modified']) : 0;
$creTs = (!empty($page['created']) && strtotime($page['created'])) ? strtotime($page['created']) : $modTs;
$ld = array('@context'=>'https://schema.org','@graph'=>array(
  array('@type'=>'BreadcrumbList','itemListElement'=>array(
     array('@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>$hgSite.'/'),
     array('@type'=>'ListItem','position'=>2,'name'=>($catTxt ? $catTxt : 'Questions')),
     array('@type'=>'ListItem','position'=>3,'name'=>$title,'item'=>$pageUrl))),
  array('@type'=>'Organization','name'=>'Homework Guru','url'=>$hgSite.'/')));
if ($title !== '' && $plain !== '') {
  $qa = array('@type'=>'Question','name'=>$title,'text'=>$title,'answerCount'=>1,'inLanguage'=>'en',
     'acceptedAnswer'=>array('@type'=>'Answer','text'=>$plain,'url'=>$pageUrl,'author'=>array('@type'=>'Organization','name'=>'Homework Guru','url'=>'https://homeworkguru.com/')));
  if ($creTs) { $qa['dateCreated'] = date('c', $creTs); $qa['acceptedAnswer']['dateCreated'] = date('c', $creTs); }
  if ($modTs) { $qa['dateModified'] = date('c', $modTs); $qa['acceptedAnswer']['dateModified'] = date('c', $modTs); }
  if ($catTxt !== '') { $qa['about'] = $catTxt; }
  $ld['@graph'][] = array('@type'=>'QAPage','url'=>$pageUrl,'name'=>$title,'mainEntity'=>$qa);
}
$tutorList = (!empty($searchs) && is_array($searchs)) ? array_slice($searchs, 0, 6) : array();
?>
<style>
.hg-page{--a:<?php echo h($hgAccent); ?>;--ink:#0f172a;--mut:#64748b;--line:#e2e8f0;--bg:#f8fafc;font-family:Poppins,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:var(--ink);background:transparent;padding:0}
.hg-page *{box-sizing:border-box}
.hg-wrap{max-width:none;margin:0;padding:0 28px}.hg-body{margin-top:20px}
.hg-hero{position:relative;overflow:hidden;background:linear-gradient(135deg,#5754f6 0%,#4340d8 100%);color:#fff;padding:30px 0 32px;border-radius:14px}
.hg-hero:before{content:'';position:absolute;right:-60px;top:-70px;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.12)}
.hg-hero:after{content:'';position:absolute;right:70px;bottom:-26px;width:80px;height:80px;border-radius:50%;background:#ffb549}
.hg-hero .hg-wrap{position:relative;z-index:1}
.hg-page .hg-hero h1,.hg-page .hg-hero span,.hg-page .hg-hero a{color:#fff!important}
.hg-crumb{font-size:13px;opacity:.8;margin-bottom:14px}.hg-crumb a{color:#fff;text-decoration:none}
.hg-badge{display:inline-block;background:#ffb549;color:#1f2937!important;border-radius:99px;padding:4px 12px;font-size:12px;font-weight:600;letter-spacing:.3px;margin-bottom:12px}
.hg-hero h1{margin:0 0 14px;font-size:30px;line-height:1.25;font-weight:700}
.hg-qhead{display:flex;align-items:flex-start;justify-content:space-between;gap:20px}.hg-qhead h1{flex:1 1 auto;min-width:0}
.hg-page a.hg-expert-btn{flex:none;display:inline-block;background:#ffb549;color:#1f2937!important;font-weight:800;font-size:16px;letter-spacing:.2px;text-decoration:none;white-space:nowrap;padding:13px 26px;border-radius:99px;border:2px solid #fff;box-shadow:0 6px 18px rgba(15,23,42,.25);transition:transform .15s,background .15s}
.hg-page a.hg-expert-btn:hover,.hg-page a.hg-expert-btn:focus{background:#ffa21f;transform:translateY(-1px)}
.hg-meta{display:flex;gap:18px;flex-wrap:wrap;font-size:13px;opacity:.9}
.hg-grid{display:block}.hg-aside{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;align-items:start}.hg-aside .hg-card{margin-bottom:0}
.hg-card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:24px;margin-bottom:20px}
.hg-card h2{margin:0 0 14px;font-size:17px}
.hg-answer{font-size:16px;line-height:1.75}
.hg-quick{background:#f6f5ff;border:1px solid #e3e1ff;border-left:4px solid var(--a);border-radius:12px;padding:14px 18px;margin:0 0 18px}.hg-quick p{margin:4px 0 0;font-size:16px;line-height:1.65;color:#0f172a}.hg-qk{font-size:12px;font-weight:700;letter-spacing:.4px;text-transform:uppercase;color:var(--a)}
.hg-answer img{max-width:100%;height:auto}
.hg-empty{color:var(--mut)}
.hg-chips{display:flex;flex-wrap:wrap;gap:8px}
.hg-chip{background:#eceaff;color:var(--a);border-radius:99px;padding:5px 12px;font-size:13px;font-weight:500}
.hg-chip.alt{background:#f1f5f9;color:#334155}
.hg-btn{display:block;text-align:center;background:var(--a);color:#fff!important;text-decoration:none;font-weight:600;padding:13px 16px;border-radius:99px}.hg-btn:hover{background:#4340d8}
.hg-btn.ghost{background:#fff;color:var(--a)!important;border:1.5px solid var(--a);margin-top:10px}.hg-btn.ghost:hover{background:#eceaff}
.hg-cta p{margin:0 0 14px;color:var(--mut);font-size:14px;line-height:1.5}
.hg-list{list-style:none;margin:0;padding:0}.hg-list a{color:var(--a);text-decoration:none}.hg-list a:hover{text-decoration:underline}.hg-list li{padding:10px 0;border-top:1px solid var(--line);font-size:14px;line-height:1.45}.hg-list li:first-child{border-top:0}
.hg-tutor{display:flex;gap:12px;align-items:center;padding:12px 8px;margin:0 -8px;border-top:1px solid var(--line);text-decoration:none;color:inherit;border-radius:10px;transition:background .15s}.hg-tutor:hover{background:#f5f4ff}.hg-card h2+.hg-tutor{border-top:0}
.hg-av{position:relative;overflow:hidden;width:52px;height:52px;border-radius:50%;background:#eceaff;color:var(--a);display:flex;align-items:center;justify-content:center;font-weight:700;flex:none}.hg-av img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}.hg-tinfo{display:flex;flex-direction:column;min-width:0}.hg-tl{font-size:12.5px;color:var(--a);font-weight:600;margin-top:3px}.hg-tutor:hover .hg-tl{text-decoration:underline}.hg-more{display:block;text-align:center;margin-top:10px;font-size:13.5px;font-weight:600;color:var(--a);text-decoration:none}.hg-more:hover{text-decoration:underline}
.hg-tn{font-weight:600;font-size:14px}.hg-td{font-size:12.5px;color:var(--mut);margin-top:2px;line-height:1.4}
@media(max-width:860px){.hg-hero h1{font-size:24px}.hg-wrap{padding:0 18px}}
@media(max-width:640px){.hg-qhead{flex-direction:column;gap:0}.hg-page a.hg-expert-btn{display:block;width:100%;text-align:center;margin:0 0 14px}}
</style>

<script type="application/ld+json"><?php echo json_encode($ld, JSON_HEX_TAG|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?></script>
<div class="hg-page">
  <header class="hg-hero"><div class="hg-wrap">
    <?php if ($catTxt): ?><span class="hg-badge"><?php echo h($catTxt); ?></span><?php endif; ?>
    <div class="hg-qhead">
      <h1><?php echo h($title); ?></h1>
      <a class="hg-expert-btn" href="<?php echo h($hgExpertUrl); ?>"><?php echo h($hgExpertText); ?></a>
    </div>
    <div class="hg-meta">
      <?php if ($comments): ?><span><?php echo $comments; ?> expert answer<?php echo $comments == 1 ? '' : 's'; ?></span><?php endif; ?>
    </div>
  </div></header>

  <div class="hg-body"><div class="hg-grid">
    <main>
      <article class="hg-card" itemscope itemtype="https://schema.org/Article">
        <h2>Answer</h2>
        <?php if ($showQuick): ?>
          <div class="hg-quick"><span class="hg-qk">Quick answer</span><p><?php echo h($short); ?></p></div>
        <?php endif; ?>
        <?php if (trim($body) !== ''): ?>
          <div class="hg-answer"><?php echo $body; /* trusted admin-entered HTML, as before */ ?></div>
        <?php else: ?>
          <p class="hg-empty">Our experts are preparing an answer for this question. Tap "<?php echo h($hgCtaText); ?>" to get it sooner.</p>
        <?php endif; ?>
      </article>

      <?php if ($chips || $services2): ?>
      <section class="hg-card">
        <h2>Topics &amp; services</h2>
        <div class="hg-chips">
          <?php foreach ($chips as $c): ?><span class="hg-chip"><?php echo h($c); ?></span><?php endforeach; ?>
          <?php foreach ($services2 as $c): ?><span class="hg-chip alt"><?php echo h($c); ?></span><?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <?php if ($related): ?>
      <section class="hg-card">
        <h2>Related questions</h2>
        <ul class="hg-list"><?php foreach ($related as $q): ?><li><a href="<?php echo h($hgQuestionPath . rawurlencode(str_replace(' ', '-', str_replace('?', '', $q)))); ?>"><?php echo h($q); ?></a></li><?php endforeach; ?></ul>
        <a class="hg-more" href="https://homeworkguru.com/all-questions" style="text-align:left;margin-top:14px">Browse all questions &rarr;</a>
      </section>
      <?php endif; ?>
    </main>

    <aside class="hg-aside" aria-label="Get help">
      <section class="hg-card hg-cta">
        <h2>Stuck on this?</h2>
        <p>Talk to a verified Homework Guru expert and get a clear, step-by-step solution.</p>
        <a class="hg-btn" href="<?php echo h($hgCtaUrl); ?>"><?php echo h($hgCtaText); ?></a>
        <a class="hg-btn ghost" href="<?php echo h($hgTutorUrl); ?>"><?php echo h($hgTutorText); ?></a>
      </section>

      <?php if ($tutorList): ?>
      <section class="hg-card">
        <h2>Experts for this topic</h2>
        <?php foreach ($tutorList as $t): $tt = isset($t['tutors']) ? $t['tutors'] : array();
              $nm  = !empty($tt['name']) ? $tt['name'] : 'Expert';
              $tid = !empty($tt['id']) ? (int)$tt['id'] : 0;
              $img = !empty($tt['tutorImage']) ? $tt['tutorImage'] : 'tutorDefault.jpeg';
              $exp = !empty($tt['academicExp']) ? $tt['academicExp'] : '';
              $href = $tid ? '/tutors/profile/tutor-' . $tid : $hgCtaUrl; ?>
          <a class="hg-tutor" href="<?php echo h($href); ?>" title="View <?php echo h($nm); ?>'s profile">
            <span class="hg-av"><?php echo h(strtoupper(substr($nm, 0, 1))); ?><img src="/img/images/tutorImage/<?php echo h(rawurlencode($img)); ?>" alt="<?php echo h($nm); ?>" loading="lazy" onerror="this.remove()"></span>
            <span class="hg-tinfo">
              <span class="hg-tn"><?php echo h($nm); ?></span>
              <?php if ($exp !== ''): ?><span class="hg-td"><?php echo h($exp); ?> yrs experience</span><?php endif; ?>
              <span class="hg-tl">View profile &rarr;</span>
            </span>
          </a>
        <?php endforeach; ?>
        <a class="hg-more" href="<?php echo h($hgCtaUrl); ?>">See all experts &rarr;</a>
      </section>
      <?php endif; ?>
    </aside>
  </div></div>
</div>
