<?php

/** @var array $records */

?>

<section aria-labelledby="results-heading">

    <h2 id="results-heading">
        Recent Examination Records
    </h2>

    <div class="table-wrapper">

        <table>

            <caption>
                Recent examination records
            </caption>

            <thead>
                <tr>
                    <th scope="col">Student</th>
                    <th scope="col">Department</th>
                    <th scope="col">Semester</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Total</th>
                    <th scope="col">Grade</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($records)) : ?>

                    <tr>
                        <td colspan="8">
                            No records found.
                        </td>
                    </tr>

                <?php else : ?>

                    <?php foreach ($records as $record) : ?>

                        <tr>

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
                                <?= (int) $record['semester'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $record['subject_name']
                                ) ?>
                            </td>

                            <td>
                                <?= (int) $record['total_marks'] ?>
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

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>