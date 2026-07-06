<?php

namespace App\Http\Controllers;

use App\Services\InMemoryStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function __construct(private readonly InMemoryStore $store)
    {
    }

    public function indexArticles(): JsonResponse
    {
        return response()->json(['data' => $this->store->allArticles()], 200);
    }

    public function showArticle(int $id): JsonResponse
    {
        $article = $this->store->findArticle($id);

        if (!$article) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        return response()->json(['data' => $article], 200);
    }

    public function storeArticle(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cost' => ['required', 'numeric'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $article = $this->store->createArticle($data);

        return response()->json(['data' => $article], 201);
    }

    public function updateArticle(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'cost' => ['sometimes', 'numeric'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ]);

        $article = $this->store->updateArticle($id, $data);

        if (!$article) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        return response()->json(['data' => $article], 200);
    }

    public function destroyArticle(int $id): JsonResponse
    {
        $deleted = $this->store->deleteArticle($id);

        if (!$deleted) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        return response()->json(['message' => 'Article deleted'], 200);
    }

    public function indexUsers(): JsonResponse
    {
        return response()->json(['data' => $this->store->allUsers()], 200);
    }

    public function showUser(int $id): JsonResponse
    {
        $user = $this->store->findUser($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json(['data' => $user], 200);
    }

    public function storeUser(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['sometimes', 'string', 'max:50'],
        ]);

        $user = $this->store->createUser($data);

        return response()->json(['data' => $user], 201);
    }

    public function updateUser(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email'],
            'password' => ['sometimes', 'string', 'min:6'],
            'role' => ['sometimes', 'string', 'max:50'],
        ]);

        $user = $this->store->updateUser($id, $data);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json(['data' => $user], 200);
    }

    public function destroyUser(int $id): JsonResponse
    {
        $deleted = $this->store->deleteUser($id);

        if (!$deleted) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json(['message' => 'User deleted'], 200);
    }

    public function indexCarts(): JsonResponse
    {
        return response()->json(['data' => $this->store->allCarts()], 200);
    }

    public function showCart(int $id): JsonResponse
    {
        $cart = $this->store->findCart($id);

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        return response()->json(['data' => $cart], 200);
    }

    public function storeCart(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer'],
            'status' => ['sometimes', 'string', 'max:50'],
        ]);

        $cart = $this->store->createCart($data);

        return response()->json(['data' => $cart], 201);
    }

    public function updateCart(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', 'string', 'max:50'],
            'total_cost' => ['sometimes', 'numeric'],
        ]);

        $cart = $this->store->updateCart($id, $data);

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        return response()->json(['data' => $cart], 200);
    }

    public function destroyCart(int $id): JsonResponse
    {
        $deleted = $this->store->deleteCart($id);

        if (!$deleted) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        return response()->json(['message' => 'Cart deleted'], 200);
    }

    public function indexCartItems(): JsonResponse
    {
        return response()->json(['data' => $this->store->allCartItems()], 200);
    }

    public function showCartItem(int $id): JsonResponse
    {
        $item = $this->store->findCartItem($id);

        if (!$item) {
            return response()->json(['message' => 'CartItem not found'], 404);
        }

        return response()->json(['data' => $item], 200);
    }

    public function storeCartItem(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cart_id' => ['required', 'integer'],
            'article_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric'],
        ]);

        $item = $this->store->createCartItem($data);

        return response()->json(['data' => $item], 201);
    }

    public function updateCartItem(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'price' => ['sometimes', 'numeric'],
        ]);

        $item = $this->store->updateCartItem($id, $data);

        if (!$item) {
            return response()->json(['message' => 'CartItem not found'], 404);
        }

        return response()->json(['data' => $item], 200);
    }

    public function destroyCartItem(int $id): JsonResponse
    {
        $deleted = $this->store->deleteCartItem($id);

        if (!$deleted) {
            return response()->json(['message' => 'CartItem not found'], 404);
        }

        return response()->json(['message' => 'CartItem deleted'], 200);
    }
}
