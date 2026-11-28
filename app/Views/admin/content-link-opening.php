<?php

use app\Core\Csrf;
use app\Models\ContentBulk;

$linkOpeningTarget = (string)($linkOpeningItem['link_target_override'] ?? '');
?>
<td>
    <?php if ($canChangeLinkOpening): ?>
        <form class="post-link-opening" method="post" action="<?= e($bulkActionUrl) ?>">
            <input type="hidden" name="_csrf_token" value="<?= e(Csrf::token()) ?>">
            <input type="hidden" name="selected_ids[]" value="<?= (int)$linkOpeningItem['id'] ?>">
            <select name="bulk_action" aria-label="<?= e((string)$linkOpeningItem['title'] . 'の本文リンクの開き方') ?>">
                <?php foreach (ContentBulk::LINK_ACTIONS as $linkOpeningAction => $linkOpeningChoice): ?>
                    <option value="<?= e($linkOpeningAction) ?>" <?= $linkOpeningTarget === $linkOpeningChoice['target'] ? 'selected' : '' ?>><?= e($linkOpeningChoice['label']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="hidden" name="selection_complete" value="1">
            <button type="submit" class="button secondary small">適用</button>
        </form>
    <?php else: ?>
        <?php $linkOpeningLabels = array_column(ContentBulk::LINK_ACTIONS, 'label', 'target'); ?>
        <?= e($linkOpeningLabels[$linkOpeningTarget] ?? $linkOpeningLabels['']) ?>
    <?php endif; ?>
</td>
