<?php
$filePath = "students.csv";
$data = [];

// Open CSV file
if (($handle = fopen($filePath, "r")) !== false) {
    // Read first row as headers
    $headers = fgetcsv($handle);

    // Read each row and map to headers
    while (($row = fgetcsv($handle)) !== false) {
        $data[] = array_combine($headers, $row);
    }

    fclose($handle);
}

// echo "<pre>";
// print_r($data);
// echo "</pre>";
// die();

$sql_query = "";
$insert_value = [];

if (count($data) > 0) {

    $sql_query = "
        INSERT INTO student_tb(
            fname, 
            lname, 
            seo_url,
            pass,
            program_id,
            email,
            school_id, 
            location, 
            start_date, 
            student_id,
            career_services_advisor,
            date_add) 
        VALUES
    ";

    foreach ($data as $details) {
        $items = [];

        foreach ($details as $key => $value) {
            $safe_value = addslashes(trim($value));

            switch ($key) {
                case 'First':
                    $items[0] = "'" . $safe_value . "'";
                    break;
                case 'Last':
                    $items[1] = "'" . $safe_value . "'";
                    break;
                case 'Seo url':
                    $items[2] = "'" . $safe_value . "'";
                    break;
                case 'Pass':
                    $items[3] = "'" . $safe_value . "'";
                    break;
                case 'Program':
                    $items[4] = "'" . $safe_value . "'";
                    break;
                case 'Email':
                    $items[5] = "'" . $safe_value . "'";
                    break;
                case 'School':
                    $items[6] = "'" . $safe_value . "'";
                    break;
                case 'Campus':
                    $items[7] = "'" . $safe_value . "'";
                    break;
                case 'Start Date':
                     $items[8] = "'" . date('m/Y', strtotime($safe_value)) . "'";
                    break;
                case 'Completion Date':
                    break;
                case 'Student ID':
                    $items[9] = "'" . $safe_value . "'";
                    break;
                case 'CS Advisor':
                    $items[10] = "'" . $safe_value . "'";
                    break;
            }
        }

        
        if (count($items) > 0) {
            $items[11] = "'" . date('Y-m-d') . "'";
            ksort($items); 
            $insert_value[] = "(" . implode(", ", $items) . ")";
        }
        
    }

     if (count($insert_value) > 0) {
        $sql_query .= implode(", ", $insert_value) . ";";
    }
}


echo"<pre>";print_r($sql_query);echo"</pre>";die();

