<?php
 
class ListView
{
    public static function selectForm(array $years, ?string $selectedYear, array $classes): void
    {
        $yearOptions = "<option value=''>Válassz évet ! </option>";
        foreach ($years as $y)
        {
            $year = $y['year'];
            $sel = ($selectedYear == $year) ? "selected" : "";
            $yearOptions .= "<option value='{$year}' {$sel}>{$year}</option>";
        }
 
        $classSection = "";
        if ($selectedYear) {
            if (!empty($classes))
            {
                $classOptions = "<option value=''>Válassz osztályt ! </option>";
                foreach ($classes as $c)
                {
                    $id = $c['id'];
                    $label = $c['grade'] . $c['letter'];
                    $classOptions .= "<option value='{$id}'>{$label}</option>";
                }
 
                $classSection = <<<HTML
                    <label>Osztály:</label><br>
                    <select name="class_id">{$classOptions}</select><br><br>
                HTML;
            }
            else $classSection = "<p>Ebben az évben nincsenek osztályok. :c</p>";
        }
 
        echo <<<HTML
            <h1>Listák</h1>
 
            <form method="get" action="index.php">
                <input type="hidden" name="view" value="lists">
 
                <label>Tanév:</label><br>
                <select name="year" onchange="this.form.submit()">{$yearOptions}</select><br><br>
                {$classSection}
                <button type="submit">Megjelenítés</button>
            </form>
        HTML;
    }
 
    public static function classDetail(array $years, string $selectedYear, array $classes, array $selectedClass, array $students, array $classAverages, array $subjects): void
    {
        $yearOptions = "<option value=''>Válassz évet !</option>";
        foreach ($years as $y)
        {
            $year = $y['year'];
            $sel = ($selectedYear == $year) ? "selected" : "";
            $yearOptions .= "<option value='{$year}' {$sel}>{$year}</option>";
        }
 
        $classOptions = "<option value=''>Válassz osztályt ! </option>";
        foreach ($classes as $c)
        {
            $id = $c['id'];
            $label = $c['grade'] . $c['letter'];
            $sel = ($id == $selectedClass['id']) ? "selected" : "";
            $classOptions .= "<option value='{$id}' {$sel}>{$label}</option>";
        }
 
        if (!empty($classAverages))
        {
            $sum = 0;
            foreach ($classAverages as $a)
            {
                $sum += $a['avg_mark'];
            }
            $totalAvg = round($sum / count($classAverages), 2);
        }
        else $totalAvg = "Nincs adat";
 
        $subjectRows = "";
        foreach ($classAverages as $avg)
        {
            $subject = $avg['subject_name'];
            $mark = $avg['avg_mark'];
            $subjectRows .= "<tr><td>{$subject}</td><td>{$mark}</td></tr>";
        }
 
        $studentRows = "";
        foreach ($students as $s)
        {
            $id = $s['id'];
            $name = $s['name'];
            $birth = $s['birth_date'];
            $avg = $s['overall_avg'] ?? "Nincs adat";
 
            $studentRows .= <<<HTML
                <tr>
                    <td>{$name}</td>
                    <td>{$birth}</td>
                    <td>{$avg}</td>
                    <td><a href="index.php?view=lists-student&student_id={$id}">Részletek</a></td>
                </tr>
            HTML;
        }
 
        $grade = $selectedClass['grade'];
        $letter = $selectedClass['letter'];
        $year = $selectedClass['year'];
 
        echo <<<HTML
            <h1>Listák</h1>
 
            <form method="get" action="index.php">
                <input type="hidden" name="view" value="lists">
 
                <label>Tanév:</label><br>
                <select name="year" onchange="this.form.submit()">{$yearOptions}</select><br><br>
 
                <label>Osztály:</label><br>
                <select name="class_id">{$classOptions}</select><br><br>
 
                <button type="submit">Megjelenítés</button>
            </form>
 
            <hr>
 
            <h2>{$year}/{$grade}{$letter} osztály</h2>
 
            <h3>Osztály tanulmányi átlaga: {$totalAvg}</h3>
 
            <h3>Tantárgyi átlagok</h3>
            <table border="1" cellpadding="5">
                <tr><th>Tantárgy</th><th>Átlag</th></tr>{$subjectRows}
            </table>
 
            <h3>Tanulók listája</h3>
            <table border="1" cellpadding="5">
                <tr><th>Név</th><th>Születési idő</th><th>Átlag</th><th>Részletek</th></tr>{$studentRows}
            </table>
        HTML;
    }
 
    public static function studentDetail(array $student, array $subjectAverages, float|null $overallAverage, array $subjects): void
    {
 
        $name = $student['name'];
        $birth = $student['birth_date'];
        $grade = $student['grade'];
        $letter = $student['letter'];
        $year = $student['year'];
        $overall = $overallAverage ?? "Nincs adat";
 
        $rows = "";
        foreach ($subjectAverages as $avg)
        {
            $subject = $avg['subject_name'];
            $mark = $avg['avg_mark'];
            $rows .= "<tr><td>{$subject}</td><td>{$mark}</td></tr>";
        }
 
        echo <<<HTML
            <h1>Tanuló részletei</h1>
 
            <table border="1" cellpadding="5">
                <tr><th>Név</th><td>{$name}</td></tr>
                <tr><th>Születési idő</th><td>{$birth}</td></tr>
                <tr><th>Osztály</th><td>{$year}/{$grade}{$letter}</td></tr>
                <tr><th>Tanulmányi átlag</th><td>{$overall}</td></tr>
            </table>
 
            <h2>Tantárgyi átlagok</h2>
            <table border="1" cellpadding="5">
                <tr><th>Tantárgy</th><th>Átlag</th></tr>{$rows}
            </table>
 
            <p><a href="javascript:history.back()">Visszaaa---></a></p>
        HTML;
    }
}