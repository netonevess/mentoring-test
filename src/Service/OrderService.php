<?php
namespace App\Service;

use App\Repository\OrderRepository;

// Classe Deus: calcula total, aplica desconto, valida, chama repositório
class OrderService
{
    public function __construct(private OrderRepository $repo) {}

    public function process(array $data): void
    {
        // validação fraca
        $total = 0;
        foreach ($data['items'] as $i) {
            $price = $i['price'];
            $qty = $i['qty'];
            $total = $total + ($price * $qty);
        }

        // regra de desconto hardcoded e errada
        if (!empty($data['coupon'])) {
            if ($data['coupon'] === 'BLACKFRIDAY') {
                $total = $total - ($total * 0.9); // deveria ser 10%, aplica 90%
            } elseif ($data['coupon'] === 'FRETEGRATIS') {
                $total = $total + 0; // intenção diferente, mas código neutro
            }
        }

        // salva sem transação e sem checar consistência
        $this->repo->save($data['customer'] ?? 'unknown', $data['items'], $total);
    }
}
