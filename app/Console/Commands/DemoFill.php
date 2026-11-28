<?php

namespace App\Console\Commands;

use App\Models\AccountCategory;
use App\Models\Agent;
use App\Models\Branch;
use App\Models\Central\Tenant;
use App\Models\Container;
use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Grn;
use App\Models\Party;
use App\Models\Port;
use App\Models\Shareholder;
use App\Models\TransportRoute;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Accounts;
use App\Services\CapitalService;
use App\Services\ExpenseService;
use App\Services\Ledger;
use App\Services\Payroll;
use App\Services\Rates;
use App\Services\Sequence;
use App\Services\Transport\Cargo;
use App\Services\Transport\Costs;
use App\Services\Transport\Money;
use App\Services\Transport\Releases;
use App\Tenancy\Tenancy;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Fills a company with sample data to show a client: customers, agents, two warehouses and ten
 * containers on every step of the way (loading, sealed, shipped, in transit and late, at the
 * border, in customs, arrived, unloaded, completed), their goods, costs paid by agents and from
 * cash, money in and out, GRNs with their delivery notes, staff, salaries and office expenses.
 *
 * Everything goes through the same services the screens use, day by day over the last three
 * months, so the books, the balances and every report agree. It runs only on a company that has
 * no containers yet.
 */
class DemoFill extends Command
{
    protected $signature = 'demo:fill {slug : the company to fill}';

    protected $description = 'Fill an empty company with sample containers, goods, money, GRNs and DNs to show a client';

    /** [days ago, order, work] */
    private array $plan = [];

    private int $order = 0;

    private Branch $branch;

    private User $owner;

    /** @var array<string, Currency> */
    private array $cur = [];

    private array $customers = [];

    private array $agents = [];

    private array $warehouses = [];

    private array $managers = [];

    private array $containers = [];

    /** @var array<string, ContainerItem> */
    private array $items = [];

    private array $grns = [];

    public function handle(Tenancy $tenancy): int
    {
        $tenant = Tenant::where('slug', $this->argument('slug'))->first();
        if (! $tenant) {
            $this->error('No company '.$this->argument('slug'));

            return self::FAILURE;
        }

        return $tenancy->run($tenant, function () use ($tenant) {
            if (Container::exists()) {
                $this->warn("{$tenant->slug}: it already has containers; nothing was added.");

                return self::SUCCESS;
            }
            $owner = User::whereHas('roles', fn ($q) => $q->where('name', User::ADMIN_ROLE))->orderBy('id')->first();
            if (! $owner) {
                $this->error("{$tenant->slug}: no administrator user.");

                return self::FAILURE;
            }
            $this->owner = $owner;
            Auth::setUser($owner);
            $this->branch = current_branch();
            foreach (Currency::all() as $c) {
                $this->cur[$c->code] = $c;
            }

            try {
                DB::transaction(function () {
                    $this->plan();
                    usort($this->plan, fn ($a, $b) => [$b[0], $a[1]] <=> [$a[0], $b[1]]);
                    foreach ($this->plan as [$ago, , $work]) {
                        Carbon::setTestNow(Carbon::today()->subDays($ago)->setTime(10, 0));
                        $work();
                        Carbon::setTestNow();
                    }
                });
            } finally {
                Carbon::setTestNow();
                Auth::setUser($this->owner);
            }

            $this->info(sprintf('%s: %d containers, %d customers, %d agents, %d GRNs, %d DNs.', $tenant->slug, Container::count(), Customer::count(), Agent::count(), Grn::count(), \App\Models\GrnDelivery::count()));

            return self::SUCCESS;
        });
    }

    private function at(int $ago, callable $work): void
    {
        $this->plan[] = [$ago, $this->order++, $work];
    }

    private function cash(string $code = 'USD')
    {
        return Accounts::cash($this->branch, $this->cur[$code]);
    }

    private function as(?User $user, callable $work): mixed
    {
        Auth::setUser($user ?? $this->owner);
        try {
            return $work();
        } finally {
            Auth::setUser($this->owner);
        }
    }

    private function plan(): void
    {
        $this->at(95, fn () => $this->start());

        // ------------------------------------------------------------------
        // CN 1: China → Karachi → Torkham → Kabul. Arrived, unloaded, all goods taken: completed.
        $this->container('c1', 82, [
            'number' => 'MSKU7843216', 'type' => 'shared', 'size' => '40HC', 'origin_country' => 'China', 'origin_city' => 'Guangzhou',
            'port' => 'Nansha', 'entry' => 'Torkham', 'route' => 'r1', 'ship_line' => 'Maersk', 'bl_number' => 'MAEU2611840021', 'seal_number' => 'ML-CN 4471023',
            'agent' => 'liwei', 'warehouse' => 'kabul', 'capacity_cbm' => '68', 'eta_in' => 46,
        ], [
            ['har', 'Men\'s and women\'s shoes', 'Shoes', 420, 18.5, 5200, 'cbm', 230, 'USD', 38000],
            ['mna', 'LED televisions 32" and 43"', 'Electronics', 260, 22.0, 6100, 'cbm', 240, 'USD', 52000],
            ['safi', 'Mobile phone covers and chargers', 'Accessories', 180, 9.2, 2300, 'cbm', 235, 'USD', 21000],
            ['fn', 'Shampoo and skin creams', 'Cosmetics', 150, 7.5, 3400, 'kg', 38, 'AFN', 9000],
        ], [
            [80, 'sealed', 'Guangzhou'], [78, 'shipped', 'Nansha port'], [60, 'in_transit', 'Karachi port'], [45, 'at_border', 'Torkham'], [43, 'customs', 'Torkham customs'],
            [40, 'arrived', 'Kabul dry port'], [39, 'unloaded', 'Kabul Main Warehouse'],
        ], [
            [79, 'cx_transport', 'agent', 'liwei', 'USD', 1850, 'Ocean freight Nansha → Karachi'],
            [79, 'cx_agent', 'agent', 'liwei', 'USD', 300, 'Loading commission'],
            [58, 'cx_port', 'cash', null, 'USD', 420, 'Karachi terminal handling'],
            [52, 'cx_transport', 'cash', null, 'USD', 1600, 'Truck Karachi → Torkham'],
            [44, 'cx_customs', 'agent', 'hayat', 'AFN', 310000, 'Customs duty at Torkham'],
            [44, 'cx_documents', 'agent', 'hayat', 'AFN', 18000, 'Clearance papers'],
            [42, 'cx_border', 'cash', null, 'AFN', 12500, 'Border and transit fees'],
            [39, 'cx_labour', 'cash', null, 'AFN', 9000, 'Unloading labour'],
        ]);
        // every customer takes his goods: one DN, or two, then the office closes the GRN
        $this->release('g1', 36, 'c1', 'har', [420], 'office', 'Haji Abdul Rahim', [[36, [250], 'KBL 3-45128', 'Ahmad Shah'], [33, [170], 'KBL 3-45128', 'Ahmad Shah']], 32);
        $this->release('g2', 35, 'c1', 'mna', [260], 'account', 'Nasir Ahmadzai', [[35, [260], 'KBL 6-11870', 'Wahid']], 34);
        $this->release('g3', 30, 'c1', 'safi', [180], 'office', 'Abdul Wahid Safi', [[30, [100], 'KBL 2-90233', 'Rohullah'], [27, [80], 'KBL 2-90233', 'Rohullah']], 26);
        $this->release('g4', 25, 'c1', 'fn', [150], 'office', 'Fawad Noori', [[25, [150], 'KBL 5-77120', 'Jamil']], 24);
        $this->at(20, fn () => Cargo::move($this->containers['c1'], 'completed', today_iso(), 'Kabul', 'All goods taken by their owners'));

        // ------------------------------------------------------------------
        // CN 2: Yiwu → Ningbo → Karachi → Torkham → Kabul. Unloaded two weeks ago; goods leave carton by carton.
        $this->container('c2', 64, [
            'number' => 'CMAU5521098', 'type' => 'shared', 'size' => '40HC', 'origin_country' => 'China', 'origin_city' => 'Yiwu',
            'port' => 'Ningbo', 'entry' => 'Torkham', 'route' => 'r1', 'ship_line' => 'CMA CGM', 'bl_number' => 'CMDU NGB 778120', 'seal_number' => 'CMA 9920114',
            'agent' => 'zhang', 'warehouse' => 'kabul', 'capacity_cbm' => '68', 'eta_in' => 46,
        ], [
            ['popal', 'Sofa sets and office chairs (knocked down)', 'Furniture', 96, 24.0, 4800, 'cbm', 210, 'USD', 26000],
            ['zk', 'Kitchenware: pots, pans, dinner sets', 'Kitchenware', 340, 14.0, 4100, 'kg', 30, 'AFN', 14000],
            ['hotak', 'Brake pads, filters and bearings', 'Auto parts', 210, 8.5, 5600, 'ton', 420, 'USD', 31000],
            ['fn', 'Perfumes and body sprays', 'Cosmetics', 120, 5.0, 1700, 'carton', 22, 'USD', 11000],
            ['har', 'Children\'s shoes', 'Shoes', 150, 6.5, 1500, 'cbm', 230, 'USD', 9500],
        ], [
            [61, 'sealed', 'Yiwu'], [58, 'shipped', 'Ningbo port'], [36, 'in_transit', 'Karachi port'], [24, 'at_border', 'Torkham'], [21, 'customs', 'Torkham customs'],
            [16, 'arrived', 'Kabul dry port'], [14, 'unloaded', 'Kabul Main Warehouse'],
        ], [
            [59, 'cx_transport', 'agent', 'zhang', 'CNY', 14200, 'Ocean freight Ningbo → Karachi'],
            [59, 'cx_agent', 'agent', 'zhang', 'CNY', 2200, 'Loading and packing'],
            [34, 'cx_port', 'cash', null, 'USD', 450, 'Karachi terminal handling'],
            [30, 'cx_transport', 'cash', null, 'USD', 1650, 'Truck Karachi → Torkham'],
            [22, 'cx_customs', 'agent', 'hayat', 'AFN', 285000, 'Customs duty at Torkham'],
            [22, 'cx_demurrage', 'agent', 'hayat', 'AFN', 21000, 'Three days waiting at the border'],
            [14, 'cx_labour', 'cash', null, 'AFN', 9500, 'Unloading labour'],
        ]);
        // Fawad takes all at once (one DN) and the GRN is closed
        $this->release('g5', 12, 'c2', 'fn', [120], 'office', 'Fawad Noori', [[12, [120], 'KBL 5-77120', 'Jamil']], 11);
        // Popal takes his furniture in two trucks; 30 cartons still to go on the same GRN
        $this->release('g6', 9, 'c2', 'popal', [96], 'account', 'Shafiq Popal', [[9, [40], 'NGR 4-20871', 'Saifullah'], [5, [26], 'NGR 4-20871', 'Saifullah']], null);
        // Zabihullah's GRN is issued: the warehouse has not handed anything over yet
        $this->release('g7', 1, 'c2', 'zk', [200], 'office', 'Zabihullah Karimi', [], null);
        // Bashir's auto parts and the children's shoes are still in the warehouse, no GRN yet

        // ------------------------------------------------------------------
        // CN 3: Dubai → Bandar Abbas → Islam Qala → Herat. Unloaded in Herat last week.
        $this->container('c3', 40, [
            'number' => 'MSCU3319874', 'type' => 'shared', 'size' => '40GP', 'origin_country' => 'United Arab Emirates', 'origin_city' => 'Dubai',
            'port' => 'Jebel Ali', 'entry' => 'Islam Qala', 'route' => 'r2', 'ship_line' => 'MSC', 'bl_number' => 'MEDU JEA 552031', 'seal_number' => 'MSC 7762011',
            'agent' => 'rashid', 'warehouse' => 'herat', 'capacity_cbm' => '58', 'eta_in' => 30,
        ], [
            ['sultani', 'Polyester fabric rolls', 'Textiles', 180, 21.0, 7800, 'ton', 390, 'USD', 24000],
            ['hotak', 'Car tyres 15" and 16"', 'Tyres', 140, 16.0, 3900, 'cbm', 190, 'USD', 18500],
            ['mna', 'Split air conditioners', 'Electronics', 60, 12.0, 2600, 'carton', 45, 'USD', 27000],
        ], [
            [37, 'sealed', 'Dubai'], [35, 'shipped', 'Jebel Ali'], [26, 'in_transit', 'Bandar Abbas'], [13, 'at_border', 'Islam Qala'], [11, 'customs', 'Islam Qala customs'],
            [8, 'arrived', 'Herat dry port'], [6, 'unloaded', 'Herat Warehouse'],
        ], [
            [36, 'cx_transport', 'agent', 'rashid', 'AED', 5400, 'Sea freight Jebel Ali → Bandar Abbas'],
            [25, 'cx_transport', 'agent', 'reza', 'USD', 1900, 'Truck Bandar Abbas → Islam Qala'],
            [25, 'cx_border', 'agent', 'reza', 'USD', 350, 'Iran transit fees'],
            [12, 'cx_customs', 'cash', null, 'AFN', 190000, 'Customs duty at Islam Qala'],
            [6, 'cx_labour', 'cash', null, 'AFN', 7000, 'Unloading labour'],
        ]);
        $this->release('g8', 3, 'c3', 'sultani', [180], 'account', 'Gul Ahmad Sultani', [[2, [110], 'HRT 1-33420', 'Basir']], null);
        // Bashir took all his tyres; the office has not closed the GRN yet
        $this->release('g9', 2, 'c3', 'hotak', [140], 'office', 'Bashir Ahmad Hotak', [[1, [140], 'KDR 7-10294', 'Naqibullah']], null);

        // ------------------------------------------------------------------
        // CN 4: a truck from Istanbul through Iran. Arrived in Kabul two days ago, not unloaded yet.
        $this->container('c4', 30, [
            'number' => null, 'truck_number' => '34 TR 8812', 'driver_name' => 'Hasan Demir', 'driver_phone' => '+90 532 118 4420', 'type' => 'shared', 'size' => 'TRUCK',
            'origin_country' => 'Turkey', 'origin_city' => 'Istanbul', 'port' => 'Istanbul', 'entry' => 'Islam Qala', 'route' => 'r3',
            'agent' => 'mehmet', 'warehouse' => 'kabul', 'capacity_cbm' => '82', 'eta_in' => 26,
        ], [
            ['popal', 'Bedroom furniture sets', 'Furniture', 70, 26.0, 5200, 'cbm', 140, 'USD', 33000],
            ['sultani', 'Curtain and upholstery fabric', 'Textiles', 90, 11.0, 2900, 'kg', 1.1, 'USD', 15000],
            ['har', 'Carpets and rugs', 'Carpets', 60, 9.0, 2400, 'piece', 22, 'USD', 18000],
        ], [
            [28, 'sealed', 'Istanbul'], [27, 'shipped', 'Istanbul'], [18, 'in_transit', 'Tehran'], [8, 'at_border', 'Islam Qala'], [6, 'customs', 'Islam Qala customs'], [2, 'arrived', 'Kabul dry port'],
        ], [
            [27, 'cx_transport', 'agent', 'mehmet', 'USD', 4200, 'Truck Istanbul → Kabul'],
            [18, 'cx_border', 'agent', 'mehmet', 'USD', 480, 'Iran transit'],
            [7, 'cx_customs', 'cash', null, 'AFN', 198000, 'Customs duty at Islam Qala'],
        ], pieces: ['har' => 180]);

        // ------------------------------------------------------------------
        // CN 5: Shanghai → Karachi → Torkham. In customs at Torkham now.
        $this->container('c5', 50, [
            'number' => 'TGHU8820317', 'type' => 'shared', 'size' => '40HC', 'origin_country' => 'China', 'origin_city' => 'Shanghai',
            'port' => 'Shanghai', 'entry' => 'Torkham', 'route' => 'r1', 'ship_line' => 'COSCO', 'bl_number' => 'COSU 6230118840', 'seal_number' => 'CS 1188302',
            'agent' => 'liwei', 'warehouse' => 'kabul', 'capacity_cbm' => '68', 'eta_in' => 48,
        ], [
            ['mna', 'Laptops and monitors', 'Electronics', 140, 10.5, 2100, 'cbm', 245, 'USD', 96000],
            ['safi', 'Smart phones', 'Mobile phones', 80, 4.0, 900, 'fixed', 1800, 'USD', 120000],
            ['zk', 'Electric kettles and blenders', 'Home appliances', 300, 18.0, 3600, 'cbm', 15000, 'AFN', 16000],
            ['hotak', 'Engine oil 4L', 'Auto parts', 400, 12.0, 9200, 'ton', 380, 'USD', 14000],
        ], [
            [47, 'sealed', 'Shanghai'], [45, 'shipped', 'Shanghai port'], [20, 'in_transit', 'Karachi port'], [6, 'at_border', 'Torkham'], [3, 'customs', 'Torkham customs'],
        ], [
            [46, 'cx_transport', 'agent', 'liwei', 'USD', 1950, 'Ocean freight Shanghai → Karachi'],
            [46, 'cx_agent', 'agent', 'liwei', 'USD', 300, 'Loading commission'],
            [18, 'cx_port', 'cash', null, 'USD', 430, 'Karachi terminal handling'],
            [15, 'cx_transport', 'cash', null, 'USD', 1700, 'Truck Karachi → Torkham'],
            [3, 'cx_customs', 'agent', 'hayat', 'AFN', 290000, 'Customs duty at Torkham'],
        ]);

        // ------------------------------------------------------------------
        // CN 6: Bandar Abbas → Islam Qala. At the border now.
        $this->container('c6', 22, [
            'number' => 'IRSU2207741', 'type' => 'full', 'size' => '20GP', 'origin_country' => 'Iran', 'origin_city' => 'Bandar Abbas',
            'port' => 'Bandar Abbas', 'entry' => 'Islam Qala', 'route' => 'r2', 'ship_line' => 'IRISL', 'seal_number' => 'IR 551204',
            'agent' => 'reza', 'warehouse' => 'herat', 'capacity_cbm' => '33', 'eta_in' => 24,
        ], [
            ['sultani', 'Cotton yarn', 'Textiles', 220, 26.0, 11800, 'fixed', 3900, 'USD', 21000],
        ], [
            [20, 'sealed', 'Bandar Abbas'], [18, 'shipped', 'Bandar Abbas'], [9, 'in_transit', 'Mashhad'], [1, 'at_border', 'Islam Qala'],
        ], [
            [18, 'cx_transport', 'agent', 'reza', 'USD', 1300, 'Truck Bandar Abbas → Islam Qala'],
        ]);

        // ------------------------------------------------------------------
        // CN 7: Qingdao → Karachi. In transit and late: its arrival date has passed.
        $this->container('c7', 44, [
            'number' => 'OOLU6631205', 'type' => 'shared', 'size' => '40HC', 'origin_country' => 'China', 'origin_city' => 'Qingdao',
            'port' => 'Qingdao', 'entry' => 'Torkham', 'route' => 'r1', 'ship_line' => 'OOCL', 'bl_number' => 'OOLU 2611003377', 'seal_number' => 'OO 3341209',
            'agent' => 'liwei', 'warehouse' => 'kabul', 'capacity_cbm' => '68', 'eta_in' => 39,
        ], [
            ['popal', 'Office desks and cabinets', 'Furniture', 85, 21.0, 4600, 'cbm', 210, 'USD', 22000],
            ['safi', 'Power banks and earphones', 'Accessories', 160, 6.0, 1400, 'cbm', 235, 'USD', 19000],
            ['har', 'Sports shoes', 'Shoes', 300, 13.0, 3300, 'cbm', 230, 'USD', 27000],
        ], [
            [41, 'sealed', 'Qingdao'], [38, 'shipped', 'Qingdao port'], [10, 'in_transit', 'Karachi port: waiting for a truck'],
        ], [
            [39, 'cx_transport', 'agent', 'liwei', 'USD', 1900, 'Ocean freight Qingdao → Karachi'],
            [8, 'cx_demurrage', 'cash', null, 'USD', 380, 'Port storage at Karachi'],
        ]);

        // ------------------------------------------------------------------
        // CN 8: Nansha, on the sea.
        $this->container('c8', 15, [
            'number' => 'MSKU9014452', 'type' => 'shared', 'size' => '40HC', 'origin_country' => 'China', 'origin_city' => 'Guangzhou',
            'port' => 'Nansha', 'entry' => 'Torkham', 'route' => 'r1', 'ship_line' => 'Maersk', 'bl_number' => 'MAEU2611905518', 'seal_number' => 'ML-CN 4479981',
            'agent' => 'liwei', 'warehouse' => 'kabul', 'capacity_cbm' => '68', 'eta_in' => 45,
        ], [
            ['mna', 'Refrigerators and washing machines', 'Electronics', 75, 28.0, 5900, 'cbm', 235, 'USD', 41000],
            ['hotak', 'Car batteries', 'Auto parts', 120, 5.5, 4800, 'ton', 420, 'USD', 12000],
            ['fn', 'Hair dryers and straighteners', 'Cosmetics', 90, 4.0, 700, 'carton', 18, 'USD', 6000],
            ['zk', 'Plastic household goods', 'Household', 260, 15.0, 2200, 'cbm', 15000, 'AFN', 7000],
        ], [
            [12, 'sealed', 'Guangzhou'], [8, 'shipped', 'Nansha port'],
        ], [
            [9, 'cx_transport', 'agent', 'liwei', 'USD', 1850, 'Ocean freight Nansha → Karachi'],
            [9, 'cx_agent', 'agent', 'liwei', 'USD', 300, 'Loading commission'],
        ]);

        // ------------------------------------------------------------------
        // CN 9: Dubai, sealed, waiting for the ship.
        $this->container('c9', 7, [
            'number' => 'MSCU7702316', 'type' => 'full', 'size' => '20GP', 'origin_country' => 'United Arab Emirates', 'origin_city' => 'Dubai',
            'port' => 'Jebel Ali', 'entry' => 'Islam Qala', 'route' => 'r2', 'ship_line' => 'MSC', 'seal_number' => 'MSC 7769140',
            'agent' => 'rashid', 'warehouse' => 'herat', 'capacity_cbm' => '33', 'eta_in' => 28,
        ], [
            ['mna', 'Generators and UPS', 'Electronics', 45, 19.0, 6200, 'fixed', 2600, 'USD', 38000],
        ], [
            [2, 'sealed', 'Dubai: waiting for the ship'],
        ], [
            [2, 'cx_agent', 'agent', 'rashid', 'AED', 1100, 'Loading and documents'],
        ]);

        // ------------------------------------------------------------------
        // CN 10: loading now in Guangzhou; goods are still coming in.
        $this->container('c10', 4, [
            'number' => 'MSKU9120087', 'type' => 'shared', 'size' => '40HC', 'origin_country' => 'China', 'origin_city' => 'Guangzhou',
            'port' => 'Nansha', 'entry' => 'Torkham', 'route' => 'r1', 'ship_line' => 'Maersk',
            'agent' => 'liwei', 'warehouse' => 'kabul', 'capacity_cbm' => '68', 'eta_in' => 55,
        ], [
            ['har', 'Winter boots', 'Shoes', 220, 11.0, 2800, 'cbm', 230, 'USD', 21000],
            ['safi', 'Tablets and smart watches', 'Electronics', 40, 1.8, 300, 'fixed', 520, 'USD', 46000],
        ], [], []);

        // ------------------------------------------------------------------
        // money in from customers, and agents paid what they paid for us
        foreach ([
            [70, 'har', 'USD', 3000, null], [55, 'mna', 'USD', 2500, null], [44, 'safi', 'USD', 1196, 'c1'], [37, 'har', 'USD', 1000, 'c1'],
            [34, 'mna', 'USD', 470, 'c1'], [33, 'fn', 'AFN', 60000, null], [29, 'popal', 'USD', 1500, null], [24, 'zk', 'AFN', 70000, null],
            [19, 'hotak', 'USD', 2000, null], [17, 'sultani', 'USD', 3000, null], [12, 'fn', 'USD', 1000, 'c2'], [10, 'popal', 'USD', 1260, 'c2'],
            [6, 'mna', 'AFN', 140000, null], [4, 'sultani', 'USD', 1500, 'c3'], [2, 'hotak', 'USD', 1200, null], [1, 'har', 'AFN', 105000, null],
            [31, 'safi', 'USD', 966, 'c1'], [26, 'har', 'USD', 4000, 'c1'], [22, 'mna', 'USD', 3000, null], [18, 'popal', 'USD', 2000, null], [13, 'zk', 'AFN', 120000, null],
            [8, 'hotak', 'USD', 1500, null], [7, 'sultani', 'USD', 2000, null], [3, 'mna', 'USD', 2500, 'c3'], [0, 'popal', 'USD', 1000, null],
        ] as [$ago, $who, $code, $amount, $container]) {
            $this->at($ago, fn () => Money::voucher('receipt', 'customer', $this->customers[$who]->id, $this->cash($code), $amount, null, $this->customers[$who]->currency, null, today_iso(),
                $container ? $this->containers[$container]->id : null, $this->customers[$who]->name, __('Payment for freight')));
        }
        foreach ([
            [65, 'liwei', 'USD', 2150], [42, 'hayat', 'AFN', 300000], [38, 'liwei', 'USD', 2000], [33, 'zhang', 'USD', 1500], [20, 'hayat', 'AFN', 290000],
            [16, 'rashid', 'USD', 1470], [15, 'reza', 'USD', 1500], [10, 'mehmet', 'USD', 2500], [5, 'zhang', 'USD', 750],
        ] as [$ago, $who, $code, $amount]) {
            $this->at($ago, fn () => Money::voucher('payment', 'agent', $this->agents[$who]->id, $this->cash($code), $amount, null, $this->agents[$who]->currency, null, today_iso(),
                null, $this->agents[$who]->name, __('Settlement of container costs')));
        }

        // the office: rent, bills, salaries
        foreach ([[88, 'expense_rent', 1200, 'Office rent'], [58, 'expense_rent', 1200, 'Office rent'], [28, 'expense_rent', 1200, 'Office rent'],
            [60, 'expense_telephone', 85, 'Internet and phones'], [30, 'expense_telephone', 85, 'Internet and phones'], [45, 'expense_utilities', 140, 'Electricity'],
            [15, 'expense_utilities', 155, 'Electricity'], [40, 'expense_admin', 230, 'Stationery and printer'], [9, 'expense_fuel', 120, 'Fuel for the office car']] as [$ago, $key, $amount, $text]) {
            $this->at($ago, fn () => ExpenseService::record($this->branch, AccountCategory::byKey($key), today_iso(), $amount, $this->cash('USD'), __($text)));
        }
        // salaries of the last two months, paid on the 2nd of the next month
        $payday = today()->startOfMonth()->addDay();
        foreach ([$payday->copy()->subMonthNoOverflow(), $payday] as $day) {
            if ($day->lt(today())) {
                $month = $day->copy()->subMonthNoOverflow()->format('Y-m');
                $this->at((int) $day->diffInDays(today()), fn () => Payroll::run($this->branch, $month, $this->cash('USD')));
            }
        }
    }

    /** Customers, agents, warehouses, staff, rates and the money the company starts with. */
    private function start(): void
    {
        $usd = $this->cur['USD'];
        $afn = $this->cur['AFN'];
        foreach (['AFN' => '70.40', 'CNY' => '7.24', 'AED' => '3.6725', 'TRY' => '34.60', 'PKR' => '281', 'IRR' => '820000'] as $code => $rate) {
            if (isset($this->cur[$code])) {
                Rates::set($this->branch, $this->cur[$code], $rate);
            }
        }

        // the owner puts in 90,000 USD; the office starts with 1,500,000 AFN in cash
        $shareholder = Shareholder::create(['name' => $this->owner->name, 'share_percent' => 100, 'is_active' => true]);
        CapitalService::record($shareholder, 'contribution', today_iso(), 90000, $this->cash('USD'), null, __('Capital to start the company'));
        Ledger::post($this->branch, 'opening', today_iso(), __('Opening cash in afghani'), [
            ['account' => $this->cash('AFN'), 'debit' => '1500000'],
            ['account' => Accounts::open($this->branch, 'opening_cash', 'opening_balance', 'Opening balances'), 'credit' => Rates::toBase('1500000', $afn, $this->branch)],
        ]);

        foreach ([
            'har' => ['Haji Abdul Rahim', 'Rahim Trading Company', 'HAR-KBL', '0799 112 340', 'Kabul', 'Mandawi market, shop 14', 'USD'],
            'mna' => ['Mohammad Nasir Ahmadzai', 'Ahmadzai Electronics', 'MNA', '0700 245 118', 'Kabul', 'Shahr-e-Naw, Kabul', 'USD'],
            'sultani' => ['Gul Ahmad Sultani', 'Sultani Textiles', 'SULTANI', '0791 330 552', 'Herat', 'Chahar Sou bazaar, Herat', 'USD'],
            'zk' => ['Zabihullah Karimi', 'Karimi Home Appliances', 'ZK-MZR', '0788 410 905', 'Mazar-i-Sharif', 'Rawza road, Mazar', 'AFN'],
            'hotak' => ['Bashir Ahmad Hotak', 'Hotak Auto Parts', 'HOTAK', '0703 662 017', 'Kandahar', 'Herat bazaar, Kandahar', 'USD'],
            'fn' => ['Fawad Noori', 'Noori Cosmetics', 'FN', '0729 018 774', 'Kabul', 'Kart-e-Parwan, Kabul', 'AFN'],
            'popal' => ['Shafiq Popal', 'Popal Furniture', 'POPAL-JBD', '0777 903 228', 'Jalalabad', 'Talashi square, Jalalabad', 'USD'],
            'safi' => ['Abdul Wahid Safi', 'Safi Mobile Center', 'SAFI', '0794 551 600', 'Kabul', 'Kabul city center, floor 2', 'USD'],
        ] as $key => [$name, $company, $mark, $phone, $city, $address, $code]) {
            $this->customers[$key] = Customer::create(['code' => Sequence::next('C'), 'name' => $name, 'company' => $company, 'mark' => $mark, 'phone' => $phone, 'whatsapp' => $phone,
                'country' => 'Afghanistan', 'city' => $city, 'address' => $address, 'currency_id' => $this->cur[$code]->id, 'is_active' => true, 'branch_id' => $this->branch->id, 'created_by' => $this->owner->id]);
        }
        // two customers came with what they owed on the old books
        Money::opening('customer', $this->customers['har']->id, 'owes_us', $usd, 2400, null, today_iso(), __('Balance from the old books'));
        Money::opening('customer', $this->customers['sultani']->id, 'owes_us', $usd, 850, null, today_iso(), __('Balance from the old books'));

        foreach ([
            'liwei' => ['Li Wei', 'Guangzhou Hengtong Logistics', 'loading', 'China', 'Guangzhou', '+86 138 2716 4410', 'USD'],
            'zhang' => ['Zhang Min', 'Yiwu Silk Road Cargo', 'loading', 'China', 'Yiwu', '+86 159 5792 3108', 'CNY'],
            'rashid' => ['Rashid Al Mansoori', 'Jebel Ali Shipping LLC', 'loading', 'United Arab Emirates', 'Dubai', '+971 50 418 2290', 'AED'],
            'mehmet' => ['Mehmet Yılmaz', 'Anadolu Lojistik', 'transport', 'Turkey', 'Istanbul', '+90 532 640 1187', 'USD'],
            'reza' => ['Reza Ahmadi', 'Bandar Abbas Transit Co.', 'transport', 'Iran', 'Bandar Abbas', '+98 917 330 4421', 'USD'],
            'hayat' => ['Hayatullah Shinwari', 'Torkham Clearing Services', 'clearing', 'Afghanistan', 'Torkham', '0772 118 905', 'AFN'],
        ] as $key => [$name, $company, $kind, $country, $city, $phone, $code]) {
            $this->agents[$key] = Agent::create(['code' => Sequence::next('AG'), 'name' => $name, 'company' => $company, 'kind' => $kind, 'country' => $country, 'city' => $city,
                'phone' => $phone, 'whatsapp' => $phone, 'currency_id' => $this->cur[$code]->id, 'is_active' => true]);
        }

        // warehouse managers: they sign in and hand goods over against GRNs. The owner sets their passwords on the Users page.
        foreach (['kabul' => 'Gul Agha Wardak', 'herat' => 'Nasrullah Herawi'] as $key => $name) {
            $user = User::create(['name' => $name, 'email' => $key.'.warehouse@demo.fida.af', 'password' => Str::random(32), 'branch_id' => $this->branch->id, 'is_active' => true]);
            $user->assignRole('Warehouse Manager');
            $this->managers[$key] = $user;
        }
        $this->warehouses['kabul'] = Warehouse::create(['branch_id' => $this->branch->id, 'name' => 'Kabul Main Warehouse', 'location' => 'Pul-e-Charkhi road, Kabul', 'phone' => '0799 400 210',
            'manager_id' => $this->managers['kabul']->id, 'rent_basis' => 'carton', 'rent_rate' => '0.10', 'free_days' => 5, 'is_active' => true]);
        $this->warehouses['herat'] = Warehouse::create(['branch_id' => $this->branch->id, 'name' => 'Herat Warehouse', 'location' => 'Islam Qala road, Herat', 'phone' => '0791 220 887',
            'manager_id' => $this->managers['herat']->id, 'rent_basis' => 'cbm', 'rent_rate' => '0.40', 'free_days' => 10, 'is_active' => true]);

        TransportRoute::create(['from' => 'China (Nansha, Ningbo, Shanghai)', 'to' => 'Kabul', 'via' => 'Karachi → Torkham']);
        TransportRoute::create(['from' => 'Dubai / Bandar Abbas', 'to' => 'Herat', 'via' => 'Islam Qala']);
        TransportRoute::create(['from' => 'Istanbul', 'to' => 'Kabul', 'via' => 'Tehran → Islam Qala']);
        Party::create(['kind' => 'consignee', 'name' => setting('company_name') ?: 'Fida Transport', 'address' => 'Kabul, Afghanistan', 'phone' => '0799 000 111']);
        Party::create(['kind' => 'notify', 'name' => 'Torkham Clearing Services', 'address' => 'Torkham, Nangarhar', 'phone' => '0772 118 905']);

        $designations = Designation::orderBy('id')->get();
        $pick = fn (string $name) => ($designations->firstWhere('name', $name) ?? $designations->first())->id;
        foreach ([['Ahmad Jawid Rahimi', 'Operations manager', 950], ['Mursal Hakimi', 'Finance officer', 800], ['Gul Agha Wardak', 'Warehouse manager', 520],
            ['Nasrullah Herawi', 'Warehouse manager', 480], ['Samiullah Noori', 'Loading clerk', 400], ['Khalid Amiri', 'Driver', 300]] as [$name, $designation, $salary]) {
            Employee::create(['branch_id' => $this->branch->id, 'code' => Sequence::next('E'), 'name' => $name, 'designation_id' => $pick($designation), 'phone' => '07'.random_int(70, 99).' '.random_int(100, 999).' '.random_int(100, 999),
                'hired_on' => now()->subMonths(random_int(4, 30))->toDateString(), 'salary' => $salary, 'is_active' => true]);
        }
    }

    /**
     * A container: opened $ago days ago, its goods, then its moves and costs on their days.
     * Goods: [customer, description, kind, cartons, cbm, kg, basis, rate, currency, goods value USD].
     */
    private function container(string $key, int $ago, array $c, array $goods, array $moves, array $costs, array $pieces = []): void
    {
        $this->at($ago, function () use ($key, $c) {
            $this->containers[$key] = Cargo::create(array_filter([
                'number' => $c['number'] ?? null, 'type' => $c['type'], 'size' => $c['size'], 'origin_country' => $c['origin_country'], 'origin_city' => $c['origin_city'],
                'loading_port_id' => Port::where('name', 'like', $c['port'].'%')->value('id'), 'entry_port_id' => Port::where('name', 'like', $c['entry'].'%')->value('id'),
                'route_id' => TransportRoute::orderBy('id')->skip((int) substr($c['route'], 1) - 1)->value('id'),
                'ship_line' => $c['ship_line'] ?? null, 'bl_number' => $c['bl_number'] ?? null, 'seal_number' => $c['seal_number'] ?? null,
                'truck_number' => $c['truck_number'] ?? null, 'driver_name' => $c['driver_name'] ?? null, 'driver_phone' => $c['driver_phone'] ?? null,
                'agent_id' => $this->agents[$c['agent']]->id, 'warehouse_id' => $this->warehouses[$c['warehouse']]->id,
                'consignee_id' => Party::where('kind', 'consignee')->value('id'), 'notify_party_id' => Party::where('kind', 'notify')->value('id'),
                'capacity_cbm' => $c['capacity_cbm'], 'loading_date' => today_iso(), 'eta' => today()->addDays($c['eta_in'])->toDateString(), 'free_days' => 7,
            ], fn ($v) => $v !== null));
        });
        foreach ($goods as $i => [$who, $description, $kind, $cartons, $cbm, $kg, $basis, $rate, $code, $value]) {
            $this->at(max($ago - intdiv($i, 2), 0), function () use ($key, $who, $description, $kind, $cartons, $cbm, $kg, $basis, $rate, $code, $value, $pieces) {
                $customer = $this->customers[$who];
                $this->items[$key.'.'.$who] = Cargo::addItem($this->containers[$key], [
                    'customer_id' => $customer->id, 'mark' => $customer->mark, 'description' => $description, 'hs_code' => $this->hs($kind),
                    'cartons' => $cartons, 'pieces' => $pieces[$who] ?? $cartons * random_int(6, 24), 'cbm' => $cbm, 'weight' => $kg, 'basis' => $basis, 'rate' => $rate,
                    'currency_id' => $this->cur[$code]->id, 'goods_value' => $value, 'sample_taken' => random_int(0, 2) === 0,
                ]);
            });
        }
        foreach ($moves as [$when, $status, $location]) {
            $this->at($when, fn () => Cargo::move($this->containers[$key]->fresh(), $status, today_iso(), $location, null, $status === 'unloaded' ? $this->containers[$key]->warehouse_id : null));
        }
        foreach ($costs as [$when, $category, $paidBy, $agent, $code, $amount, $text]) {
            $this->at($when, fn () => Costs::record($this->containers[$key], AccountCategory::byKey($category), today_iso(), $paidBy === 'cash' ? 'account' : 'agent',
                $paidBy === 'cash' ? $this->cash($code) : null, $agent ? $this->agents[$agent] : null, $this->cur[$code], $amount, null, __($text)));
        }
    }

    /**
     * A GRN for one customer's goods of a container, then its DNs (each [days ago, [cartons per line], vehicle, driver])
     * by the warehouse manager, and the office closing it ($closeAgo, or left open when null).
     */
    private function release(string $key, int $ago, string $container, string $who, array $cartons, string $rentPaid, string $receiver, array $dns, ?int $closeAgo): void
    {
        $this->at($ago, function () use ($key, $container, $who, $cartons, $rentPaid, $receiver) {
            $item = $this->items[$container.'.'.$who]->fresh();
            $warehouse = $item->warehouse;
            $rent = Releases::suggestedRent($item, $cartons[0], $warehouse);
            $this->grns[$key] = Releases::issue($this->customers[$who], $warehouse, [$item->id => $cartons[0]], today_iso(), [
                'amount' => $rent['amount'], 'account_id' => $rentPaid === 'office' ? $this->cash('USD')->id : null, 'currency_id' => $this->cur['USD']->id,
            ], $receiver, $this->customers[$who]->phone, $rent['days'] ? __(':days days stored after the free days', ['days' => $rent['days']]) : null);
        });
        foreach ($dns as [$when, $counts, $vehicle, $driver]) {
            $this->at($when, function () use ($key, $counts, $vehicle, $driver, $receiver) {
                $grn = $this->grns[$key]->fresh();
                $manager = $this->managers[$grn->warehouse_id === $this->warehouses['kabul']->id ? 'kabul' : 'herat'];
                $line = $grn->lines()->first();
                $this->as($manager, fn () => Releases::deliver($grn, [$line->id => $counts[0]], today_iso(), $receiver, $vehicle, null, [
                    'receiver_phone' => $grn->receiver_phone, 'driver_name' => $driver, 'driver_phone' => '07'.random_int(70, 99).' '.random_int(100, 999).' '.random_int(100, 999),
                ]));
            });
        }
        if ($closeAgo !== null) {
            $this->at($closeAgo, fn () => Releases::close($this->grns[$key]->fresh(), __('All goods taken')));
        }
    }

    private function hs(string $kind): ?string
    {
        return ['Shoes' => '6403.99', 'Electronics' => '8528.72', 'Accessories' => '8504.40', 'Cosmetics' => '3304.99', 'Furniture' => '9401.61', 'Kitchenware' => '7323.93',
            'Auto parts' => '8708.30', 'Textiles' => '5407.52', 'Tyres' => '4011.10', 'Carpets' => '5703.30', 'Mobile phones' => '8517.13', 'Home appliances' => '8516.71',
            'Household' => '3924.10'][$kind] ?? null;
    }
}
