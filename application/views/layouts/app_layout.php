<?php $this->load->view('partials/app_styles');?>

<div class="app-container">
    <?php $this->load->view('partials/sidebar', $content_view); ?>
    
    <main class="main-content" id="mainContent">
        <?php $this->load->view('partials/header', $content_view); ?>
        
        <div class="content">
            <?php 
            if (isset($content_view)) {
                $this->load->view($content_view);
            }
            ?>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const content = document.getElementById('mainContent');
    
    if (toggle) {
        toggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            content.classList.toggle('expanded');
        });
    }
    
    // Mobile sidebar toggle
    if (window.innerWidth <= 768) {
        if (toggle) {
            toggle.addEventListener('click', function() {
                sidebar.classList.toggle('show');
            });
        }

        // Close sidebar when clicking outside
        document.addEventListener('click', function(e) {
            if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }
});
</script>
