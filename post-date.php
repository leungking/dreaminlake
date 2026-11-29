<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
/* 日期章色系：同分类一个色系（theme_date_tone，见 functions.php），
   首分类取 $this->categories[0]，无分类时按 cid 兜底。 */
$dlCatMid = null; $dlCatSlug = null;
if (!empty($this->categories) && isset($this->categories[0])) {
    $dlCatMid = $this->categories[0]['mid'];
    $dlCatSlug = $this->categories[0]['slug'];
}
$dlTone = theme_date_tone((int) $this->cid, $dlCatMid, $dlCatSlug);
?>
<time class="entry-date entry-date-tone-<?php echo $dlTone; ?>" datetime="<?php $this->date('c'); ?>" aria-label="发布于 <?php $this->date('Y年m月d日'); ?>">
    <span class="entry-date-ym"><?php $this->date('Y.m'); ?></span>
    <strong class="entry-date-day"><?php $this->date('d'); ?></strong>
</time>
