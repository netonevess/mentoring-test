<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Service\OrderService;

// Controller com problemas: mistura responsabilidades e valida mal a entrada
class OrderController extends AbstractController
{
    public function checkout(Request $request, OrderService $service): Response
    {
        // mistura GET e POST sem critério, sem validação adequada
        $payload = $request->getContent();
        $data = json_decode($payload, true);
        if (!$data) { // silenciosamente assume defaults
            $data = [
                'customer' => $request->query->get('c', 'Anonymous'),
                'items' => [
                    ['price' => (float) $request->query->get('p', 10), 'qty' => (int) $request->query->get('q', 1)],
                ],
                'coupon' => $request->query->get('coupon')
            ];
        }

        // nenhuma verificação de campos obrigatórios
        $service->process($data);

        // resposta genérica sem status apropriado / sem JSON
        return new Response("ok");
    }
}
