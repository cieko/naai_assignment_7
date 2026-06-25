<?php

/** @var array $dashboardStats */

?>

<section
    class="dashboard-cards"
    aria-label="Dashboard Statistics"
>

    <article class="card">
        <h2>Total Records</h2>
        <p>
            <?= $dashboardStats['total_records'] ?>
        </p>
    </article>

    <article class="card">
        <h2>Total Pass</h2>
        <p>
            <?= $dashboardStats['total_pass'] ?>
        </p>
    </article>

    <article class="card">
        <h2>Total Fail</h2>
        <p>
            <?= $dashboardStats['total_fail'] ?>
        </p>
    </article>

    <article class="card">
        <h2>Average Marks</h2>
        <p>
            <?= $dashboardStats['average_marks'] ?>
        </p>
    </article>

</section>