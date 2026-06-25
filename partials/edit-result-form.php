<?php

/** @var array $record */

?>

<section aria-labelledby="edit-result-heading">

    <h2 id="edit-result-heading">
        Update Examination Record
    </h2>

    <form
        method="POST"
        action=""
    >

        <fieldset>

            <legend>
                Student Information
            </legend>

            <p>
                <strong>Student ID:</strong>
                <?= htmlspecialchars(
                    $record['student_id']
                ) ?>
            </p>

            <p>
                <strong>Semester:</strong>
                <?= (int)
                $record['semester'] ?>
            </p>

            <p>
                <strong>Subject:</strong>
                <?= htmlspecialchars(
                    $record['subject_name']
                ) ?>
            </p>

        </fieldset>

        <fieldset>

            <legend>
                Marks Information
            </legend>

            <label for="internal_marks">
                Internal Marks
            </label>

            <input
                type="number"
                id="internal_marks"
                name="internal_marks"
                min="0"
                max="30"
                value="<?= (int)
                $record['internal_marks'] ?>"
                required
            >

            <label for="external_marks">
                External Marks
            </label>

            <input
                type="number"
                id="external_marks"
                name="external_marks"
                min="0"
                max="70"
                value="<?= (int)
                $record['external_marks'] ?>"
                required
            >

            <label for="attendance_perc">
                Attendance Percentage
            </label>

            <input
                type="number"
                id="attendance_perc"
                name="attendance_perc"
                min="0"
                max="100"
                value="<?= (int)
                $record['attendance_perc'] ?>"
                required
            >

        </fieldset>

        <button type="submit">
            Update Result
        </button>

    </form>

</section>