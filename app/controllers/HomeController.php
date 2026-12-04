<?php
declare(strict_types=1);

class HomeController
{
    public function index(): void
    {
        $categories = Category::allActive();
        $featured = Product::list(['sort' => 'featured'], 1, 8)['items'];
        $trending = Product::list(['sort' => 'bestselling'], 1, 4)['items'];
        $newArrivals = Product::list(['sort' => 'newest'], 1, 4)['items'];

        $pdo = Database::getConnection();
        $sellers = $pdo->query('SELECT * FROM seller_profiles WHERE approval_status = "approved" AND is_visible = 1 ORDER BY total_sales DESC LIMIT 4')->fetchAll();

        view('frontend/home', [
            'pageTitle'   => 'SimOra — Elevate Your Everyday Style',
            'categories'  => $categories,
            'featured'    => $featured,
            'trending'    => $trending,
            'newArrivals' => $newArrivals,
            'sellers'     => $sellers,
        ]);
    }

    public function staticPage(string $page): void
    {
        $titles = [
            'about'    => 'About Us — SimOra',
            'contact'  => 'Contact Us — SimOra',
            'faq'      => 'FAQ — SimOra',
            'privacy'  => 'Privacy Policy — SimOra',
            'terms'    => 'Terms & Conditions — SimOra',
            'shipping' => 'Shipping Policy — SimOra',
            'returns'  => 'Return Policy — SimOra',
        ];
        view('frontend/static', [
            'pageTitle' => $titles[$page] ?? 'SimOra',
            'pageKey'   => $page,
        ]);
    }
}
