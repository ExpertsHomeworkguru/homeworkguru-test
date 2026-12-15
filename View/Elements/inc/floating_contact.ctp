<?php
/**
 * Floating contact buttons (bottom-right): "Talk to an Expert" and "Request a Call Back".
 * Usage: echo $this->element('inc/floating_contact');
 *        echo $this->element('inc/floating_contact', array('whatsapp' => true)); // adds a WhatsApp pill
 */
$showWhatsapp = !empty($whatsapp);
?>
<style>
  .hg-fab-dock{position:fixed;right:20px;bottom:20px;z-index:9990;display:flex;flex-direction:column;align-items:flex-end;gap:12px;font-family:Poppins,"Segoe UI",Arial,sans-serif}
  .hg-fab-dock a.hg-fab{display:flex;align-items:center;gap:10px;padding:9px 18px 9px 10px;border-radius:999px;color:#fff !important;text-decoration:none !important;font-weight:600;font-size:15px;line-height:1.2;white-space:nowrap;box-shadow:0 6px 18px rgba(0,0,0,.22);transition:transform .2s ease,box-shadow .2s ease}
  .hg-fab-dock a.hg-fab:hover,.hg-fab-dock a.hg-fab:focus{transform:translateY(-2px);box-shadow:0 10px 22px rgba(0,0,0,.28);color:#fff !important}
  .hg-fab-dock .hg-fab-ic{display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.22);flex:none}
  .hg-fab-dock .hg-fab-ic svg{width:20px;height:20px;fill:none;stroke:#fff;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
  .hg-fab-dock .hg-fab-expert{background:#FA2962}
  .hg-fab-dock .hg-fab-call{background:#6610f2}
  .hg-fab-dock .hg-fab-wa{background:#25d366}
  @media (max-width:575px){
    .hg-fab-dock{right:12px;bottom:12px;gap:8px}
    .hg-fab-dock a.hg-fab{font-size:13px;padding:6px 14px 6px 6px;gap:8px}
    .hg-fab-dock .hg-fab-ic{width:28px;height:28px}
    .hg-fab-dock .hg-fab-ic svg{width:16px;height:16px}
  }
  @media print{.hg-fab-dock{display:none}}
</style>
<div class="hg-fab-dock">
<?php if ($showWhatsapp): ?>
  <a href="https://api.whatsapp.com/send?phone=919667330989&amp;text=Hi%20Homework%20Guru" class="hg-fab hg-fab-wa" target="_blank" rel="noopener">
    <span class="hg-fab-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l1.7-5A8.5 8.5 0 1 1 8 19.4z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 .8a4 4 0 0 1-1.8-1.8l.8-1-1-2z"/></svg></span>WhatsApp Us
  </a>
<?php endif; ?>
  <a href="https://www.homeworkguru.com/find-experts" class="hg-fab hg-fab-expert">
    <span class="hg-fab-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 9h8M8 13h5"/></svg></span>Talk to an Expert
  </a>
  <a href="https://www.homeworkguru.com/leads" class="hg-fab hg-fab-call">
    <span class="hg-fab-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></span>Request a Call Back
  </a>
</div>
