<?php

/** @var mysqli_result $atRiskResult */

?>

<section aria-labelledby="risk-heading">

    <h2 id="risk-heading">
        At-Risk Students
    </h2>

    <div class="table-wrapper">

        <table>

            <caption>
                Students requiring academic attention
            </caption>

            <thead>
                <tr>
                    <th scope="col">Student ID</th>
                    <th scope="col">Student Name</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Total Marks</th>
                    <th scope="col">Attendance %</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $hasRows = false;

                while (
                    $risk = mysqli_fetch_assoc(
                        $atRiskResult
                    )
                ) :
                    $hasRows = true;
                ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars(
                                $risk['student_id']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $risk['student_name']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $risk['subject_name']
                            ) ?>
                        </td>

                        <td>
                            <?= (int) $risk['total_marks'] ?>
                        </td>

                        <td>
                            <?= (int) $risk['attendance_perc'] ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

                <?php if (!$hasRows) : ?>

                    <tr>
                        <td colspan="5">
                            No at-risk students found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>