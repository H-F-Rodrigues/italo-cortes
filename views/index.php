<?php
$site = siteData();
$copy = siteCopy();
$gallery = galleryData();
$photos = $gallery['photos'] ?? [];
$videos = $gallery['videos'] ?? [];
$whatsappUrl = siteWhatsappUrl();
$instagramUrl = siteInstagramUrl();
$contact = $site['contact'];

$aboutPhoto = (string) ($copy['about']['photo'] ?? '');
$hasAboutPhoto = mediaExists($aboutPhoto);
?>
<section class="hero" id="inicio" aria-labelledby="hero-title">
    <div class="hero__glow" aria-hidden="true"></div>
    <div class="container hero__inner">
        <div class="hero__content">
            <p class="eyebrow"><?= esc($copy['hero']['eyebrow']) ?></p>
            <h1 class="hero__title" id="hero-title">
                <?= esc($copy['hero']['title_before']) ?><br>
                <em><?= esc($copy['hero']['title_emphasis']) ?></em>
            </h1>
            <p class="hero__text"><?= esc($copy['hero']['text']) ?></p>

            <div class="hero__actions">
                <a class="btn btn--gold" href="<?= esc($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= socialIcon('whatsapp', 19) ?>
                    <span><?= esc($copy['hero']['primary_cta']) ?></span>
                </a>
                <a class="btn btn--ghost" href="#galeria">
                    <span><?= esc($copy['hero']['secondary_cta']) ?></span>
                    <?= icon('arrow-right', 17) ?>
                </a>
            </div>

            <ul class="hero__values" aria-label="Valores da barbearia">
                <?php foreach ($copy['hero']['values'] as $value): ?>
                <li><?= esc($value) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="hero__visual">
            <div class="hero__emblem">
                <img class="hero__logo" src="<?= esc(asset($site['logo'])) ?>" alt="Emblema da <?= esc($site['name']) ?>" width="1250" height="1250" fetchpriority="high" decoding="async">
                <span class="hero__emblem-caption"><?= esc($copy['hero']['emblem_caption']) ?></span>
            </div>
        </div>
    </div>

    <a class="hero__scroll" href="#sobre" aria-label="Ir para a seção sobre">
        <span aria-hidden="true"></span>
        <small>Role para descobrir</small>
    </a>
</section>

<section class="about section" id="sobre" aria-labelledby="sobre-title">
    <div class="container about__grid">
        <div class="about__media" data-reveal>
            <div class="about__frame">
                <?php if ($hasAboutPhoto): ?>
                <img class="about__image" src="<?= esc(asset($aboutPhoto)) ?>" alt="<?= esc($copy['about']['photo_alt']) ?>" loading="lazy" decoding="async">
                <?php else: ?>
                <div class="about__placeholder" role="img" aria-label="Espaço reservado para fotografia do barbeiro">
                    <span class="about__placeholder-mark" aria-hidden="true">IC</span>
                    <span class="about__placeholder-text"><?= esc($copy['about']['photo_caption']) ?></span>
                </div>
                <?php endif; ?>
            </div>
            <div class="about__badge">
                <?= icon('sparkles', 18) ?>
                <div>
                    <strong><?= esc($copy['about']['badge_title']) ?></strong>
                    <span><?= esc($copy['about']['badge_text']) ?></span>
                </div>
            </div>
        </div>

        <div class="about__content" data-reveal style="--reveal-delay: 100ms">
            <p class="eyebrow"><?= esc($copy['about']['eyebrow']) ?></p>
            <h2 class="section-title" id="sobre-title">
                <?= esc($copy['about']['title_before']) ?><br>
                <em><?= esc($copy['about']['title_emphasis']) ?></em>
            </h2>

            <?php foreach ($copy['about']['paragraphs'] as $paragraph): ?>
            <p class="about__paragraph"><?= esc($paragraph) ?></p>
            <?php endforeach; ?>

            <div class="about__signature">
                <span class="about__signature-line" aria-hidden="true"></span>
                <div>
                    <strong><?= esc($copy['about']['signature_name']) ?></strong>
                    <span><?= esc($copy['about']['signature_role']) ?></span>
                </div>
            </div>

            <ul class="about__features">
                <?php foreach ($copy['about']['features'] as $index => $feature): ?>
                <li class="about__feature">
                    <span class="about__feature-index" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <div>
                        <h3><?= esc($feature['title']) ?></h3>
                        <p><?= esc($feature['text']) ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="gallery section" id="galeria" aria-labelledby="galeria-title">
    <div class="container">
        <div class="gallery__head">
            <div data-reveal>
                <p class="eyebrow"><?= esc($copy['gallery']['eyebrow']) ?></p>
                <h2 class="section-title" id="galeria-title">
                    <?= esc($copy['gallery']['title_before']) ?><br>
                    <em><?= esc($copy['gallery']['title_emphasis']) ?></em>
                </h2>
            </div>
            <p class="section-lead" data-reveal style="--reveal-delay: 100ms"><?= esc($copy['gallery']['text']) ?></p>
        </div>

        <div class="gallery__block">
            <div class="gallery__subhead">
                <h3 class="gallery__subtitle"><?= esc($copy['gallery']['photos_title']) ?></h3>
                <span class="gallery__count"><?= str_pad((string) count($photos), 2, '0', STR_PAD_LEFT) ?> fotografias</span>
            </div>
            <div class="gallery__grid gallery__grid--photos" data-reveal>
                <?php foreach ($photos as $index => $photo): ?>
                    <?php
                    $media = $photo;
                    $type = 'photo';
                    $position = $index + 1;
                    require COMPONENTS . 'media-card.php';
                    ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="gallery__block gallery__block--videos">
            <div class="gallery__subhead">
                <h3 class="gallery__subtitle"><?= esc($copy['gallery']['videos_title']) ?></h3>
                <span class="gallery__count"><?= str_pad((string) count($videos), 2, '0', STR_PAD_LEFT) ?> vídeos</span>
            </div>
            <div class="gallery__grid gallery__grid--videos" data-reveal>
                <?php foreach ($videos as $index => $video): ?>
                    <?php
                    $media = $video;
                    $type = 'video';
                    $position = $index + 1;
                    require COMPONENTS . 'media-card.php';
                    ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="gallery__footer">
            <a class="text-link" href="<?= esc($instagramUrl) ?>" target="_blank" rel="noopener noreferrer">
                <?= socialIcon('instagram', 18) ?>
                <span><?= esc($copy['gallery']['instagram_link']) ?></span>
                <?= icon('arrow-up-right', 16) ?>
            </a>
        </div>
    </div>
</section>

<section class="contact section" id="contato" aria-labelledby="contato-title">
    <div class="contact__glow" aria-hidden="true"></div>
    <div class="container">
        <div class="contact__head" data-reveal>
            <p class="eyebrow eyebrow--center"><?= esc($copy['contact']['eyebrow']) ?></p>
            <h2 class="section-title" id="contato-title">
                <?= esc($copy['contact']['title_before']) ?><br>
                <em><?= esc($copy['contact']['title_emphasis']) ?></em>
            </h2>
            <p class="section-lead"><?= esc($copy['contact']['text']) ?></p>
        </div>

        <div class="contact__grid">
            <a class="contact-card contact-card--whatsapp" href="<?= esc($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Agendar pelo WhatsApp <?= esc($contact['whatsapp']['display']) ?>" data-reveal>
                <span class="contact-card__icon"><?= socialIcon('whatsapp', 26) ?></span>
                <span class="contact-card__label"><?= esc($copy['contact']['whatsapp_title']) ?></span>
                <strong class="contact-card__value"><?= esc($contact['whatsapp']['display']) ?></strong>
                <span class="contact-card__text"><?= esc($copy['contact']['whatsapp_text']) ?></span>
                <span class="contact-card__action">
                    <span><?= esc($copy['contact']['whatsapp_cta']) ?></span>
                    <?= icon('arrow-up-right', 17) ?>
                </span>
            </a>

            <a class="contact-card" href="<?= esc($instagramUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Abrir Instagram <?= esc($contact['instagram']['handle']) ?>" data-reveal style="--reveal-delay: 100ms">
                <span class="contact-card__icon"><?= socialIcon('instagram', 26) ?></span>
                <span class="contact-card__label"><?= esc($copy['contact']['instagram_title']) ?></span>
                <strong class="contact-card__value"><?= esc($contact['instagram']['handle']) ?></strong>
                <span class="contact-card__text"><?= esc($copy['contact']['instagram_text']) ?></span>
                <span class="contact-card__action">
                    <span><?= esc($copy['contact']['instagram_cta']) ?></span>
                    <?= icon('arrow-up-right', 17) ?>
                </span>
            </a>
        </div>
    </div>
</section>
