<section aria-labelledby="semester-heading">

    <h2 id="semester-heading">
        Semester Comparison
    </h2>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>Semester</th>
                    <th>Total Records</th>
                    <th>Average Marks</th>
                    <th>Average Attendance</th>
                </tr>

            </thead>

            <tbody>

                <?php while (
                    $row = mysqli_fetch_assoc(
                        $semesterComparison
                    )
                ) : ?>

                    <tr>

                        <td>
                            <?= (int)
                            $row['semester'] ?>
                        </td>

                        <td>
                            <?= (int)
                            $row['total_records'] ?>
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