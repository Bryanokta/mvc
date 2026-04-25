<?php
class CalculatorController
{
    public function index()
    {
        $hasil = null;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operasi = $_POST['operasi'];

            $model = new CalculatorModel();
            $hasil = $model->hitung($angka1, $angka2, $operasi);
        }

        require_once 'views/calculator.php';
    }
}
