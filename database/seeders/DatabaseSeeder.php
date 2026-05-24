<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\NewsArticle;
use App\Models\PromoBanner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@hagroup.ma'],
            [
                'name' => 'HA Group Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Create Brands
        $brandsData = [
            ['name' => 'HP', 'description' => 'Leader mondial de l\'impression et des ordinateurs professionnels.'],
            ['name' => 'Lenovo', 'description' => 'Fiabilité et performance avec la gamme légendaire ThinkPad.'],
            ['name' => 'Dell', 'description' => 'Solutions d\'infrastructure et PC portables haut de gamme pour entreprises.'],
            ['name' => 'ASUS', 'description' => 'Composants de pointe et PC portables innovants.'],
            ['name' => 'Canon', 'description' => 'Qualité d\'image exceptionnelle et solutions d\'impression professionnelles.'],
            ['name' => 'Epson', 'description' => 'Technologie d\'impression jet d\'encre éco-responsable et projecteurs.'],
            ['name' => 'Logitech', 'description' => 'Périphériques ergonomiques et matériel de visioconférence.'],
            ['name' => 'Microsoft', 'description' => 'Systèmes d\'exploitation, logiciels B2B et appareils Surface.'],
            ['name' => 'TP-Link', 'description' => 'Solutions réseau grand public et professionnelles abordables.'],
            ['name' => 'Cisco', 'description' => 'Leader mondial des technologies réseau et de sécurité pour entreprises.']
        ];

        $brands = [];
        foreach ($brandsData as $b) {
            $brands[$b['name']] = Brand::create([
                'name' => $b['name'],
                'slug' => Str::slug($b['name']),
                'logo' => 'images/brands/' . Str::slug($b['name']) . '.svg',
                'website' => 'https://www.' . Str::slug($b['name']) . '.com',
                'description' => $b['description']
            ]);
        }

        // 3. Create Categories
        $categoriesData = [
            ['name' => 'IMPRESSION', 'icon' => 'printer', 'description' => 'Imprimantes laser, jet d\'encre, multifonctions et consommables.'],
            ['name' => 'ORDINATEURS', 'icon' => 'laptop', 'description' => 'Ordinateurs de bureau, PC portables professionnels et stations de travail.'],
            ['name' => 'COMPOSANTS', 'icon' => 'cpu', 'description' => 'Processeurs, cartes mères, disques durs SSD, RAM et cartes graphiques.'],
            ['name' => 'ACCESSOIRES', 'icon' => 'keyboard', 'description' => 'Claviers, souris, sacoches, câbles et chargeurs de marque.'],
            ['name' => 'RÉSEAU & SÉCURITÉ', 'icon' => 'shield', 'description' => 'Routeurs, commutateurs (switches), pare-feu (firewalls) et points d\'accès.']
        ];

        $categories = [];
        $order = 1;
        foreach ($categoriesData as $c) {
            $categories[$c['name']] = Category::create([
                'name' => $c['name'],
                'slug' => Str::slug($c['name']),
                'icon' => $c['icon'],
                'description' => $c['description'],
                'sort_order' => $order++
            ]);
        }

        // 4. Create Products
        $productsData = [
            [
                'name' => 'HP LaserJet MFP M236dw',
                'sku' => 'HP-M236DW',
                'reference' => '9YF95A',
                'price' => 2850.00,
                'stock_status' => 'in_stock',
                'category' => 'IMPRESSION',
                'brand' => 'HP',
                'description' => 'Une imprimante multifonction noir et blanc ultra-rapide avec connexion Wi-Fi double bande et application HP Smart.',
                'specs' => [
                    'Vitesse d\'impression' => 'Jusqu\'à 29 ppm',
                    'Fonctions' => 'Impression, copie, numérisation',
                    'Recto/Verso' => 'Automatique (standard)',
                    'Connectivité' => 'USB, Ethernet, Wi-Fi 802.11b/g/n',
                    'Bac papier' => '150 feuilles'
                ],
                'is_featured' => true,
                'is_promo' => true,
                'promo_price' => 2650.00
            ],
            [
                'name' => 'HP LaserJet Pro M283fdw',
                'sku' => 'HP-M283FDW',
                'reference' => '7KW75A',
                'price' => 5400.00,
                'stock_status' => 'in_stock',
                'category' => 'IMPRESSION',
                'brand' => 'HP',
                'description' => 'Imprimante multifonction couleur sans fil efficace pour des couleurs et une productivité de haute qualité.',
                'specs' => [
                    'Vitesse d\'impression' => 'Jusqu\'à 21 ppm (couleur/NB)',
                    'Fonctions' => 'Impression, copie, numérisation, fax',
                    'Chargeur auto (ADF)' => '50 feuilles',
                    'Connectivité' => 'Wi-Fi, Ethernet, USB, Port USB hôte',
                    'Écran tactile' => 'Couleur de 6,8 cm'
                ],
                'is_featured' => true,
                'is_promo' => false
            ],
            [
                'name' => 'HP Color LaserJet Pro M255dw',
                'sku' => 'HP-M255DW',
                'reference' => '7KW64A',
                'price' => 3900.00,
                'stock_status' => 'on_demand',
                'category' => 'IMPRESSION',
                'brand' => 'HP',
                'description' => 'Des impressions couleur d\'une qualité exceptionnelle et une vitesse d\'exécution rapide pour dynamiser votre activité.',
                'specs' => [
                    'Vitesse d\'impression' => 'Jusqu\'à 21 ppm (A4)',
                    'Fonctions' => 'Impression uniquement',
                    'Recto/Verso' => 'Automatique',
                    'Connectivité' => 'Wi-Fi double bande, Ethernet, USB',
                    'Technologie' => 'Laser JetIntelligence'
                ],
                'is_featured' => false,
                'is_promo' => true,
                'promo_price' => 3690.00
            ],
            [
                'name' => 'Lenovo ThinkPad L14 Gen 4',
                'sku' => 'LEN-L14-G4',
                'reference' => '21H1003DFR',
                'price' => 8900.00,
                'stock_status' => 'in_stock',
                'category' => 'ORDINATEURS',
                'brand' => 'Lenovo',
                'description' => 'Ordinateur portable professionnel robuste et puissant, doté d\'un processeur Intel Core de 13e génération pour maximiser la productivité.',
                'specs' => [
                    'Processeur' => 'Intel Core i5-1335U (jusqu\'à 4.6 GHz)',
                    'Mémoire RAM' => '16 Go DDR4 3200MHz',
                    'Stockage' => '512 Go SSD M.2 PCIe NVMe',
                    'Écran' => '14" FHD (1920x1080) IPS, antireflet',
                    'Système' => 'Windows 11 Professionnel'
                ],
                'is_featured' => true,
                'is_promo' => false
            ],
            [
                'name' => 'Dell Latitude 5440 Core i7',
                'sku' => 'DEL-L5440-I7',
                'reference' => 'LAT5440-I7',
                'price' => 12500.00,
                'stock_status' => 'in_stock',
                'category' => 'ORDINATEURS',
                'brand' => 'Dell',
                'description' => 'Conçu pour le travail hybride. Offre une puissance et une sécurité haut de gamme avec une autonomie exceptionnelle.',
                'specs' => [
                    'Processeur' => 'Intel Core i7-1355U (jusqu\'à 5.0 GHz)',
                    'Mémoire RAM' => '16 Go DDR5 (2x8 Go)',
                    'Stockage' => '512 Go SSD NVMe PCIe Class 35',
                    'Écran' => '14" FHD IPS ComfortView Plus',
                    'Sécurité' => 'Lecteur d\'empreintes, Puce TPM 2.0'
                ],
                'is_featured' => true,
                'is_promo' => true,
                'promo_price' => 11900.00
            ],
            [
                'name' => 'ASUS ROG Strix G16 (2024)',
                'sku' => 'ASU-ROG-G16',
                'reference' => 'G614JV-N3111W',
                'price' => 17900.00,
                'stock_status' => 'in_stock',
                'category' => 'ORDINATEURS',
                'brand' => 'ASUS',
                'description' => 'Puissance gaming et station de travail créative absolue. Dominez la concurrence avec des composants ultra-rapides.',
                'specs' => [
                    'Processeur' => 'Intel Core i7-13650HX (14 cœurs)',
                    'Carte Graphique' => 'NVIDIA GeForce RTX 4060 (8 Go GDDR6)',
                    'Mémoire RAM' => '16 Go DDR5 4800MHz',
                    'Stockage' => '1 To SSD M.2 PCIe 4.0',
                    'Écran' => '16" FHD+ 165Hz ROG Nebula Display'
                ],
                'is_featured' => true,
                'is_promo' => false
            ],
            [
                'name' => 'ASUS ROG Strix Z790-E Gaming',
                'sku' => 'ASU-Z790-E',
                'reference' => 'ROG-Z790-E-WIFI',
                'price' => 4800.00,
                'stock_status' => 'on_demand',
                'category' => 'COMPOSANTS',
                'brand' => 'ASUS',
                'description' => 'Carte mère haut de gamme pour processeurs Intel de 12e, 13e et 14e génération. Supporte la DDR5 et le PCIe 5.0.',
                'specs' => [
                    'Socket' => 'LGA1700 (Intel)',
                    'Format' => 'ATX',
                    'Mémoire' => '4x DDR5 (jusqu\'à 7800+ MHz OC)',
                    'Réseau' => 'Wi-Fi 6E, Ethernet 2.5 Gbps',
                    'PCIe' => '1x PCIe 5.0 x16, 2x PCIe 4.0 x16'
                ],
                'is_featured' => false,
                'is_promo' => false
            ],
            [
                'name' => 'Logitech MX Master 3S',
                'sku' => 'LOG-MXM3S',
                'reference' => '910-006559',
                'price' => 1200.00,
                'stock_status' => 'in_stock',
                'category' => 'ACCESSOIRES',
                'brand' => 'Logitech',
                'description' => 'La souris ergonomique de référence pour les designers et les développeurs, avec défilement électromagnétique MagSpeed.',
                'specs' => [
                    'Capteur' => 'Darkfield haute précision (8000 PPP)',
                    'Boutons' => '7 boutons (personnalisables)',
                    'Autonomie' => 'Jusqu\'à 70 jours (charge rapide USB-C)',
                    'Connectivité' => 'Bluetooth Low Energy & Récepteur Logi Bolt',
                    'Compatibilité' => 'Windows, macOS, Linux, iPadOS'
                ],
                'is_featured' => true,
                'is_promo' => true,
                'promo_price' => 1090.00
            ],
            [
                'name' => 'TP-Link Archer AX73 AX5400',
                'sku' => 'TPL-ARCHER-AX73',
                'reference' => 'ARCHER-AX73',
                'price' => 1400.00,
                'stock_status' => 'in_stock',
                'category' => 'RÉSEAU & SÉCURITÉ',
                'brand' => 'TP-Link',
                'description' => 'Routeur Wi-Fi 6 double bande haute performance pour une couverture étendue et des débits ultra-rapides.',
                'specs' => [
                    'Standard Wi-Fi' => 'Wi-Fi 6 (802.11ax) AX5400',
                    'Débits Wi-Fi' => '4804 Mbps (5 GHz) + 574 Mbps (2.4 GHz)',
                    'Antennes' => '6x antennes externes haute performance',
                    'Ports' => '1x WAN Gigabit, 4x LAN Gigabit, 1x USB 3.0',
                    'Sécurité' => 'WPA3, HomeShield Security'
                ],
                'is_featured' => false,
                'is_promo' => false
            ],
            [
                'name' => 'Cisco Catalyst 2960L 24 Ports',
                'sku' => 'CIS-C2960L-24',
                'reference' => 'WS-C2960L-24TS-LL',
                'price' => 8500.00,
                'stock_status' => 'out_of_stock',
                'category' => 'RÉSEAU & SÉCURITÉ',
                'brand' => 'Cisco',
                'description' => 'Commutateur Gigabit Ethernet managé de niveau 2, idéal pour les déploiements de succursales et de PME.',
                'specs' => [
                    'Ports' => '24x ports 10/100/1000 Ethernet, 4x liaisons montantes SFP 1G',
                    'Capacité de commutation' => '56 Gbps',
                    'Administration' => 'CLI Cisco IOS classique, interface web intuitive',
                    'Format' => 'Rackable 1U',
                    'Consommation' => 'Ultra-basse consommation (sans ventilateur)'
                ],
                'is_featured' => false,
                'is_promo' => false
            ]
        ];

        foreach ($productsData as $p) {
            $cat = $categories[$p['category']];
            $brand = $brands[$p['brand']];

            $imagePath = 'images/products/' . Str::slug($p['name']) . '.jpg';

            $product = Product::create([
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'sku' => $p['sku'],
                'reference' => $p['reference'],
                'price' => $p['price'],
                'stock_status' => $p['stock_status'],
                'category_id' => $cat->id,
                'brand_id' => $brand->id,
                'description' => $p['description'],
                'specs' => $p['specs'],
                'is_featured' => $p['is_featured'],
                'is_promo' => $p['is_promo'],
                'promo_price' => $p['promo_price'] ?? null,
                'image' => $imagePath
            ]);

            // Add primary image record
            ProductImage::create([
                'product_id' => $product->id,
                'path' => $imagePath,
                'is_primary' => true
            ]);
        }

        // 5. Create News Articles
        $newsData = [
            [
                'title' => 'HA GROUP s\'agrandit : Nouveau showroom IT à Marrakech',
                'excerpt' => 'Découvrez notre nouvel espace dédié aux professionnels pour tester nos solutions d\'impression HP et infrastructures réseau Cisco.',
                'content' => 'HA GROUP a le plaisir d\'annoncer l\'ouverture de son tout nouveau showroom B2B situé au cœur du quartier industriel de Marrakech. Cet espace moderne permettra à nos partenaires revendeurs et clients corporate de découvrir les dernières technologies d\'impression HP LaserJet, les systèmes de visioconférence Logitech, et les infrastructures réseau Cisco en situation réelle. Nos ingénieurs certifiés seront sur place pour vous accompagner dans vos projets de transformation IT. Passez nous voir au showroom ou contactez votre commercial dédié pour organiser une visite privée.',
                'is_featured' => true
            ],
            [
                'title' => 'Pourquoi passer au Wi-Fi 6 dans vos bureaux en 2026 ?',
                'excerpt' => 'Découvrez les avantages concrets de la technologie Wi-Fi 6 (802.11ax) pour améliorer la productivité et la sécurité de vos équipes.',
                'content' => 'Avec l\'augmentation exponentielle du nombre d\'appareils connectés en entreprise et la généralisation du travail collaboratif, les réseaux Wi-Fi traditionnels arrivent à saturation. La norme Wi-Fi 6, incarnée par nos routeurs TP-Link Archer et bornes Cisco, apporte des améliorations majeures : des débits jusqu\'à 4 fois supérieurs, une latence divisée par deux, et une gestion intelligente de la densité. De plus, la sécurité est renforcée grâce au protocole WPA3. HA GROUP vous aide à auditer et déployer votre nouveau réseau sans fil partout au Maroc.',
                'is_featured' => false
            ],
            [
                'title' => 'Partenariat Officiel HA GROUP & HP Maroc',
                'excerpt' => 'HA GROUP renforce sa position de grossiste informatique leader en devenant partenaire agréé HP pour la gamme impression et ordinateurs pro.',
                'content' => 'C\'est officiel ! HA GROUP vient de signer un accord de distribution renforcé avec HP Maroc. Ce partenariat stratégique nous permet de vous proposer des tarifs grossistes encore plus compétitifs sur l\'ensemble des gammes d\'impression (LaserJet, Smart Tank) et d\'informatique professionnelle (ThinkPad, HP ProBook, Dell Latitude). En travaillant avec HA GROUP, vous bénéficiez également d\'un canal de support direct avec HP, de formations gratuites pour vos équipes commerciales, et d\'un stock permanent garanti à Marrakech avec livraison en 24/48h dans tout le Maroc.',
                'is_featured' => false
            ]
        ];

        foreach ($newsData as $n) {
            NewsArticle::create([
                'title' => $n['title'],
                'slug' => Str::slug($n['title']),
                'excerpt' => $n['excerpt'],
                'content' => $n['content'],
                'image' => 'images/news/' . Str::slug($n['title']) . '.jpg',
                'published_at' => now()->subDays(rand(1, 10)),
                'is_featured' => $n['is_featured']
            ]);
        }

        // 6. Create Promo Banners
        $promoData = [
            [
                'title' => 'Solutions d\'Impression HP LaserJet',
                'subtitle' => 'Jusqu\'à -15% sur les gammes professionnelles avec livraison rapide partout au Maroc',
                'link' => '/categories/impression',
                'image' => 'images/promos/hp-banner.jpg',
                'sort_order' => 1
            ],
            [
                'title' => 'Équipez vos bureaux avec Lenovo ThinkPad',
                'subtitle' => 'Le PC professionnel le plus vendu au monde au meilleur prix grossiste',
                'link' => '/categories/ordinateurs',
                'image' => 'images/promos/lenovo-banner.jpg',
                'sort_order' => 2
            ],
            [
                'title' => 'Infrastructures Réseau & Sécurité Cisco',
                'subtitle' => 'Commutateurs, bornes et routeurs industriels en stock pour vos déploiements PME',
                'link' => '/categories/reseau-securite',
                'image' => 'images/promos/cisco-banner.jpg',
                'sort_order' => 3
            ]
        ];

        foreach ($promoData as $pr) {
            PromoBanner::create([
                'title' => $pr['title'],
                'subtitle' => $pr['subtitle'],
                'link' => $pr['link'],
                'image' => $pr['image'],
                'sort_order' => $pr['sort_order'],
                'is_active' => true
            ]);
        }
    }
}
