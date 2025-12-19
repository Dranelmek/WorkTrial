<?php

use Inertia\Testing\AssertableInertia as Assert;

function populateDB () {
    \App\Models\Manufacturer::factory()->count(5)->create();
    \App\Models\Material::factory()->count(3)->create();
    \App\Models\Product::factory()->count(10)->create();
};

describe('tests for /products', function () {

    describe('tests with no db', function () {
        it('loads the page', function () {
            $this
                ->get('/products')
                ->assertStatus(200);
        });

        it('loads empty products prop correctly', function () {
            $this
                ->get('/products')
                ->assertInertia(fn (Assert $page) => $page
                    ->has('products', 0));
        });

        it('displays products component', function () {
            $this
                ->get('/products')
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Products'));
        });
    });

    describe('tests with db', function () {

        beforeEach(function () {
            populateDB();
        });

        it('loads products prop correctly', function () {
            $this
                ->get('/products')
                ->assertInertia(fn (Assert $page) => $page
                    ->has('products', 10));
        });

        it('loads products component with correct props', function () {
            $this
                ->get('/products')
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Products')
                    ->has('products')
                );
        });
    });
});

describe('tests for /products/{id}', function () {
    describe('tests with no db', function () {
        it('loads products page when no id is passed', function () {
            $this
                ->get('/products/')
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page
                    ->has('products', 0));
        });

        it('throws a 404 if id doesn\'t exist (no db table)', function () {
            $this
                ->get('/products/1')
                ->assertStatus(404);
        });
    });
    
    describe('tests with db', function () {
        beforeEach(function () {
            populateDB();
        });

        it('throws a 404 if id doesn\'t exist (id out of range)', function () {
            $this
                ->get('/products/20')
                ->assertStatus(404);
        });

        it('throws a 404 if id doesn\'t exist (id malformed)', function () {
            $this
                ->get('/products/NaN')
                ->assertStatus(404);
        });

        it('loads the page if id exists', function () {
            $this
                ->get('/products/1')
                ->assertStatus(200);
        });

        it('displays product component', function () {
            $this
                ->get('/products/1')
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Product'));
        });
    });
});

describe('tests for /new/product', function () {
    describe('tests with no db', function () {
        
        it('loads the page', function () {
            $this
                ->get('/new/product')
                ->assertStatus(200);
        });

        it('loads the page\'s component', function () {
            $this
                ->get('/new/product')
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page
                    ->component('AddProduct')
                    ->has('name'));
        });
    });
});