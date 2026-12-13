<?php
$site = siteData();
$copy = siteCopy();
$contact = $site['contact'];
$footer = $copy['footer'];
$whatsappUrl = siteWhatsappUrl();
$instagramUrl = siteInstagramUrl();
$scripts = $scripts ?? [];
$logoUrl = asset($site['logo']);
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="site-footer__top">
            <div class="site-footer__brand">
                <a class="brand brand--footer" href="#inicio" aria-label="<?= esc($site['name']) ?> — início">
                    <img class="brand__logo" src="<?= esc($logoUrl) ?>" alt="" width="1250" height="1250" loading="lazy" decoding="async">
                    <span class="brand__name">
                        <span class="brand__title"><?= esc($site['short_name']) ?></span>
                        <span class="brand__subtitle"><?= esc($site['tagline']) ?></span>
                    </span>
                </a>
                <p class="site-footer__description"><?= esc($footer['description']) ?></p>
            </div>

            <nav class="site-footer__column" aria-label="Navegação do rodapé">
                <h2 class="site-footer__title"><?= esc($footer['nav_title']) ?></h2>
                <ul class="site-footer__links">
                    <?php foreach ($site['nav'] as $item): ?>
                    <li><a href="<?= esc($item['href']) ?>"><?= esc($item['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="site-footer__column">
                <h2 class="site-footer__title"><?= esc($footer['social_title']) ?></h2>
                <ul class="site-footer__links site-footer__links--social">
                    <li>
                        <a href="<?= esc($instagramUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram <?= esc($contact['instagram']['handle']) ?>">
                            <?= socialIcon('instagram', 18) ?>
                            <span><?= esc($contact['instagram']['handle']) ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= esc($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp <?= esc($contact['whatsapp']['display']) ?>">
                            <?= socialIcon('whatsapp', 18) ?>
                            <span><?= esc($contact['whatsapp']['display']) ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>&copy; <?= date('Y') ?> <?= esc($site['name']) ?>. <?= esc($footer['rights']) ?></p>
            <a class="site-footer__top-link" href="#inicio">
                <span><?= esc($footer['back_to_top']) ?></span>
                <?= icon('arrow-up-right', 15) ?>
            </a>
        </div>
    </div>
</footer>

<dialog class="lightbox" id="lightbox" aria-label="Visualização de fotografia">
    <div class="lightbox__inner">
        <button class="lightbox__close" type="button" data-lightbox-close aria-label="Fechar visualização">
            <?= icon('x', 22) ?>
        </button>
        <button class="lightbox__nav lightbox__nav--prev" type="button" data-lightbox-prev aria-label="Fotografia anterior">
            <?= icon('chevron-left', 26) ?>
        </button>
        <figure class="lightbox__figure">
            <img class="lightbox__image" src="" alt="" data-lightbox-image>
            <figcaption class="lightbox__caption">
                <span data-lightbox-caption></span>
                <span class="lightbox__counter" data-lightbox-counter aria-live="polite"></span>
            </figcaption>
        </figure>
        <button class="lightbox__nav lightbox__nav--next" type="button" data-lightbox-next aria-label="Próxima fotografia">
            <?= icon('chevron-right', 26) ?>
        </button>
    </div>
</dialog>

<script src="<?= esc(asset('js/site.js')) ?>" defer></script>
<?php foreach ($scripts as $script): ?>
<script src="<?= esc(asset($script)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
