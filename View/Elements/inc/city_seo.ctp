<?php
/**
 * SEO text for /tutors/online city pages: intro (part = intro) or FAQs, links and FAQ schema (part = faq).
 * Uses $citySeo from TutorsController::_citySeoData(), $seoSubject ('' on all-subjects pages) and $seoCity.
 */
if (empty($citySeo) || empty($seoCity)) { return; }
$subj    = trim((string)$seoSubject);
$subjSp  = $subj !== '' ? $subj . ' ' : '';
$count   = (int)$citySeo['count'];
$fees    = $citySeo['fees'];
$topSubj = array_slice(array_keys($citySeo['subjects']), 0, 5);
// "an online tutor", "an online Physics tutor" (what people search for)
$aSubj   = 'an online ' . $subjSp . 'tutor';
$andList = function ($items) { return count($items) > 1 ? implode(', ', array_slice($items, 0, -1)) . ' and ' . end($items) : implode('', $items); };
$cityUrl = function ($city, $stream = '') {
    $stream = $stream !== '' ? 'tutor-stream-' . str_replace(' ', '_', $stream) : 'tutor-subject-';
    return '/tutors/online/' . $stream . '-in-' . str_replace(' ', '_', $city);
};
$feeText = !empty($fees)
    ? 'Most online ' . $subjSp . 'tutors in ' . $seoCity . ' charge between ₹' . number_format($fees['low']) . ' and ₹' . number_format($fees['high']) . ' per hour, and a typical fee is about ₹' . number_format($fees['median']) . ' per hour.'
    : '';

if ($part === 'intro') { ?>
<div class="city-seo-intro mb-4">
    <p>Looking for <?php echo h($aSubj); ?> in <?php echo h($seoCity); ?>? Homework Guru lists <?php echo $count > 0 ? $count . ' ' : ''; ?>online <?php echo h($subjSp); ?>tutors in <?php echo h($seoCity); ?>. Compare their qualifications, experience and fees, then chat on WhatsApp, message or call a tutor and book a free demo class before you decide.<?php echo $feeText !== '' ? ' ' . h($feeText) : ''; ?></p>
    <?php if ($subj === '' && !empty($topSubj)) { ?>
    <p>Popular subjects in <?php echo h($seoCity); ?>: <?php
        $links = array();
        foreach ($topSubj as $s) { $links[] = '<a href="' . h($cityUrl($seoCity, $s)) . '">' . h($s) . '</a>'; }
        echo implode(', ', $links); ?>.</p>
    <?php } ?>
</div>
<?php return; }

// ---- FAQs, links, schema ----
$faqs = array();
$faqs[] = array(
    'q' => 'How many online ' . $subjSp . 'tutors are available in ' . $seoCity . '?',
    'a' => ($count > 0 ? 'There are ' . $count . ' online ' . $subjSp . 'tutors in ' . $seoCity . ' on Homework Guru.' : 'New ' . $subjSp . 'tutors in ' . $seoCity . ' join Homework Guru regularly.')
         . ($subj === '' && !empty($topSubj) ? ' The most popular subjects are ' . $andList($topSubj) . '.' : ''),
);
if ($feeText !== '') {
    $faqs[] = array('q' => 'How much does ' . $aSubj . ' in ' . $seoCity . ' charge?', 'a' => $feeText . ' Each tutor sets their own fee, which you can see on their profile.');
}
$faqs[] = array(
    'q' => 'Can I get a free demo class with ' . $aSubj . ' in ' . $seoCity . '?',
    'a' => 'Yes. You can book a free demo class with a tutor before you start, so you can check that their teaching style suits you.',
);
$faqs[] = array(
    'q' => 'How do I contact ' . $aSubj . ' in ' . $seoCity . '?',
    'a' => 'Open a tutor\'s profile on this page to chat on WhatsApp, send a message or call them. If you would like us to find the right tutor for you, use Talk to an Expert and tell us what you need.',
);
?>
<div class="container mt-4 mb-4 city-seo-faq">
    <h2 class="h4"><?php echo h('FAQs: Online ' . $subjSp . 'Tutors in ' . $seoCity); ?></h2>
    <?php foreach ($faqs as $f) { ?>
    <h3 class="h6 mt-3 mb-1"><?php echo h($f['q']); ?></h3>
    <p><?php echo h($f['a']); ?></p>
    <?php } ?>
</div>
<?php if (!empty($citySeo['subjects'])) { ?>
<div class="container mb-4 city-seo-links">
    <h2 class="h4"><?php echo h(($subj !== '' ? 'Other Subjects' : 'Tutors by Subject') . ' in ' . $seoCity); ?></h2>
    <ul class="list-inline">
    <?php if ($subj !== '') { ?><li class="list-inline-item mb-2"><a href="<?php echo h($cityUrl($seoCity)); ?>"><?php echo h('All online tutors in ' . $seoCity); ?></a></li><?php } ?>
    <?php foreach ($citySeo['subjects'] as $s => $n) { ?>
        <li class="list-inline-item mb-2"><a href="<?php echo h($cityUrl($seoCity, $s)); ?>"><?php echo h('Online ' . $s . ' tutors in ' . $seoCity); ?></a></li>
    <?php } ?>
    </ul>
</div>
<?php } ?>
<?php if (!empty($citySeo['cities'])) { ?>
<div class="container mb-5 city-seo-links">
    <h2 class="h4">Tutors in Other Cities</h2>
    <ul class="list-inline">
    <?php foreach ($citySeo['cities'] as $c => $n) { ?>
        <li class="list-inline-item mb-2"><a href="<?php echo h($cityUrl($c)); ?>"><?php echo h('Online tutors in ' . $c); ?></a></li>
    <?php } ?>
    </ul>
</div>
<?php } ?>
<script type="application/ld+json"><?php
$ld = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array());
foreach ($faqs as $f) {
    $ld['mainEntity'][] = array('@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f['a']));
}
echo json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
?></script>
