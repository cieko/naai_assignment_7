<section aria-labelledby="subject-analytics-heading">

    <h2 id="subject-analytics-heading">
        Subject-wise Analytics
    </h2>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>Subject</th>
                    <th>Students</th>
                    <th>Average Marks</th>
                    <th>Average Attendance</th>
                </tr>

            </thead>

            <tbody>

                <?php while (
                    $row = mysqli_fetch_assoc(
                        $subjectAnalytics
                    )
                ) : ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars(
                                $row['subject_name']
                            ) ?>
                        </td>

                        <td>
                            <?= (int)
                            $row['total_students'] ?>
                        </td>

                        <td>
                            <?= $row['average_marks'] ?>
                        </td>

                        <td>
                            <?= $row['average_attendance'] ?>%
                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</section>