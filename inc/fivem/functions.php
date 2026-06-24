<?php
if (isset($_GET["func"])) {
    require($_SERVER['DOCUMENT_ROOT'] . '/inc/db.php');
    $response = array( "ok" => false );

    switch($_GET["func"]) {
        case "jobs":            
            $stmt = $databases['fivem']->prepare('SELECT * FROM jobs');
            $stmt->execute();
            $jobs = $stmt->fetchAll();

            $stmt = $databases['fivem']->prepare('SELECT * FROM job_grades');
            $stmt->execute();
            $job_grades = $stmt->fetchAll();


            foreach ($jobs as $key => $value) {
                $stmt = $databases['fivem']->prepare('SELECT * FROM job_grades WHERE job_name=:job_name ORDER BY grade');
                $stmt->execute([
                    ":job_name" => $value["name"]
                ]);
                $grades = $stmt->fetchAll();

                $jobs[$key] = array(
                    "jobdata" => $value,
                    "grades" => $grades
                );
                // unset($jobs[$key]);
            }

            $response["ok"] = true;
            $response["data"] = $jobs;
            break;
    }

    echo(json_encode($response));
}
?>