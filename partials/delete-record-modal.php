<?php

/** @var array $deletingRecord */

?>

<div class="modal-backdrop">

    <div class="modal modal-delete">

        <div class="modal-header">

            <h3>
                Delete Record
            </h3>

            <a
                href="view-results.php"
                class="modal-close"
            >
                ×
            </a>

        </div>

        <div class="delete-content">

            <p>
                Are you sure you want to delete this
                examination record?
            </p>

            <div class="delete-summary">

                <p>
                    <strong>
                        Student:
                    </strong>

                    <?= htmlspecialchars(
                        $deletingRecord['student_name']
                    ) ?>
                </p>

                <p>
                    <strong>
                        Subject:
                    </strong>

                    <?= htmlspecialchars(
                        $deletingRecord['subject_name']
                    ) ?>
                </p>

                <p>
                    <strong>
                        Semester:
                    </strong>

                    <?= (int)
                    $deletingRecord['semester'] ?>
                </p>

            </div>

            <form
                method="POST"
                action="delete-record.php"
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int)
                    $deletingRecord['id'] ?>"
                >

                <div class="modal-actions">

                    <a
                        href="view-results.php"
                        class="btn-secondary"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn-danger"
                    >
                        Delete Record
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>