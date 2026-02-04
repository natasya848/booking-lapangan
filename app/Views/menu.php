<div id="nav-bar">
    <div id="nav-header">
        <a id="nav-title">Booking Lapangan</a>
        <hr/>
    </div>
    <div id="nav-content">

        <a class="nav-button" href="<?= base_url('/home'); ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>

        <?php 
        $user_level = session()->get('level');
        if ($user_level) {
            $groupFormModel = new App\Models\M_group_form();
            $accessibleForms = $groupFormModel->getFormsByLevel($user_level);
            
            foreach ($accessibleForms as $form) {
                ?>
                <a class="nav-button" href="<?= base_url($form['route']); ?>">
                    <i class="<?= $form['icon'] ?>"></i><span><?= $form['deskripsi'] ?></span>
                </a>
                <?php
            }
        }
        ?>

        <!-- <?php if (session()->get('level') == 1): ?>
            <a class="nav-button" href="<?= base_url('/log-activity'); ?>">
                <i class="fas fa-history"></i><span>Activity Logs</span>
            </a>
        <?php endif; ?>
        
        <a class="nav-button" href="<?= base_url('/my-logs'); ?>">
            <i class="fas fa-user-clock"></i><span>My Logs</span>
        </a> -->

        <a class="nav-button text-danger" href="<?= base_url('/logout'); ?>">
            <i class="bi bi-box-arrow-right"></i><span>Logout</span>
        </a>

        <div id="nav-content-highlight"></div>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        document.getElementById('nav-toggle').checked = true; // Collapse by default
    });
</script>