<?php defined('APP') or exit; ?>
<script>
const app = <?= json_encode($data,JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
const csrf = <?= json_encode($_SESSION['token']) ?>;
</script>
<script src="views/assets/js/common.js" defer></script>
