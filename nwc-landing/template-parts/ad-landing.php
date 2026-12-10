<?php
/**
 * Shared layout for the five ad landing pages. Do NOT put page copy here —
 * each page's copy lives in ad-pages/<page>.php and arrives as the $P array.
 *
 * Section order:
 *   nav (logo + CTA only) · hero · problem · what we do · why us ·
 *   testimonial (only shown once filled in) · how it works · FAQ · final CTA · footer
 *
 * Reuses the classes/animations from assets/css/styles.css (the main NWC
 * landing page). New ad-only styles are at the bottom of that file under
 * "AD LANDING PAGES".
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! isset( $A ) ) { $A = ''; }

$cta_url = esc_url( $P['cta_url'] );
$cta     = esc_html( $P['cta'] );
$icons   = array( '◇', '△', '○', '◈', '▣', '✦' );
?>
<!-- NAVBAR — ad pages keep it minimal: logo + one button, no menu to wander off into -->
<header class="nav nav--ad" id="nav" data-nav>
  <div class="nav__inner nwc-container">
    <a class="nav__logo" href="https://newwavecreative.io/" aria-label="New Wave Creative home">
      <img class="nav__logo-img nav__logo-img--light" src="<?php echo nwc_landing_asset( 'logo-white.png' ); ?>" alt="New Wave Creative">
      <img class="nav__logo-img nav__logo-img--dark" src="<?php echo nwc_landing_asset( 'logo.png' ); ?>" alt="New Wave Creative">
    </a>
    <a href="tel:+16157633523" class="nav__phone">(615) 763-3523</a>
    <a href="<?php echo $cta_url; ?>" class="btn btn--gold nav__cta"><span class="nav__cta-long"><?php echo $cta; ?></span><span class="nav__cta-short">Contact Us</span></a>
  </div>
</header>

<main id="top">

<!-- HERO -->
<section class="hero hero--ad" id="hero">
  <div class="hero__bg">
    <video class="hero__media" autoplay muted loop playsinline preload="auto"
           poster="<?php echo nwc_landing_asset( 'img/hero-poster.jpg' ); ?>" aria-hidden="true">
      <source src="<?php echo nwc_landing_asset( 'video/hero.mp4' ); ?>" type="video/mp4">
    </video>
    <div class="hero__overlay"></div>
  </div>
  <div class="nwc-container hero__grid">
    <div class="hero__left">
      <div class="hero__badges" data-reveal>
        <span class="pill pill--rating"><span class="stars" aria-hidden="true">★</span> <?php echo esc_html( $P['eyebrow'] ); ?></span>
        <span class="pill pill--flag">Mt. Juliet, Tennessee</span>
      </div>
      <h1 class="hero__title" data-reveal data-reveal-delay="80"><?php echo esc_html( $P['hero_title'] ); ?></h1>
    </div>
    <div class="hero__right" data-reveal data-reveal-delay="180">
      <p class="hero__sub"><?php echo esc_html( $P['hero_sub'] ); ?></p>
      <div class="hero__actions">
        <a href="<?php echo $cta_url; ?>" class="btn btn--gold btn--lg"><?php echo $cta; ?></a>
        <a href="#how" class="hero__link">How it works →</a>
      </div>
    </div>
  </div>
  <a href="#problem" class="hero__cue" aria-label="Scroll down"></a>
</section>

<!-- THE PROBLEM -->
<section class="about problem" id="problem">
  <span class="section-watermark" aria-hidden="true">Problem</span>
  <div class="nwc-container about__inner">
    <span class="eyebrow" data-reveal>The Problem</span>
    <h2 class="problem__title" data-reveal data-reveal-delay="80"><?php echo esc_html( $P['problem_title'] ); ?></h2>
    <p class="about__text" data-reveal data-reveal-delay="160"><?php echo esc_html( $P['problem_text'] ); ?></p>
  </div>
</section>

<!-- WHAT WE DO -->
<section class="features services" id="services">
  <span class="section-watermark" aria-hidden="true">Services</span>
  <div class="nwc-container">
    <div class="section-head" data-reveal>
      <span class="eyebrow"><?php echo esc_html( $P['eyebrow'] ); ?></span>
      <h2>What <span class="text-accent">we do</span></h2>
    </div>
    <div class="svcgrid svcgrid--<?php echo count( $P['services'] ); ?>">
      <?php foreach ( $P['services'] as $i => $svc ) : ?>
      <article class="svccard" data-reveal data-reveal-delay="<?php echo ( $i % 3 ) * 90; ?>">
        <div class="svccard__icon" aria-hidden="true"><?php echo $icons[ $i % count( $icons ) ]; ?></div>
        <h3><?php echo esc_html( $svc[0] ); ?></h3>
        <p><?php echo esc_html( $svc[1] ); ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- WHY NEW WAVE CREATIVE -->
<section class="why" id="why">
  <div class="glow-blob glow-blob--gold why__glow" aria-hidden="true"></div>
  <div class="nwc-container why__grid">
    <div class="why__head" data-reveal>
      <span class="eyebrow eyebrow--light">Why Us</span>
      <h2>Why <span class="text-gold">New Wave Creative</span></h2>
      <a href="<?php echo $cta_url; ?>" class="btn btn--gold btn--lg"><?php echo $cta; ?></a>
    </div>
    <ul class="why__list">
      <?php foreach ( $P['why'] as $i => $point ) : ?>
      <li data-reveal data-reveal-delay="<?php echo $i * 90; ?>"><?php echo esc_html( $point ); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?php if ( ! empty( $P['testimonial']['quote'] ) ) : ?>
<!-- TESTIMONIAL / CLIENT RESULT -->
<section class="proof" id="proof">
  <div class="nwc-container">
    <figure class="proof__card" data-reveal>
      <div class="stars" aria-hidden="true">★★★★★</div>
      <blockquote>“<?php echo esc_html( $P['testimonial']['quote'] ); ?>”</blockquote>
      <figcaption>
        <strong><?php echo esc_html( $P['testimonial']['name'] ); ?></strong>
        <span><?php echo esc_html( $P['testimonial']['title'] ); ?></span>
      </figcaption>
    </figure>
  </div>
</section>
<?php endif; ?>

<!-- HOW IT WORKS -->
<section class="how" id="how">
  <div class="nwc-container">
    <div class="section-head" data-reveal>
      <span class="eyebrow">How It Works</span>
      <h2>Four steps, <span class="text-accent">zero hand-offs</span></h2>
    </div>
    <div class="bento bento--4">
      <?php foreach ( $P['steps'] as $i => $step ) : ?>
      <div class="bento__cell" data-reveal data-reveal-delay="<?php echo $i * 100; ?>">
        <span class="bento__step">Step <?php echo $i + 1; ?></span>
        <div class="bento__glow"></div>
        <h3><?php echo esc_html( $step[0] ); ?></h3>
        <p><?php echo esc_html( $step[1] ); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ (questions with an empty answer are skipped automatically) -->
<section class="faq" id="faq">
  <div class="nwc-container">
    <div class="section-head" data-reveal>
      <span class="eyebrow">FAQ</span>
      <h2>Common <span class="text-accent">questions</span></h2>
    </div>
    <div class="faq__list" data-reveal>
      <?php foreach ( $P['faq'] as $item ) : if ( '' === trim( $item[1] ) ) { continue; } ?>
      <details class="faq__item">
        <summary><?php echo esc_html( $item[0] ); ?></summary>
        <p><?php echo esc_html( $item[1] ); ?></p>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section class="finalcta finalcta--ad" id="contact">
  <div class="glow-blob glow-blob--sky finalcta__glow" aria-hidden="true"></div>
  <div class="nwc-container finalcta__inner" data-reveal>
    <h2><?php echo esc_html( $P['final_title'] ); ?></h2>
    <p><?php echo esc_html( $P['final_text'] ); ?></p>
    <a href="<?php echo $cta_url; ?>" class="btn btn--gold btn--lg"><?php echo $cta; ?></a>
    <div class="trustbadge"><span class="stars">★</span> Or call us: <a href="tel:+16157633523">(615) 763-3523</a></div>
  </div>
</section>

</main>

<!-- FOOTER (slimmed down for ad traffic) -->
<footer class="footer footer--ad">
  <div class="nwc-container">
    <div class="footer__features" data-reveal>
      <div class="feature"><span class="feature__icon">◈</span><div><strong>No Hand-offs</strong><span>Work directly with your team</span></div></div>
      <div class="feature"><span class="feature__icon">✆</span><div><strong>Local &amp; Responsive</strong><span>Based in Mt. Juliet, TN</span></div></div>
      <div class="feature"><span class="feature__icon">✔</span><div><strong>Plain-English Plans</strong><span>Scope and pricing up front</span></div></div>
    </div>
    <div class="footer__bottom">
      <span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> New Wave Creative · Mt. Juliet, Tennessee</span>
      <span class="footer__pills">
        <a href="mailto:info@newwavecreative.io" class="pill pill--contact">✉ info@newwavecreative.io</a>
        <a href="tel:+16157633523" class="pill pill--contact">✆ (615) 763-3523</a>
      </span>
      <!-- CONFIRM: ad platforms usually expect a Privacy Policy link. newwavecreative.io
           doesn't have one yet (/privacy-policy/ returns 404). Once it exists, add:
           <a href="https://newwavecreative.io/privacy-policy/">Privacy Policy</a> -->
    </div>
  </div>
</footer>
