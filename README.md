# Laravel Payment Management System

This project is a Laravel-based API for managing orders and payments, 
It demonstrates payment processing, extensible payment gateway integration, and clean architecture using the Strategy Pattern.

---

## API Documentation (Postman)

The API endpoints for this application are documented using **Postman**.

You can view and test the full collection (including authentication and payment flows) using the link below:

👉 **Postman Documentation:**
https://documenter.getpostman.com/view/26437027/2sBXc7JiPC

---

## Setup Instructions

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL / PostgreSQL / SQLite
- Laravel CLI (optional)

---

### 1. Clone the Repository
```bash
git clone <repository-url>
cd <project-directory>
```
---

### 2. Install Dependencies
```bash
composer install
```

---

### 3. Environment Setup

- Create the environment file:
```bash
cp .env.example .env
```
- Generate the application key:
```bash
php artisan key:generate
```
- Generate the JWT secret key:
```bash
php artisan jwt:secret
```
---
### 4. Configure Database

- Update the database credentials in .env:
```bash
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

- Run migrations:
```bash
php artisan migrate
```
---
### 5. Configure Payment Gateways

- Payment gateway credentials are managed via environment variables.

- Example .env configuration:
```bash
DEFAULT_PAYMENT_GATEWAY=credit_card

CREDIT_CARD_API_KEY=cc_test_key
CREDIT_CARD_SECRET=cc_secret

PAYPAL_CLIENT_ID=paypal_client_id
PAYPAL_SECRET=paypal_secret
```
---
### 6. Run the Application
```bash
php artisan serve
```

- Application will be available at:
```bash
http://127.0.0.1:8000
```
---
## Payment Gateway Extensibility

The payment system is designed to be easily extensible using the Strategy Pattern, allowing new payment gateways to be added with minimal code changes.

---

### Strategy Pattern Implementation

- All payment gateways implement a common interface:
`PaymentGatewayInterface`
- The core payment logic depends on the interface rather than concrete implementations.
- Gateway selection happens dynamically at runtime.

---

### Configuration-Driven Gateway Resolution

Available payment gateways are registered in:
```bash
config/payments.php
```

Example:
```bash
'gateways' => [
    'credit_card' => [
        'class' => App\Payments\Gateways\CreditCardGateway::class,
        'api_key' => env('CREDIT_CARD_API_KEY'),
        'secret' => env('CREDIT_CARD_SECRET'),
    ]
],
```

The system resolves the appropriate gateway based on the selected payment method and executes its logic.

---

### Adding a New Payment Gateway

To add a new payment gateway:

1. Create a new gateway class implementing `PaymentGatewayInterface`
2. Add required credentials to `.env`
3. Register the gateway in `config/payments.php`
4. Add the gateway as an enum to `App\Enums\PaymentMethodEnum.php`

No changes to existing business logic or controllers are required.
