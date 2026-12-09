<?php
namespace App\Repositories;
use App\Models\Order;

class EloquentOrderRepository implements OrderRepositoryInterface {
    public function create(array $data): Order {
        return Order::create($data);
    }
}
