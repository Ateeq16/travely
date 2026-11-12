<?php $title='Contact Travely'; require 'includes/header.php'; ?>
<section class="page-hero page-hero-compact hero-info">
  <div class="container">
    <span class="eyebrow eyebrow-light">WE'D LOVE TO HEAR FROM YOU</span>
    <h1>Send a note our way.</h1>
    <p>Questions, feedback or ideas for the next journey? Drop us a message.</p>
  </div>
</section>
<section class="container contact-layout section">
  <div class="contact-copy">
    <span class="eyebrow">GET IN TOUCH</span>
    <h2>Every good journey starts with a conversation.</h2>
    <p>This prototype form demonstrates the experience. It does not send or store messages yet.</p>
    <div class="contact-detail">
      <span>✉</span>
      <div>
        <small>Email</small>
        <b>hello@travely.example</b>
      </div>
    </div>
    <div class="contact-detail">
      <span>◇</span>
      <div>
        <small>Typical response</small>
        <b>Within 1–2 working days (demo)</b>
      </div>
    </div>
  </div>
  <form class="panel contact-form" data-contact-form>
    <label class="field">
      <span>Your name</span>
      <input name="name" required>
    </label>
    <label class="field">
      <span>Email address</span>
      <input name="email" type="email" required>
    </label>
    <label class="field">
      <span>What is this about?</span>
      <select name="subject">
        <option>General question</option>
        <option>Travel planning</option>
        <option>Feedback</option>
        <option>Partnership</option>
      </select>
    </label>
    <label class="field">
      <span>Your message</span>
      <textarea name="message" rows="5" required minlength="10" placeholder="Tell us a little about it...">
      </textarea>
    </label>
    <button class="button button-primary" type="submit">Send demo message →</button>
    <div class="auth-message" data-contact-message>
    </div>
    <small class="small-muted">Demo only. Your message will not leave this browser.</small>
  </form>
</section>
<?php require 'includes/footer.php'; ?>

