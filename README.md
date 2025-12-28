# Foodics Pay - Enterprise Payment Processing System

A high-performance, scalable payment processing system built with Laravel 12, designed to handle webhook processing and payment requests from multiple banks with exceptional performance and extensibility.

## 📦 Installation & Setup

### Prerequisites
- Docker & Docker Compose
- Git

### Installation Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd foodics-pay
```

2. **Start Laravel Sail**
```bash
./vendor/bin/sail up -d
```

3. **Install dependencies**
```bash
./vendor/bin/sail composer install
```

4. **Setup environment**
```bash
cp .env.example .env
./vendor/bin/sail artisan key:generate
```

5. **Run migrations**
```bash
./vendor/bin/sail artisan migrate
```

6. **Seed banks**
```bash
./vendor/bin/sail artisan db:seed --class=BankSeeder
```

### Queue Setup

The application uses Laravel Queues for asynchronous webhook processing. Configure your queue driver in `.env`:

```env
QUEUE_CONNECTION=database  # or redis, sqs, etc.
```

**Start queue worker:**
```bash
./vendor/bin/sail artisan queue:work
```

**In production,we use supervisor or similar process manager to keep queue workers running.**

### Testing

Run the test suite:
```bash
# Run all tests
./vendor/bin/sail artisan test
```

## 📊 Database Design

### Entity Relationship Diagram

```
┌─────────────┐
│   banks     │
├─────────────┤
│ id (PK)     │
│ name        │
│ key (UNIQUE)│
│ service_class│
└──────┬──────┘
       │
       │ 1:N
       │
┌──────▼──────────────┐
│    webhooks         │
├─────────────────────┤
│ id (PK)             │
│ bank (FK → banks.key)│
│ status (ENUM)       │
│ has_error (BOOL)    │
│ payload (LONGTEXT)  │
│ processed_at        │
│ finalized_at        │
└──┬──────────────┬───┘
   │              │
   │ 1:N          │ 1:N
   │              │
┌──▼──────┐  ┌───▼──────────────────┐
│transactions│ │webhook_transaction_│
├───────────┤  │      _logs          │
│ id (PK)  │  ├─────────────────────┤
│ uuid     │  │ id (PK)             │
│ bank_id  │  │ webhook_id (FK)     │
│ webhook_id│ │ bank_id (FK)        │
│ reference│  │ message             │
│ amount   │  │ payload              │
│ meta_data│  └─────────────────────┘
└──────────┘
```

### Table Descriptions

## `banks`
**Purpose:** Central registry of all supported banks and their configurations.

- `key` - Unique identifier for routing (e.g., 'foodics', 'acme')
- `service_class` - Fully qualified class name for bank-specific service
- **Why:** Enables dynamic bank resolution without hardcoding. Adding a new bank is just adding a record.

## `webhooks`
**Purpose:** **Ingestion layer** - Stores ALL incoming webhook requests before processing.

- `payload` (LONGTEXT) - Complete raw webhook payload (supports 1000+ transactions)
- `status` - Processing state: `pending`, `processing`, `done`, `failed`, `partial`
- `has_error` - Quick flag to identify webhooks with transaction failures
- `processed_at` - Timestamp when processing started
- `finalized_at` - Timestamp when processing completed
- **Indexes:** `bank`, `status` for efficient querying

**Critical Design Decision:** 
- **We store webhooks BEFORE processing** - This ensures zero data loss
- If queue is down, webhooks are safely stored and can be processed later
- Duplicate webhooks are stored (idempotency handled at transaction level)
- **Can stop processing without dropping incoming webhooks** - All webhooks are persisted first

## `transactions`
**Purpose:** Stores successfully parsed and validated transactions.

- `uuid` - Unique identifier for distributed systems
- `reference` - Bank-provided transaction reference
- `amount` - Decimal with 2 precision
- `amount_in_minors` - Amount in smallest currency unit (for precision)
- `meta_data` (JSON) - Flexible storage for bank-specific data
- **Unique constraint:** `(bank_id, reference)` - Prevents duplicate transactions
- **Indexes:** `transaction_date` for reporting queries

**Why bulk-optimized:**
- Uses `insertOrIgnore` for high-throughput bulk inserts
- Single query for 1000+ transactions and flexibility to use chunks
- Handles duplicates gracefully

## `webhook_transaction_logs`
**Purpose:** **Critical for debugging and audit trail** - Stores ALL failed transaction parsing attempts.

- `webhook_id` - Links to the webhook that contained the failed transaction
- `bank_id` - Links to the bank that sent the webhook
- `payload` - **Complete raw line/payload that failed** (for debugging)
- `message` - Error message explaining why parsing failed

**Why This Table Exists:**
1. **Error Isolation** - Failed transactions don't stop valid ones. Each failure is logged separately.
2. **Audit Trail** - Complete record of what was received vs. what was processed
3. **Debugging** - Full payload stored allows developers to reproduce and fix parsing issues
4. **Compliance** - Financial systems require complete audit logs
5. **Retry Capability** - Can identify and retry specific failed transactions later using manual command the code open to dispatch failed webhooks that has error flag
6. **Monitoring** - Track parsing success rates per bank, identify problematic formats

**Example Scenario:**
A webhook contains 100 transactions. 95 parse successfully → stored in `transactions`. 5 fail → stored in `webhook_transaction_logs`. The webhook is marked `done` with `has_error=true`. All 100 are accounted for.

## 🏗️ Project Overview

### Clean Architecture

Our application follows **Clean Architecture** principles with clear separation of concerns:

```
┌─────────────────────────────────────────┐
│         Presentation Layer              │
│  Controllers, Requests, Routes          │
└──────────────┬──────────────────────────┘
               │
┌──────────────▼──────────────────────────┐
│         Application Layer                │
│  Services (Business Logic)               │
│  - WalletService                         │
│  - WebhookService                        │
│  - BankService (per bank)                │
└─────────────────────────┬───────────────┘
                          │
┌────────────────--┐  ────▼──────────────┐
│  Domain Layer    │--│     │
│  Models          │  │  Repositories      │
│  (Relations Only)│  │  (Queries Only)    │
└──────────────────┘  └───────────────────┘
```

**Layer Responsibilities:**

1. **Models (Domain Layer)**
   - **Only responsible for:** Eloquent relationships, casts, fillable attributes
   - **NOT responsible for:** Business logic, queries, data manipulation
   - Example: `Webhook::transactions()` relationship, `Transaction::bank()` relationship

2. **Repositories **
   - **Only responsible for:** Database queries, data persistence
   - **NOT responsible for:** Business logic, validation
   - Example: `TransactionRepository::storeBulk()`, `WebhookRepository::create()`

3. **Services (Application Layer)**
   - **Only responsible for:** Business logic, orchestration, validation
   - **NOT responsible for:** Direct database access, HTTP concerns
   - Example: `WalletService::receiveMoney()`, `WebhookService::storeWebhook()`

### Webhook Processing Flow

#### 1. Ingestion (Zero Data Loss)

```
Incoming Webhook Request
    ↓
WebhookController.store()
    ↓
WebhookService.storeWebhook()
    ↓
┌─────────────────────────────────────┐
│  IMMEDIATELY Store in Database      │
│  - Status: Pending                   │
│  - Full payload saved                │
│  - Returns 200 OK (< 50ms)          │
└──────────────┬──────────────────────┘
               │
               ↓
    ProcessWebhookJob::dispatch(webhook_id)
```

**Key Features:**
- ✅ **Webhooks stored BEFORE processing** - Zero data loss guarantee
- ✅ **Queue can be down** - Webhooks safely stored, processed when queue resumes
- ✅ **Duplicate handling** - All webhooks stored, idempotency at transaction level
- ✅ **Can stop processing** - Pause queue workers, webhooks still ingested
- ✅ **Fast API response** - Returns immediately, processing happens async

#### 2. Processing (Error Isolation)

```
ProcessWebhookJob executes
    ↓
Webhook status → Processing
    ↓
WalletService.receiveMoney()
    ├─→ Get bank instance (Strategy Pattern)
    ├─→ Parse webhook → BankWebhookParser.parse()
    │   ├─→ Line 1: Valid → ValidTransactionDTO
    │   ├─→ Line 2: Valid → ValidTransactionDTO
    │   ├─→ Line 3: Invalid → FailTransactionDTO (logged, continues)
    │   ├─→ Line 4: Valid → ValidTransactionDTO
    │   └─→ ... (processes ALL lines)
    │
    ├─→ Bulk Insert Valid Transactions
    │   └─→ Single INSERT query for all valid transactions
    │
    ├─→ Bulk Insert Failed Transactions
    │   └─→ Single INSERT query for all failed transaction logs
    │
    └─→ Update Webhook Status
        ├─→ Status: Done
        └─→ has_error: true (if any failures)
```

**Critical Design Principles:**

1. **Error Isolation**
   - One transaction failure **NEVER stops** processing of other transactions
   - Each line parsed independently with try-catch
   - Failed transactions logged to `webhook_transaction_logs`
   - Valid transactions continue to be processed

2. **Bulk Operations**
   - All valid transactions inserted in **single query**
   - All failed transactions logged in **single query**
   - Performance: 1000 transactions in < 2.5 seconds

3. **Idempotency**
   - Duplicate transactions handled by unique constraint `(bank_id, reference)`
   - `insertOrIgnore` prevents duplicate errors
   - Safe to retry webhooks multiple times

#### 3. Architecture Patterns

**Strategy Pattern (Bank Parsers)**
```php
// Each bank has isolated parser
FoodicsBankWebhookParser implements BankWebhookParserInterface
AcmeBankWebhookParser implements BankWebhookParserInterface

// Dynamic resolution via Bank model
$bank->getInstance() → Returns appropriate BankService
```

**Why Strategy Pattern:**
- Add new banks without touching existing code
- Each bank's format completely isolated
- Easy to test independently
- No conditional logic scattered in codebase

**Repository Pattern**
```php
TransactionRepository implements TransactionRepositoryInterface
WebhookRepository implements WebhookRepositoryInterface

// Services depend on interfaces, not implementations
```

**Why Repository Pattern:**
- Testability - Easy to mock in tests
- Flexibility - Swap implementations
- Maintainability - Centralized data access

### Payment Request Flow (Send Money)

#### Builder Pattern for XML Generation

```
PaymentController.store()
    ↓
PaymentRequestDTO validation
    ↓
WalletService.sendMoney()
    ├─→ Get bank by key
    ├─→ Get bank service instance
    └─→ BankService.generatePaymentXml()
        └─→ PaymentRequestBuilder (Builder Pattern)
            ├─→ setTransferInfo()
            ├─→ setSenderInfo()
            ├─→ setReceiverInfo()
            ├─→ setNotes()
            ├─→ setPaymentType()
            ├─→ setChargeDetails()
            └─→ getXml() → Returns XML string
```

**Why Builder Pattern:**
- **Flexible construction** - Build complex XML step by step
- **Reusable** - Same builder for all banks
- **Testable** - Each step can be tested independently
- **Maintainable** - Easy to add new XML elements

**Example:**
```php
$xml = $builder
    ->setTransferInfo($dto)
    ->setSenderInfo($dto)
    ->setReceiverInfo($dto)
    ->setNotes($dto->notes)
    ->getXml();
```


**Built with ❤️ for scalability, performance, and maintainability.**
