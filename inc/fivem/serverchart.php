<?php
	require($_SERVER['DOCUMENT_ROOT'] . '/inc/db.php');

    $UPDATE_INTERVAL = 60; //Ennyi időnként frissíti (másodperc)
    $DATA_COUNT = 20; //Utolsó ennyi adatot kéri be

    $query = $databases['ucp']->prepare('SELECT * FROM serverchart ORDER BY thistime DESC LIMIT ' . $DATA_COUNT);
    $query->execute();

    $rowCount = $query->rowCount();
    $result = $query->fetchAll();

    function sorting($a, $b) {
        return $a['thistime'] > $b['thistime'];
    }
    usort($result, 'sorting');

    if (!empty($result[$rowCount - 1])) {
        $last = $result[$rowCount - 1];
        $thistime = time();
        if ($last && $last['thistime'] + $UPDATE_INTERVAL < $thistime) {
            require($_SERVER['DOCUMENT_ROOT'] . '/inc/config.php');

            $file = file_get_contents($LOCALSERVER . "players.json");
            if (isset($file)) {
                $players = json_decode($file, true);
                if (isset($players) && gettype($players) == 'array') {
                    $playerCount = count($players);
                    if (isset($players) && isset($playerCount)) {
                        $stmt = $databases['ucp']->prepare('INSERT INTO serverchart SET thistime=:thistime, playercount=:playercount ON DUPLICATE KEY UPDATE thistime=:thistime2');
                        $stmt->execute([
                            ':thistime' => $thistime,
                            ':playercount' => $playerCount,
                            ':thistime2' => $thistime
                        ]);
                        $stmt = null;

                        $result[$rowCount] = [ 'thistime' => $thistime, 'playercount' => $playerCount ];
                    }
                }
            }
        }
    }

    return json_encode($result);
?>


