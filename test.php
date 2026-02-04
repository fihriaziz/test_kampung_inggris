<?php

class Test
{
    function mergeSortArray($a, $b)
    {
        $c = [];

        for ($i = 0; $i < count($a); $i++) {
            $c[count($c)] = $a[$i];
        }

        for ($i = 0; $i < count($b); $i++) {
            $c[count($c)] = $b[$i];
        }

        $n = count($c);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($c[$j] > $c[$j + 1]) {
                    $temp = $c[$j];
                    $c[$j] = $c[$j + 1];
                    $c[$j + 1] = $temp;
                }
            }
        }

        return $c;
    }

    function getMissingData($arr)
    {
        $missing = [];

        for ($i = 0; $i < count($arr) - 1; $i++) {
            $current = $arr[$i];
            $next = $arr[$i + 1];

            if ($next > $current + 1) {
                for ($x = $current + 1; $x < $next; $x++) {
                    $missing[count($missing)] = $x;
                }
            }
        }

        return $missing;
    }

    function insertMissingData($arr, $missingData)
    {
        $final = [];

        for ($i = 0; $i < count($arr); $i++) {
            $final[count($final)] = $arr[$i];
        }

        for ($i = 0; $i < count($missingData); $i++) {
            $final[count($final)] = $missingData[$i];
        }

        $n = count($final);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($final[$j] > $final[$j + 1]) {
                    $temp = $final[$j];
                    $final[$j] = $final[$j + 1];
                    $final[$j + 1] = $temp;
                }
            }
        }

        return $final;
    }

    public function main()
    {
        $a = array(11, 36, 65, 135, 98);

        $b = array();
        $b[0] = 81;
        $b[1] = 23;
        $b[2] = 50;
        $b[3] = 155;

        // Merge + Sort
        $c = $this->mergeSortArray($a, $b);

        //  Cari angka hilang
        $i = $this->getMissingData($c);

        // Insert angka hilang
        $d = $this->insertMissingData($c, $i);

        // Output hasil
        echo "Merge + Sort Result:\n";
        print_r($c);

        echo "\nMissing Data:\n";
        print_r($i);

        echo "\nFinal Result:\n";
        print_r($d);
    }
}

$t = new Test();
$t->main();

?>
