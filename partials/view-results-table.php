<?php

/** @var array $records */

?>

<section aria-labelledby="view-results-heading">

    <h2 id="view-results-heading">
        Examination Results
    </h2>

    <div class="table-wrapper">

        <table>

            <caption>
                Detailed examination records
            </caption>

            <thead>

                <tr>

                    <th scope="col">
                        Student ID
                    </th>

                    <th scope="col">
                        Student Name
                    </th>

                    <th scope="col">
                        Department
                    </th>

                    <th scope="col">
                        Semester
                    </th>

                    <th scope="col">
                        Subject
                    </th>

                    <th scope="col">
                        Internal
                    </th>

                    <th scope="col">
                        External
                    </th>

                    <th scope="col">
                        Attendance %
                    </th>

                    <th scope="col">
                        Total
                    </th>

                    <th scope="col">
                        Grade
                    </th>

                    <th scope="col">
                        Status
                    </th>

                    <th scope="col">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody>

                <?php if (empty($records)) : ?>

                    <tr>

                        <td colspan="12">
                            No records found.
                        </td>

                    </tr>

                <?php else : ?>

                    <?php foreach ($records as $record) : ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $record['student_id']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $record['student_name']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $record['dept_name']
                                ) ?>
                            </td>

                            <td>
                                <?= (int)
                                $record['semester'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $record['subject_name']
                                ) ?>
                            </td>

                            <td>
                                <?= (int)
                                $record['internal_marks'] ?>
                            </td>

                            <td>
                                <?= (int)
                                $record['external_marks'] ?>
                            </td>

                            <td>
                                <?= (int)
                                $record['attendance_perc'] ?>
                            </td>

                            <td>
                                <?= (int)
                                $record['total_marks'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $record['grade']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $record['result_status']
                                ) ?>
                            </td>

                            <td>

                                <a
                                    href="?edit=<?= (int) $record['id'] ?>">
                                    Edit
                                </a>

                                <a
                                    href="?delete=<?= (int) $record['id'] ?>"
                                    class="delete-link"
                                    >
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>