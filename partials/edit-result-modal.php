<?php

/** @var array $editingRecord */

?>

<div class="modal-backdrop">

    <div class="modal modal-edit-result">

        <div class="modal-header">

            <h3>
                Edit Examination Record
            </h3>

            <a
                href="view-results.php"
                class="modal-close"
                aria-label="Close"
            >
                ×
            </a>

        </div>

        <form
            method="POST"
            action="update-record.php"
        >

            <input
                type="hidden"
                name="id"
                value="<?= (int)
                $editingRecord['id'] ?>"
            >

            <div class="readonly-grid">

                <div class="form-group">

                    <label>
                        Student ID
                    </label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars(
                            $editingRecord['student_id']
                        ) ?>"
                        readonly
                    >

                </div>

                <div class="form-group">

                    <label>
                        Student Name
                    </label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars(
                            $editingRecord['student_name']
                        ) ?>"
                        readonly
                    >

                </div>

            </div>

            <div class="row-40-60">

                <div class="form-group">

                    <label>
                        Department
                    </label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars(
                            $editingRecord['dept_name']
                        ) ?>"
                        readonly
                    >

                </div>

                <div class="form-group">

                    <label>
                        Subject
                    </label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars(
                            $editingRecord['subject_name']
                        ) ?>"
                        readonly
                    >

                </div>

            </div>

            <div class="row-3">

                <div class="form-group">

                    <label>
                        Semester
                    </label>

                    <input
                        type="text"
                        value="<?= (int)
                        $editingRecord['semester'] ?>"
                        readonly
                    >

                </div>

                <div class="form-group">

                    <label>
                        Internal Marks
                        <small>(Out of 30)</small>
                    </label>

                    <input
                        type="number"
                        min="0"
                        max="30"
                        name="internal_marks"
                        value="<?= (int)
                        $editingRecord['internal_marks'] ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>
                        External Marks
                        <small>(Out of 70)</small>
                    </label>

                    <input
                        type="number"
                        min="0"
                        max="70"
                        name="external_marks"
                        value="<?= (int)
                        $editingRecord['external_marks'] ?>"
                        required
                    >

                </div>

            </div>

            <div class="form-group">

                <label>
                    Attendance %
                </label>

                <input
                    type="number"
                    min="0"
                    max="100"
                    name="attendance_perc"
                    value="<?= (int)
                    $editingRecord['attendance_perc'] ?>"
                    required
                >

            </div>

            <div class="modal-actions">

                <a
                    href="view-results.php"
                    class="btn-secondary"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="btn-primary"
                >
                    Update Record
                </button>

            </div>

        </form>

    </div>

</div>