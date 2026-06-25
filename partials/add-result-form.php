<section aria-labelledby="add-result-heading">

    <h2 id="add-result-heading">
        Add Examination Result
    </h2>

    <form
        method="POST"
        action="add-result.php"
    >

        <fieldset>

            <legend>
                Student Information
            </legend>

            <label for="student_id">
                Student ID
            </label>

            <input
                type="text"
                id="student_id"
                name="student_id"
                required
            >

            <label for="student_name">
                Student Name
            </label>

            <input
                type="text"
                id="student_name"
                name="student_name"
                required
            >

            <label for="department">
                Department
            </label>

            <input
                type="text"
                id="department"
                name="department"
                required
            >

        </fieldset>

        <fieldset>

            <legend>
                Examination Details
            </legend>

            <label for="semester">
                Semester
            </label>

            <input
                type="number"
                id="semester"
                name="semester"
                min="1"
                max="8"
                required
            >

            <label for="subject_name">
                Subject Name
            </label>

            <input
                type="text"
                id="subject_name"
                name="subject_name"
                required
            >

            <label for="internal_marks">
                Internal Marks
            </label>

            <input
                type="number"
                id="internal_marks"
                name="internal_marks"
                min="0"
                max="30"
                required
            >

            <label for="external_marks">
                External Marks
            </label>

            <input
                type="number"
                id="external_marks"
                name="external_marks"
                min="0"
                max="70"
                required
            >

            <label for="attendance_perc">
                Attendance Percentage
            </label>

            <input
                type="number"
                id="attendance_perc"
                name="attendance_perc"
                min="0"
                max="100"
                required
            >

        </fieldset>

        <button type="submit">
            Save Result
        </button>

    </form>

</section>