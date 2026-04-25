<?php
class CalculatorModel
{
    public function hitung($angka1, $angka2, $operasi)
    {
        switch ($operasi) {
            case 'tambah':
                return $angka1 + $angka2;
            case 'kurang':
                return $angka1 - $angka2;
            case 'kali':
                return $angka1 * $angka2;
            case 'bagi':
                if ($angka2 == 0) {
                    return "Error: Tidak bisa dibagi 0";
                }
                return $angka1 / $angka2;
            default:
                return 0;
        }
    }
}
