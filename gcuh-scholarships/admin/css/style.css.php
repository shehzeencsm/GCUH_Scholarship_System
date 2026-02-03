<?php
    $primary_color = '#800000'; 
    $accent_color = '#FFD700';  
?>

<style>
    .bg-primary { background-color: <?php echo $primary_color; ?>; } 
    .text-accent { color: <?php echo $accent_color; ?>; } 
    .hover:bg-accent:hover { background-color: <?php echo $accent_color; ?>; }
    .hover:text-primary:hover { color: <?php echo $primary_color; ?>; }
    .border-primary { border-color: <?php echo $primary_color; ?>; }
</style>