<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

final class LeverancierModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->pdo();
    }

    public function getoverzicht(): array
    {
        $stmt = $this->pdo->query("call spLeveranciersOverzicht()");
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();
        return $rows;
    }

    public function getleverancier(int $id): ?array
    {
        $stmt = $this->pdo->prepare("select * from Leverancier where Id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getproductensbyleverancier(int $leverancierid): array
    {
        $stmt = $this->pdo->prepare("call spGeleverdeProductenByLeverancier(?)");
        $stmt->execute([$leverancierid]);
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();
        return $rows;
    }

    public function nieuwelevering(int $leverancierid, int $productid, int $aantal, string $datum): void
    {
        $stmt = $this->pdo->prepare("call spNieuweLevering(?,?,?,?)");
        $stmt->execute([$leverancierid, $productid, $aantal, $datum]);
        $stmt->closeCursor();
    }

    public function getproductnaam(int $productid): ?string
    {
        $stmt = $this->pdo->prepare("select Naam from Product where Id = ?");
        $stmt->execute([$productid]);
        $row = $stmt->fetch();
        return $row ? (string)$row['Naam'] : null;
    }
}
