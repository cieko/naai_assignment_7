<?php

/** @var mysqli_result $topperResult */

?>

<section aria-labelledby="topper-heading">

    <h2 id="topper-heading">
        Topper Leaderboard
    </h2>

    <div class="table-wrapper">

        <table>

            <caption>
                Top performing students
            </caption>

            <thead>
                <tr>
                    <th scope="col">Rank</th>
                    <th scope="col">Student ID</th>
                    <th scope="col">Student Name</th>
                    <th scope="col">Average Marks</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $rank = 1;
                $hasRows = false;

                while (
                    $topper = mysqli_fetch_assoc(
                        $topperResult
                    )
                ) :
                    $hasRows = true;
                ?>

                    <tr>

                        <td>
                            <?= $rank++ ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $topper['student_id']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $topper['student_name']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $topper['average_marks']
                            ) ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

                <?php if (!$hasRows) : ?>

                    <tr>
                        <td colspan="4">
                            No leaderboard data available.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>