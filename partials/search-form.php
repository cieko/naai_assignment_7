<?php

/** @var string $search */

?>

<section>

    <h2>
        Search Student
    </h2>

    <form
        method="GET"
        action="view-results.php"
        class="search-form"
    >

        <label for="search">
            Student Name / ID / Department
        </label>

        <input
            type="text"
            id="search"
            name="search"
            value="<?= htmlspecialchars($search) ?>"
        >

        <button type="submit">
            Search
        </button>

    </form>

</section>