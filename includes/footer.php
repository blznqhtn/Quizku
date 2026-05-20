<?php
$base_url = (isset($is_admin) && $is_admin) ? '../' : '';
?>
    <audio id="bgMusic" loop src="<?php echo $base_url; ?>sounds/backgroundsong.mp3"></audio>
    <script src="<?php echo $base_url; ?>js/main.js"></script>
</body>
</html>
