<section aria-labelledby="department-heading">

    <h2 id="department-heading">
        Department-wise Performance
    </h2>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>Department</th>
                    <th>Total Records</th>
                    <th>Average Marks</th>
                </tr>

            </thead>

            <tbody>

                <?php while (
                    $row = mysqli_fetch_assoc(
                        $departmentPerformance
                    )
                ) : ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars(
                                $row['dept_name']
                            ) ?>
                        </td>

                        <td>
                            <?= (int)
                            $row['total_records'] ?>
                        </td>

                        <td>
                            <?= $row['average_marks'] ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</section>