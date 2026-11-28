# Fida Transport

A multi-tenant (SaaS) system for transport and transit companies that bring containers from
China, Dubai, Turkey, Iran and other countries to Afghanistan. By Fida Technologies.

Every company has its own address and its own database, runs several branches (offices in
Guangzhou, Dubai, Kabul ...), and works in Dari, Pashto and English with Shamsi or Gregorian dates.
It is built on the fida-sarafi template: the same administrator panel, screens and way of working,
in navy and orange.

The 2019 system is kept on the branch `legacy-2019`.

## What it does

- **Containers**: full or shared, 20/40/45 ft, LCL or truck; origin, ports, border, route, ship line,
  B/L, seal, ETA, free days, consignee / notify party / shipper, scanned documents.
- **Goods of the customers** in each container: cartons, pieces, CBM, kg, charged per CBM, kg, ton,
  carton, piece or a fixed amount, in any currency with its rate, with discount, goods value and samples.
  Every goods line is charged to its customer at once (debit on his account).
- **Papers**: commercial invoice, packing list, sample list and loading list (by customer, with charges),
  ready to print or save as PDF.
- **Tracking**: the way of a container (loading → sealed → shipped → in transit → at the border →
  customs → arrived → unloaded → completed), a line for every move, a tracking board and late-ETA warnings.
- **Container expenses**: customs, transport, agent allowance, port, border, labour, demurrage, documents ...
  paid by the company (cash, bank or sarafi) or by an **agent with his own money**, which is then owed to
  the agent until he is paid.
- **Money in and out**: receipts (credit on the account of who paid) and payments (debit on the account
  of who was paid) with customers, agents and employees; the money can be in one currency and written on
  the account in another, at the two rates. Printable vouchers; opening balances from the old books.
- **Warehouses and GRNs**: unloading puts the goods into a warehouse; the office issues a GRN with the
  warehouse rent (paid at the office or written on the customer's account); the warehouse manager hands the
  goods over all at once or carton by carton; what is not taken stays until the office closes the GRN.
- **Reports**: profit and loss of every container, balance sheet, income statement, customer and agent
  balances and statements, expenses, container status, GRNs, warehouse stock, trial balance, roznamcha,
  treasury, payroll. Every list downloads to Excel or PDF.
- From the template: branches, users, roles and permissions, HR (employees, attendance, leave, payroll),
  office expenses, liabilities, fixed assets and depreciation, shareholders and capital, period closing,
  audit log, and the SaaS panel (clients, licences, invoices, payments, resellers, tickets, backups, health).

## Money

The books are kept in **USD**. Every amount is kept in its own currency and as its value in USD.
A rate is written as how many units of a currency one US dollar buys (1 USD = 70 AFN). Each branch keeps
its rates on the Exchange Rates page; every form offers them and can change them for that paper.
Double-entry throughout: credit is money in, debit is money out, on the account of the customer or agent.

## Stack

Laravel 13, PHP 8.3 or newer, MySQL 8, Blade with a little JavaScript, spatie/laravel-permission.
No Node is needed: `php tools/build-assets.php` builds the CSS, JavaScript and icons.

## Set up

```
composer install
cp .env.example .env
php artisan key:generate
# create the central database named in .env (DB_DATABASE), then:
php artisan migrate
php artisan app:create-admin
```

The database user must be allowed to create databases: each company gets `transport_<short name>`.

Sign in at `http://localhost:8000/admin` and add a company, or:

```
php artisan tenants:create acme --name="Acme Cargo" --owner-name="Owner" --owner-email=owner@example.com
```

The company is then at `acme.fida-transport.test` (see `TENANT_BASE_DOMAIN` in `.env`).

After every update of the system:

```
php artisan migrate            # the central database
php artisan tenants:migrate    # the database of every company
```

## Tests

```
php artisan test
```

Tests run on SQLite. `tests/Feature/TransportTest.php` walks a container from loading to the GRN and checks
the money in every report.
