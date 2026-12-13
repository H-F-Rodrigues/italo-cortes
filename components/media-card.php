<?php
$media = $media ?? [];
$type = $type ?? 'photo';
$position = (int) ($position ?? 1);

$src = (string) ($media['src'] ?? '');
$hasMedia = mediaExists($src);
$srcUrl = $hasMedia ? asset($src) : '';
$alt = (string) ($media['alt'] ?? '');
$caption = (string) ($media['caption'] ?? '');
$width = (int) ($media['width'] ?? ($type === 'photo' ? 720 : 480));
$height = (int) ($media['height'] ?? ($type === 'photo' ? 1280 : 854));
$label = $caption !== '' ? $caption : ($type === 'photo' ? 'Fotografia ' . $position : 'Vídeo ' . $position);
?>
<?php if ($type === 'photo'): ?>
    <?php if ($hasMedia): ?>
    <a class="media-card media-card--photo" href="<?= esc($srcUrl) ?>" data-lightbox data-full="<?= esc($srcUrl) ?>" data-alt="<?= esc($alt !== '' ? $alt : $label) ?>" data-caption="<?= esc($caption) ?>" aria-label="Ampliar fotografia: <?= esc($label) ?>">
        <span class="media-card__frame">
            <img class="media-card__image" src="<?= esc($srcUrl) ?>" alt="<?= esc($alt) ?>" width="<?= $width ?>" height="<?= $height ?>" loading="lazy" decoding="async">
            <span class="media-card__shade" aria-hidden="true"></span>
            <span class="media-card__zoom" aria-hidden="true"><?= icon('arrow-up-right', 20) ?></span>
            <?php if ($caption !== ''): ?>
            <span class="media-card__caption"><?= esc($caption) ?></span>
            <?php endif; ?>
        </span>
    </a>
    <?php else: ?>
    <div class="media-card media-card--placeholder">
        <span class="media-card__frame">
            <span class="media-card__placeholder-mark" aria-hidden="true">IC</span>
            <span class="media-card__placeholder-text">Fotografia em breve</span>
        </span>
    </div>
    <?php endif; ?>
<?php else: ?>
    <?php if ($hasMedia): ?>
    <article class="media-card media-card--video">
        <span class="media-card__frame">
            <video class="media-card__video" controls preload="metadata" playsinline width="<?= $width ?>" height="<?= $height ?>" aria-label="<?= esc($alt !== '' ? $alt : $label) ?>"<?php if (!empty($media['poster']) && mediaExists((string) $media['poster'])): ?> poster="<?= esc(asset((string) $media['poster'])) ?>"<?php endif; ?>>
                <source src="<?= esc($srcUrl) ?>" type="video/mp4">
                Seu navegador não oferece suporte à reprodução de vídeos em HTML5.
            </video>
            <span class="media-card__badge"><?= icon('film', 14) ?> Vídeo <?= str_pad((string) $position, 2, '0', STR_PAD_LEFT) ?></span>
        </span>
        <?php if ($caption !== ''): ?>
        <span class="media-card__label"><?= esc($caption) ?></span>
        <?php endif; ?>
    </article>
    <?php else: ?>
    <div class="media-card media-card--placeholder">
        <span class="media-card__frame">
            <span class="media-card__placeholder-mark" aria-hidden="true">IC</span>
            <span class="media-card__placeholder-text">Vídeo em breve</span>
        </span>
    </div>
    <?php endif; ?>
<?php endif; ?>
