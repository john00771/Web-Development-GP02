<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/faq_section.php
 * Purpose    : FAQ accordion rendered from data/faq.xml. Included by index.php
 *              (integrated in the portal) and by faq.php (full page).
 */
$faqItems = get_faqs();
$faqEmbedded = $faqEmbedded ?? true;
?>
<section class="portal-section<?= $faqEmbedded ? ' is-embedded' : '' ?>" id="faq">
  <div class="section-heading">
    <div>
      <h2>常見問題 FAQ</h2>
      <p>登入、帳戶及 Blackboard 使用問題。</p>
    </div>
    <?php if ($faqEmbedded): ?>
      <a class="see-all" href="faq.php">查看常見問題頁面 →</a>
    <?php endif; ?>
  </div>

  <?php if (!$faqItems): ?>
    <p class="apps-empty">暫無常見問題。</p>
  <?php else: ?>
    <div class="faq-list">
      <?php foreach ($faqItems as $index => $faq): ?>
        <details class="faq-item" <?= $index === 0 ? 'open' : '' ?>>
          <summary>
            <span>
              <?= e((string)$faq->question) ?>
              <span class="faq-category"><?= e((string)$faq['category']) ?></span>
            </span>
          </summary>
          <div class="faq-answer"><?= nl2br(e((string)$faq->answer)) ?></div>
        </details>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
