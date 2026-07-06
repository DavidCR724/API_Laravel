<?php

namespace App\Services;

class InMemoryStore
{
    private array $users = [];
    private array $articles = [];
    private array $carts = [];
    private array $cartItems = [];
    private int $userId = 1;
    private int $articleId = 1;
    private int $cartId = 1;
    private int $cartItemId = 1;

    public function __construct()
    {
        $this->seedArticles();
        $this->seedUsers();
    }

    public function allArticles(): array
    {
        return array_values($this->articles);
    }

    public function findArticle(int $id): ?array
    {
        return $this->articles[$id] ?? null;
    }

    public function createArticle(array $data): array
    {
        $article = [
            'id' => $this->articleId++,
            'name' => $data['name'],
            'description' => $data['description'],
            'cost' => (float) $data['cost'],
            'stock' => (int) $data['stock'],
        ];

        $this->articles[$article['id']] = $article;

        return $article;
    }

    public function updateArticle(int $id, array $data): ?array
    {
        if (!isset($this->articles[$id])) {
            return null;
        }

        $this->articles[$id]['name'] = $data['name'] ?? $this->articles[$id]['name'];
        $this->articles[$id]['description'] = $data['description'] ?? $this->articles[$id]['description'];
        $this->articles[$id]['cost'] = isset($data['cost']) ? (float) $data['cost'] : $this->articles[$id]['cost'];
        $this->articles[$id]['stock'] = isset($data['stock']) ? (int) $data['stock'] : $this->articles[$id]['stock'];

        return $this->articles[$id];
    }

    public function deleteArticle(int $id): bool
    {
        if (!isset($this->articles[$id])) {
            return false;
        }

        unset($this->articles[$id]);

        return true;
    }

    public function allUsers(): array
    {
        return array_values($this->users);
    }

    public function findUser(int $id): ?array
    {
        return $this->users[$id] ?? null;
    }

    public function createUser(array $data): array
    {
        $user = [
            'id' => $this->userId++,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'] ?? 'guest',
        ];

        $this->users[$user['id']] = $user;

        return $user;
    }

    public function updateUser(int $id, array $data): ?array
    {
        if (!isset($this->users[$id])) {
            return null;
        }

        $this->users[$id]['name'] = $data['name'] ?? $this->users[$id]['name'];
        $this->users[$id]['email'] = $data['email'] ?? $this->users[$id]['email'];
        $this->users[$id]['password'] = $data['password'] ?? $this->users[$id]['password'];
        $this->users[$id]['role'] = $data['role'] ?? $this->users[$id]['role'];

        return $this->users[$id];
    }

    public function deleteUser(int $id): bool
    {
        if (!isset($this->users[$id])) {
            return false;
        }

        unset($this->users[$id]);

        return true;
    }

    public function allCarts(): array
    {
        return array_values($this->carts);
    }

    public function findCart(int $id): ?array
    {
        return $this->carts[$id] ?? null;
    }

    public function createCart(array $data): array
    {
        $cart = [
            'id' => $this->cartId++,
            'user_id' => $data['user_id'],
            'total_cost' => 0.0,
            'status' => $data['status'] ?? 'active',
        ];

        $this->carts[$cart['id']] = $cart;

        return $cart;
    }

    public function updateCart(int $id, array $data): ?array
    {
        if (!isset($this->carts[$id])) {
            return null;
        }

        $this->carts[$id]['status'] = $data['status'] ?? $this->carts[$id]['status'];
        $this->carts[$id]['total_cost'] = isset($data['total_cost']) ? (float) $data['total_cost'] : $this->carts[$id]['total_cost'];

        return $this->carts[$id];
    }

    public function deleteCart(int $id): bool
    {
        if (!isset($this->carts[$id])) {
            return false;
        }

        unset($this->carts[$id]);

        return true;
    }

    public function allCartItems(): array
    {
        return array_values($this->cartItems);
    }

    public function findCartItem(int $id): ?array
    {
        return $this->cartItems[$id] ?? null;
    }

    public function createCartItem(array $data): array
    {
        $item = [
            'id' => $this->cartItemId++,
            'cart_id' => $data['cart_id'],
            'article_id' => $data['article_id'],
            'quantity' => (int) $data['quantity'],
            'price' => (float) $data['price'],
        ];

        $this->cartItems[$item['id']] = $item;

        return $item;
    }

    public function updateCartItem(int $id, array $data): ?array
    {
        if (!isset($this->cartItems[$id])) {
            return null;
        }

        $this->cartItems[$id]['quantity'] = isset($data['quantity']) ? (int) $data['quantity'] : $this->cartItems[$id]['quantity'];
        $this->cartItems[$id]['price'] = isset($data['price']) ? (float) $data['price'] : $this->cartItems[$id]['price'];

        return $this->cartItems[$id];
    }

    public function deleteCartItem(int $id): bool
    {
        if (!isset($this->cartItems[$id])) {
            return false;
        }

        unset($this->cartItems[$id]);

        return true;
    }

    private function seedArticles(): void
    {
        $this->articles = [
            1 => [
                'id' => 1,
                'name' => 'Laptop Gamer',
                'description' => 'Portátil para gaming',
                'cost' => 1299.99,
                'stock' => 15,
            ],
            2 => [
                'id' => 2,
                'name' => 'Teclado Mecánico',
                'description' => 'Teclado RGB',
                'cost' => 89.99,
                'stock' => 30,
            ],
        ];
        $this->articleId = 3;
    }

    private function seedUsers(): void
    {
        $this->users = [
            1 => [
                'id' => 1,
                'name' => 'Admin Demo',
                'email' => 'admin@example.com',
                'password' => 'secret',
                'role' => 'admin',
            ],
            2 => [
                'id' => 2,
                'name' => 'Usuario Demo',
                'email' => 'user@example.com',
                'password' => 'secret',
                'role' => 'user',
            ],
        ];
        $this->userId = 3;
    }
}
