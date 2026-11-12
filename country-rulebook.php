<?php $title='Country rulebook'; require 'includes/header.php'; ?>
<section class="page-hero page-hero-compact hero-info">
  <div class="container">
    <span class="eyebrow eyebrow-light">TRAVEL WITH CONSIDERATION</span>
    <h1>A little local knowledge goes a long way.</h1>
    <p>Browse sample reminders and make time to check official guidance before departure.</p>
  </div>
</section>
<section class="container section">
  <div class="rule-tools panel">
    <label class="field">
      <span>Find a rule</span>
      <input type="search" placeholder="Search guidance" data-rule-search>
    </label>
    <label class="field">
      <span>Country</span>
      <select data-rule-country>
        <option value="">All destinations</option>
        <option>Japan</option>
        <option>France</option>
        <option>United Arab Emirates</option>
        <option>Thailand</option>
      </select>
    </label>
    <label class="field">
      <span>Category</span>
      <select data-rule-category>
        <option value="">All categories</option>
        <option>Customs & traditions</option>
        <option>Public conduct</option>
        <option>Photography</option>
        <option>Prohibited items</option>
        <option>Driving</option>
        <option>Emergency procedures</option>
      </select>
    </label>
  </div>
  <div class="notice notice-info">
    <b>Sample country notes</b>
    <p>These demonstration cards are prompts for your own research, not legal advice. Verify current rules with official local sources.</p>
  </div>
  <div class="rule-grid" data-rule-grid>
    <?php $rules=[['Japan','Customs & traditions','Removing shoes is customary in some homes, traditional inns and selected dining spaces. Look for an entrance step or guidance from your host.','Courtesy reminder'],['Japan','Public conduct','Follow local instructions for queueing and keep noise considerate on public transport. Customs can differ by place and situation.',''],['Japan','Photography','Ask before photographing people, private property or restricted cultural spaces. Follow posted signs at temples and museums.','Check local signs'],['France','Public conduct','Keep personal belongings secure in busy visitor areas and use marked pedestrian crossings. Check local municipal advice during major events.',''],['United Arab Emirates','Photography','Be considerate when photographing people and government or military facilities. Follow posted restrictions and ask permission where appropriate.','Check local law'],['Thailand','Customs & traditions','Dress respectfully when visiting religious sites and follow local instructions about footwear and restricted areas.','Courtesy reminder'],['Japan','Prohibited items','Check customs guidance for restrictions on food, medicines and other items before packing. Rules can depend on the product and quantity.','Verify before travel'],['France','Driving','Review local road signs, parking rules and required documents before driving. Requirements depend on your licence and length of stay.','']]; foreach($rules as $r): ?>
    <article class="rule-card" data-country="<?= e($r[0]) ?>" data-category="<?= e($r[1]) ?>" data-search-text="<?= e(implode(' ',$r)) ?>">
      <div class="rule-card-top">
        <span>
          <?= e($r[0]) ?>
        </span>
        <span>
          <?= e($r[1]) ?>
        </span>
      </div>
      <h3>
        <?= e($r[1]) ?> in <?= e($r[0]) ?>
      </h3>
      <p>
        <?= e($r[2]) ?>
      </p>
      <?php if($r[3]): ?>
      <b class="rule-warning">i <?= e($r[3]) ?>
      </b>
      <?php endif; ?>
      <div class="rule-source">Source: official guidance to be confirmed · reviewed <?= date('M Y') ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <p class="empty-state hidden" data-rule-empty>No sample notes match these filters.</p>
</section>
<?php require 'includes/footer.php'; ?>

