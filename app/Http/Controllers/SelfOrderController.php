<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SelfOrderController extends Controller
{
    /**
     * Display the landing page (Table Confirmation).
     *
     * @param  string  $table
     * @return \Illuminate\View\View
     */
    public function index($table)
    {
        // In a real app, we might validate the table number or hash here.
        // Mock Outlet Data
        $outlet = [
            'name' => 'Steakhouse Prime',
            'address' => 'Jl. Senopati No. 45, Jakarta Selatan',
            'logo' => 'https://images.unsplash.com/photo-1599305445671-ac291c95aaa9?q=80&w=200&auto=format&fit=crop'
        ];

        return view('self_order.landing', compact('table', 'outlet'));
    }

    /**
     * Display the menu list.
     *
     * @param  string  $table
     * @return \Illuminate\View\View
     */
    public function menu($table)
    {
        $categories = $this->getDummyMenuData();
        return view('self_order.menu', compact('table', 'categories'));
    }

    /**
     * Search menu items.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $allItems = collect($this->getDummyMenuData())->pluck('items')->flatten(1);

        if ($query) {
            $filtered = $allItems->filter(function ($item) use ($query) {
                return stripos($item['name'], $query) !== false ||
                    stripos($item['description'], $query) !== false;
            })->values();
        } else {
            $filtered = []; // Return empty if no query
        }

        return response()->json($filtered);
    }

    private function getDummyMenuData()
    {
        return [
            [
                'id' => 'recommended',
                'name' => 'Recommended',
                'items' => [
                    [
                        'id' => 101,
                        'name' => 'Premium Wagyu A5 Steak',
                        'description' => 'Imported directly from Japan, melted in your mouth.',
                        'price' => 450000,
                        'image' => 'https://images.unsplash.com/photo-1600891965050-6fa23b9cd4b5?q=80&w=2672&auto=format&fit=crop',
                        'is_bestseller' => true,
                        'is_soldout' => false,
                    ],
                    [
                        'id' => 102,
                        'name' => 'Honey BBQ Ribs',
                        'description' => 'Slow cooked for 8 hours with secret spices.',
                        'price' => 125000,
                        'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=2574&auto=format&fit=crop',
                        'is_bestseller' => true,
                        'is_soldout' => false,
                    ],
                    [
                        'id' => 103,
                        'name' => 'Truffle Mushroom Soup',
                        'description' => 'Creamy soup with real black truffle shavings.',
                        'price' => 55000,
                        'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?q=80&w=2670&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ],
                ]
            ],
            [
                'id' => 'appetizers',
                'name' => 'Appetizers',
                'items' => [
                    [
                        'id' => 601,
                        'name' => 'Calamari Rings',
                        'description' => 'Crispy fried squid rings with tartar sauce.',
                        'price' => 45000,
                        'image' => 'https://images.unsplash.com/photo-1604909052743-94e838986d24?q=80&w=2680&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ],
                    [
                        'id' => 602,
                        'name' => 'Garlic Bread',
                        'description' => 'Toasted baguette with garlic butter and herbs.',
                        'price' => 25000,
                        'image' => 'https://images.unsplash.com/photo-1573140247632-f84660f67627?q=80&w=2670&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ],
                ]
            ],
            [
                'id' => 'salads',
                'name' => 'Salads',
                'items' => [
                    [
                        'id' => 701,
                        'name' => 'Caesar Salad',
                        'description' => 'Romaine lettuce, croutons, parmesan, and caesar dressing.',
                        'price' => 45000,
                        'image' => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?q=80&w=2670&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ],
                ]
            ],
            [
                'id' => 'steak',
                'name' => 'Steak',
                'items' => [
                    [
                        'id' => 201,
                        'name' => 'T-Bone Steak (400g)',
                        'description' => 'The best of both worlds, strip and filet.',
                        'price' => 350000,
                        'image' => null, // Testing placeholder
                        'is_bestseller' => false,
                        'is_soldout' => false,
                        'variants' => [
                            'name' => 'Size',
                            'required' => true,
                            'options' => [
                                ['name' => 'Standard (400g)', 'price' => 350000],
                                ['name' => 'Jumbo (600g)', 'price' => 500000]
                            ]
                        ],
                        'addons' => [
                            [
                                'name' => 'Sauces',
                                'type' => 'multiple',
                                'required' => false,
                                'options' => [
                                    ['name' => 'Mushroom Sauce', 'price' => 15000],
                                    ['name' => 'Black Pepper Sauce', 'price' => 15000],
                                    ['name' => 'Extra Mashed Potato', 'price' => 25000],
                                ]
                            ]
                        ]
                    ],
                    [
                        'id' => 202,
                        'name' => 'Ribeye Australian Black Angus',
                        'description' => 'Rich marbling and tender texture.',
                        'price' => 280000,
                        'image' => 'https://images.unsplash.com/photo-1615937651188-84d4bf4849ac?q=80&w=2574&auto=format&fit=crop',
                        'is_bestseller' => true,
                        'is_soldout' => false,
                        'variants' => [
                            'name' => 'Doneness',
                            'required' => true,
                            'options' => [
                                ['name' => 'Rare', 'price' => 280000],
                                ['name' => 'Medium Rare', 'price' => 280000],
                                ['name' => 'Medium', 'price' => 280000],
                                ['name' => 'Medium Well', 'price' => 280000],
                                ['name' => 'Well Done', 'price' => 280000]
                            ]
                        ],
                        'addons' => [
                            [
                                'name' => 'Extras',
                                'type' => 'multiple',
                                'required' => false,
                                'options' => [
                                    ['name' => 'Mushroom Sauce', 'price' => 15000],
                                    ['name' => 'Black Pepper Sauce', 'price' => 15000],
                                ]
                            ]
                        ]
                    ],
                    [
                        'id' => 203,
                        'name' => 'Sirloin Steak (200g)',
                        'description' => 'Lean and juicy cut, grilled to perfection.',
                        'price' => 180000,
                        'image' => 'https://images.unsplash.com/photo-1600891964092-4316c288032e?q=80&w=2670&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                        'variants' => [
                            'name' => 'Doneness',
                            'required' => true,
                            'options' => [
                                ['name' => 'Rare', 'price' => 180000],
                                ['name' => 'Medium Rare', 'price' => 180000],
                                ['name' => 'Medium', 'price' => 180000],
                                ['name' => 'Medium Well', 'price' => 180000],
                                ['name' => 'Well Done', 'price' => 180000]
                            ]
                        ],
                        'addons' => []
                    ]
                ]
            ],
            [
                'id' => 'sides',
                'name' => 'Sides',
                'items' => [
                    [
                        'id' => 801,
                        'name' => 'Mashed Potatoes',
                        'description' => 'Creamy mashed potatoes with gravy.',
                        'price' => 25000,
                        'image' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?q=80&w=2670&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ],
                    [
                        'id' => 802,
                        'name' => 'French Fries',
                        'description' => 'Crispy golden fries.',
                        'price' => 25000,
                        'image' => 'https://images.unsplash.com/photo-1630384060421-a4323ceca041?q=80&w=2574&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ],
                ]
            ],
            [
                'id' => 'pasta',
                'name' => 'Pasta',
                'items' => [
                    [
                        'id' => 301,
                        'name' => 'Classic Carbonara',
                        'description' => 'Authentic Italian recipe with egg yolk and pecorino.',
                        'price' => 65000,
                        'image' => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?q=80&w=2680&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ],
                    [
                        'id' => 302,
                        'name' => 'Spicy Aglio Olio',
                        'description' => 'Olive oil, garlic, chili flakes, and prawns.',
                        'price' => 55000,
                        'image' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?q=80&w=2670&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => true,
                    ],
                    [
                        'id' => 303,
                        'name' => 'Pesto Basilico',
                        'description' => 'Fresh basil leaves, pine nuts, and garlic.',
                        'price' => 58000,
                        'image' => 'https://images.unsplash.com/photo-1593560706856-b18427e3d65e?q=80&w=2574&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ],
                ]
            ],
            [
                'id' => 'drinks',
                'name' => 'Drinks',
                'items' => [
                    [
                        'id' => 401,
                        'name' => 'Signature Iced Chocolate',
                        'description' => 'Rich belgian chocolate with fresh milk.',
                        'price' => 35000,
                        'image' => 'https://images.unsplash.com/photo-1542996966-2e31c00bae31?q=80&w=2574&auto=format&fit=crop',
                        'is_bestseller' => true,
                        'is_soldout' => false,
                    ],
                    [
                        'id' => 402,
                        'name' => 'Lychee Tea',
                        'description' => 'Refreshing iced tea with real lychee fruit.',
                        'price' => 25000,
                        'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=2564&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ],
                    [
                        'id' => 403,
                        'name' => 'Mineral Water (330ml)',
                        'description' => 'Pristine mountain water.',
                        'price' => 10000,
                        'image' => 'https://images.unsplash.com/photo-1616118132534-381148898bb6?q=80&w=2564&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ]
                ]
            ],
            [
                'id' => 'desserts',
                'name' => 'Desserts',
                'items' => [
                    [
                        'id' => 501,
                        'name' => 'Lava Cake',
                        'description' => 'Warm chocolate cake with molten center.',
                        'price' => 45000,
                        'image' => 'https://images.unsplash.com/photo-1624353365286-3f8d62daad51?q=80&w=2670&auto=format&fit=crop',
                        'is_bestseller' => true,
                        'is_soldout' => false,
                    ],
                    [
                        'id' => 502,
                        'name' => 'Strawberry Cheesecake',
                        'description' => 'Classic NY style cheesecake with strawberry compote.',
                        'price' => 40000,
                        'image' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?q=80&w=2670&auto=format&fit=crop',
                        'is_bestseller' => false,
                        'is_soldout' => false,
                    ]
                ]
            ]
        ];
    }

    public function checkout($table)
    {
        // For now, we don't need to pass cart data from backend as it's in localStorage
        // But we might want to pass config or other data
        return view('self_order.checkout', ['table' => $table]);
    }
}
