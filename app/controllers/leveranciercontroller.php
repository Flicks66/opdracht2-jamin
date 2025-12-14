<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/leveranciermodel.php';

final class LeverancierController
{
    private LeverancierModel $model;

    public function __construct()
    {
        $this->model = new LeverancierModel();
    }

    // wireframe-01
    public function index(string $base): void
    {
        $leveranciers = $this->model->getoverzicht();
        require __DIR__ . '/../views/leveranciers/index.php';
    }

    // wireframe-02 or wireframe-03
    public function producten(int $leverancierid, string $base): void
    {
        $leverancier = $this->model->getleverancier($leverancierid);
        if (!$leverancier) {
            http_response_code(404);
            echo "leverancier niet gevonden";
            return;
        }

        $producten = $this->model->getproductensbyleverancier($leverancierid);

        if (count($producten) === 0) {
            require __DIR__ . '/../views/leveranciers/geen-producten.php';
            return;
        }

        require __DIR__ . '/../views/leveranciers/producten.php';
    }

    // wireframe-04 (form)
    public function leveringform(int $leverancierid, int $productid, string $base): void
    {
        $leverancier = $this->model->getleverancier($leverancierid);
        $productnaam = $this->model->getproductnaam($productid);

        require __DIR__ . '/../views/leveranciers/levering.php';
    }

    // wireframe-04 (save)
    public function leveringopslaan(int $leverancierid, int $productid, string $base): void
    {
        $aantal = (int)($_POST['aantal'] ?? 0);
        $datum = (string)($_POST['datum_eerstvolgende'] ?? '');

        // simpele validatie (docent-proof)
        if ($aantal < 1 || $datum === '') {
            $message = 'vul een geldig aantal en datum in';
            require __DIR__ . '/../views/leveranciers/melding.php';
            return;
        }

        try {
            $this->model->nieuwelevering($leverancierid, $productid, $aantal, $datum);
            header("location: {$base}/leveranciers/{$leverancierid}/producten");
            exit;
        } catch (Throwable $e) {
            $message = $e->getMessage();
            require __DIR__ . '/../views/leveranciers/melding.php';
        }
    }
}
