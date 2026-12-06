<?php
/*
 * Group      : Group (TBC)
 * Members    : HOCHUN HIN, KHANMUHAMMAD MUSTAFA, NGKING YAN, YUWING HIM
 * Student IDs: TBC (to be filled in before submission)
 * Date       : 3 December 2026
 * Assignment : Final Project Part I & II - HKCT Single Sign-On Portal
 * File       : includes/contact_section.php
 * Purpose    : The contact form + help details. Included by index.php (inside
 *              the SSO portal) and by contact.php, so both pages share one
 *              markup and one handler (includes/contact_handler.php).
 */
$contactSource = $contactSource ?? 'index';
?>
<section class="portal-section<?= $contactSource !== 'contact' ? ' is-embedded' : '' ?>" id="contact">
  <div class="section-heading">
    <div>
      <h2>聯絡我們 Contact</h2>
      <p>查詢帳戶、登入或 Blackboard 使用問題，歡迎留言。</p>
    </div>
    <?php if ($contactSource !== 'contact'): ?>
      <a class="see-all" href="contact.php">開啟聯絡頁面 →</a>
    <?php endif; ?>
  </div>

  <?php if ($contactSuccess): ?>
    <div class="alert alert-success" role="status"><?= e($contactSuccess) ?></div>
  <?php endif; ?>
  <?php if (!empty($contactErrors['general'])): ?>
    <div class="alert alert-error" role="alert"><?= e($contactErrors['general']) ?></div>
  <?php endif; ?>

  <div class="contact-panel">
    <form class="contact-form" action="<?= e($contactAction) ?>#contact" method="post" novalidate id="contactForm">
      <?= csrf_field() ?>
      <input type="hidden" name="form" value="contact">
      <input type="hidden" name="source" value="<?= e($contactSource) ?>">

      <div class="form-row">
        <div class="form-field">
          <label for="c-name">姓名 Name</label>
          <input type="text" id="c-name" name="name" value="<?= e($contactOld['name']) ?>" maxlength="60" autocomplete="name" required>
          <?php if (!empty($contactErrors['name'])): ?><p class="field-error"><?= e($contactErrors['name']) ?></p><?php endif; ?>
        </div>
        <div class="form-field">
          <label for="c-email">電郵 Email</label>
          <input type="email" id="c-email" name="email" value="<?= e($contactOld['email']) ?>" autocomplete="email" required>
          <?php if (!empty($contactErrors['email'])): ?><p class="field-error"><?= e($contactErrors['email']) ?></p><?php endif; ?>
        </div>
      </div>

      <div class="form-field">
        <label for="c-subject">主題 Subject</label>
        <input type="text" id="c-subject" name="subject" value="<?= e($contactOld['subject']) ?>" maxlength="120">
        <?php if (!empty($contactErrors['subject'])): ?><p class="field-error"><?= e($contactErrors['subject']) ?></p><?php endif; ?>
      </div>

      <div class="form-field">
        <label for="c-message">訊息 Message</label>
        <textarea id="c-message" name="message" rows="5" maxlength="2000" required><?= e($contactOld['message']) ?></textarea>
        <?php if (!empty($contactErrors['message'])): ?><p class="field-error"><?= e($contactErrors['message']) ?></p><?php endif; ?>
      </div>

      <button class="btn btn-primary" type="submit">送出 Send</button>
    </form>

    <aside class="contact-info">
      <h3>資訊科技服務中心</h3>
      <p>電郵：<a href="mailto:ithelp@hkct.edu.hk">ithelp@hkct.edu.hk</a></p>
      <p>電話：(852) 2926 1222</p>
      <p>服務時間：星期一至五 09:00–18:00</p>
      <p>地址：香港新界沙田馬鞍山鞍誠街 2 號</p>
      <p style="margin-top:14px"><a href="faq.php">先查看常見問題 →</a></p>
    </aside>
  </div>
</section>
