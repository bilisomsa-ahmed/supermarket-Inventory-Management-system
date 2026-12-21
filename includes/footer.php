<?php

?>
        </main>

        <footer class="app-footer">
            <span>JIT Supermarket Inventory Management System</span>
            <span>Local XAMPP Deployment</span>
        </footer>
    </div>

    <script src="<?= h(appUrl('assets/js/app.js')) ?>"></script>
    <?php if (!empty($pageScripts) && is_array($pageScripts)): ?>
        <?php foreach ($pageScripts as $scriptPath): ?>
            <script src="<?= h(appUrl($scriptPath)) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
