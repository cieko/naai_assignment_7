<?php if (!empty($_SESSION['flash'])) : ?>

<section
    class="flash-message <?= htmlspecialchars($_SESSION['flash']['type']) ?>"
    aria-live="polite"
    role="status"
>

    <?= htmlspecialchars($_SESSION['flash']['message']) ?>

</section>

<?php unset($_SESSION['flash']); ?>

<?php endif; ?>