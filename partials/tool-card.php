<?php

declare(strict_types=1);

/**
 * Home page card for one tool, with links to its alias pages
 *
 * Alias pages (config/tools.php, 'module' => this tool) are listed below the
 * description, so every alias gets a link from the home page without a card
 * of its own. The card stays clickable as a whole via .stretched-link; the
 * alias links sit above it.
 *
 * Expects: $cardToolId, $lang, $tools (the 'tools' section of the i18n data)
 */

$cardConfig = getAllTools()[$cardToolId] ?? null;
if ($cardConfig === null) {
    return;
}

$cardData = $tools[$cardToolId] ?? [];
$cardName = $cardData['toc_title'] ?? $cardToolId;
$cardTitle = $cardData['linkTitle']['card'] ?? $cardName;
$cardAliases = array_keys(array_filter(
    getAllTools(),
    fn($config) => ($config['module'] ?? null) === $cardToolId
));
?>
          <div class="col-12 col-md-6 col-lg-4 tool-item" data-category="<?= htmlspecialchars($cardConfig['category'] ?? 'utilities', ENT_QUOTES, 'UTF-8') ?>">
            <div class="card h-100 tool-card position-relative">
              <div class="card-body d-flex flex-column">
                <div class="card-title fs-6 fw-semibold mb-2">
                  <i class="bi <?= htmlspecialchars($cardConfig['icon'] ?? 'bi-tools', ENT_QUOTES, 'UTF-8') ?> me-2" aria-hidden="true"></i>
                  <a href="<?= getToolUrl($cardToolId, $lang) ?>" data-tool-id="<?= htmlspecialchars($cardToolId, ENT_QUOTES, 'UTF-8') ?>" class="stretched-link text-reset text-decoration-none" title="<?= htmlspecialchars($cardTitle, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cardName, ENT_QUOTES, 'UTF-8') ?></a>
                </div>
                <p class="card-text text-secondary flex-grow-1">
                  <?= htmlspecialchars($cardData['card_description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                </p>
              </div>
              <?php if ($cardAliases) : ?>
              <div class="card-footer bg-transparent tool-card-aliases">
                <ul class="list-inline small mb-0">
                  <?php foreach ($cardAliases as $aliasId) :
                        $aliasData = $tools[$aliasId] ?? [];
                        $aliasIcon = getAllTools()[$aliasId]['icon'] ?? 'bi-arrow-return-right';
                        ?>
                  <li class="list-inline-item">
                    <a href="<?= getToolUrl($aliasId, $lang) ?>" data-tool-id="<?= htmlspecialchars($aliasId, ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($aliasData['linkTitle']['card'] ?? $aliasData['toc_title'] ?? $aliasId, ENT_QUOTES, 'UTF-8') ?>"><i class="bi <?= htmlspecialchars($aliasIcon, ENT_QUOTES, 'UTF-8') ?> me-1" aria-hidden="true"></i><?= htmlspecialchars($aliasData['linkTitle']['short'] ?? $aliasData['toc_title'] ?? $aliasId, ENT_QUOTES, 'UTF-8') ?></a>
                  </li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <?php endif; ?>
            </div>
          </div>
