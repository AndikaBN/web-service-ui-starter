<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_all_customer_and_admin_ui_pages_render_without_database(): void
    {
        DB::listen(function ($query): void {
            $this->fail('Starter UI tidak boleh menjalankan query database: '.$query->sql);
        });

        $pages = [
            '/' => 'Belanja kebutuhan harian lebih praktis.',
            '/products' => 'Semua produk',
            '/products?category=elektronik' => 'Elektronik',
            '/products?q=Tumbler' => 'Tumbler Stainless',
            '/products/tumbler-stainless' => 'Tumbler Stainless',
            '/products/botol-lari' => 'Stok sedang habis',
            '/login' => 'Masuk ke akun',
            '/register' => 'Buat akun baru',
            '/cart' => 'Keranjang belanja',
            '/orders' => 'Pesanan saya',
            '/orders/TN261202094012K8P2M' => 'Pembayaran diterima',
            '/orders/TN261202101544R3V9Q' => 'Bayar sekarang',
            '/admin' => 'Dashboard toko',
            '/admin/orders' => 'Pesanan masuk',
            '/admin/orders?status=pending' => 'TN261202101544R3V9Q',
            '/admin/products' => 'Produk katalog',
            '/admin/products?q=Headphone' => 'Headphone Studio',
            '/admin/products/create' => 'Tambah produk baru',
            '/admin/products/1/edit' => 'Edit produk',
            '/admin/categories' => 'Kategori produk',
            '/admin/categories/create' => 'Tambah kategori baru',
            '/admin/categories/1/edit' => 'Edit kategori',
        ];

        foreach ($pages as $uri => $expectedText) {
            $this->get($uri)
                ->assertOk()
                ->assertSeeText($expectedText)
                ->assertDontSeeText('Demo Midtrans')
                ->assertDontSeeText('Mode Demo UI');
        }
    }

    public function test_form_actions_redirect_cleanly_with_flash_messages(): void
    {
        $this->post('/login', ['email' => 'raka@gmail.com', 'password' => 'password'])
            ->assertRedirect('/')
            ->assertSessionHas('success');

        $this->post('/cart/tumbler-stainless', ['quantity' => 1])
            ->assertRedirect('/cart')
            ->assertSessionHas('success');

        $this->post('/checkout', ['name' => 'Raka'])
            ->assertRedirect('/orders/TN261202101544R3V9Q')
            ->assertSessionHas('success');

        $this->post('/admin/categories', ['name' => 'Buku'])
            ->assertRedirect('/admin/categories')
            ->assertSessionHas('success');

        $this->post('/admin/products', ['name' => 'Buku Catatan'])
            ->assertRedirect('/admin/products')
            ->assertSessionHas('success');
    }
}
