<?php
namespace App\Repository;

use Doctrine\DBAL\Connection;

// Repositório com SQL inseguro e sem tratamento de erros
class OrderRepository
{
    public function __construct(private Connection $conn) {}

    public function save(string $customer, array $items, float $total): void
    {
        // SQL concatenado: risco de injection (didático)
        $sql = "INSERT INTO orders (customer, total) VALUES ('".$customer."', ".$total.")";
        $this->conn->executeStatement($sql);
        // ignora itens e integridade referencial
    }
}
