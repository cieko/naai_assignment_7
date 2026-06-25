<section aria-labelledby="prediction-heading">

    <h2 id="prediction-heading">
        Predicted Fail / Risk Students
    </h2>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Subject</th>
                    <th>Total Marks</th>
                    <th>Attendance</th>
                </tr>

            </thead>

            <tbody>

                <?php while (
                    $row = mysqli_fetch_assoc(
                        $predictedFailStudents
                    )
                ) : ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars(
                                $row['student_id']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row['student_name']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row['subject_name']
                            ) ?>
                        </td>

                        <td>
                            <?= (int)
                            $row['total_marks'] ?>
                        </td>

                        <td>
                            <?= (int)
                            $row['attendance_perc'] ?>%
                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</section>