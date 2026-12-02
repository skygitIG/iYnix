<?php
// Figma stats strip (grey band under the hero) for the Figma-matched service pages.
// Optional: $stats_items = [['500+', 'Label'], ...]
if (!isset($stats_items)) {
    $stats_items = [
        ['500+', 'Social Media Campaigns Managed'],
        ['$50M+', 'Social Media Impressions Generated'],
        ['1M+', 'Engagements Delivered'],
    ];
}
?>
<section class="fz-stats">
    <div class="new-container">
        <div class="fz-stats-row">
            <?php foreach ($stats_items as $s): ?>
                <div class="fz-stats-item">
                    <span class="fz-stats-num"><?php echo $s[0]; ?></span>
                    <span class="fz-stats-label"><?php echo $s[1]; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
