# Software Requirements Specification (SRS)
## GreenGrocer — Organic Fruits, Vegetables & Daily Essentials E-Commerce Platform

---

### Document Control
- **Document Version:** 1.0.0
- **Status:** Approved / Draft
- **Date:** November 2026
- **Project:** GreenGrocer Web Platform

---

## 1. Introduction

### 1.1 Purpose
The purpose of this Software Requirements Specification (SRS) is to provide a complete, formal description of the functional and non-functional requirements for the **GreenGrocer** platform. This document defines the system capabilities, user interactions, technical constraints, data architecture, and external interfaces necessary to build and maintain the application.

### 1.2 Document Conventions
- **MUST / SHALL:** Mandatory requirement for MVP delivery.
- **SHOULD:** Highly recommended requirement for operational excellence.
- **MAY:** Optional or future roadmap consideration.
- Requirements are indexed as:
  - `FR-x.x`: Functional Requirements
  - `NFR-x.x`: Non-Functional Requirements
  - `IFR-x.x`: Interface Requirements

### 1.3 Intended Audience
- **Software Engineers & Full-Stack Developers:** For implementation, API design, and schema modeling.
- **UI/UX Designers:** For user flow, wireframe, and interface validation.
- **Quality Assurance (QA) Engineers:** For test cases, acceptance testing, and verification.
- **Project Stakeholders & Operations Managers:** For feature sign-off and process alignment.

### 1.4 Project Scope
GreenGrocer is a web-based e-commerce platform dedicated to fresh, certified organic produce (fruits and vegetables) and daily household consumables (dairy, bakery, whole grains, and pantry staples). The platform supports:
- Consumer storefront for product browsing, variable-weight purchasing, and delivery scheduling.
- Cart, checkout, secure online and offline payment processing.
- Live order dispatch and route tracking.
- Centralized administration for batch inventory, shelf-life monitoring, and order fulfillment.

---

## 2. Overall Description

### 2.1 Product Perspective & Context
GreenGrocer operates as a modern monolith powered by **Laravel 12** on the backend and **Tailwind CSS v4** with **Vite** on the frontend. The application interacts with external services including payment gateways, SMS/email transactional dispatchers, and mapping APIs.

```mermaid
flowchart TD
    Customer([Customer]) <--> WebClient[Responsive Web App / Blade + Tailwind]
    Admin([Operations / Admin]) <--> WebClient
    DeliveryBoy([Delivery Agent]) <--> WebClient

    WebClient <--> Laravel[Laravel 12 Application Core]
    Laravel <--> DB[(Relational Database: MySQL / PostgreSQL)]
    Laravel <--> Cache[(Redis Cache & Session Store)]
    Laravel <--> Storage[(Object Storage / S3 / Local Media)]
    Laravel <--> Gateways[External Services: Stripe, Razorpay, Mailgun, Twilio, Maps]
```

### 2.2 User Classes & Characteristics

| User Role | Description | Key Responsibilities |
| :--- | :--- | :--- |
| **Customer** | End consumers purchasing groceries for household consumption. | Search produce, select delivery slots, place orders, make payments, track orders, reorder past items. |
| **Store Admin / Manager** | Operational staff managing day-to-day business. | Manage catalog, adjust inventory batches, monitor freshness windows, inspect orders, handle refunds. |
| **Fulfillment / Dispatcher** | Warehouse/store floor staff. | Pick items, verify weights, package perishable produce, assign orders to delivery personnel. |
| **Delivery Driver** | Field agents delivering packages to customer doors. | View delivery route, update delivery status, capture digital proof of delivery. |
| **System Admin** | IT / Platform maintainer. | User role permissions, system configuration, backup routines, audit logs. |

### 2.3 Operating Environment
- **Hosting Environment:** Linux (Ubuntu 22.04 LTS / 24.04 LTS), Nginx, PHP 8.2+.
- **Database Engine:** MySQL 8.0+ or PostgreSQL 15+.
- **Client Compatibility:** Modern web browsers (Google Chrome, Mozilla Firefox, Apple Safari, Microsoft Edge) with responsive mobile layouts (iOS Safari, Android Chrome).

### 2.4 Design and Implementation Constraints
- **Perishable Inventory:** Items have strict shelf lives; inventory must follow First-In, First-Out (FIFO) batch tracking.
- **Weight Variability:** Fresh produce is sold either by fixed package or by variable weight (e.g., 500g ± 50g), requiring adaptable cart and billing mechanisms.
- **Data Protection:** Personal data, delivery addresses, and payment details must comply with modern data privacy and PCI-DSS compliance standards.

---

## 3. External Interface Requirements

### 3.1 User Interfaces (UI)
- **Responsive Layout:** Mobile-first responsive design utilizing Tailwind CSS v4.
- **Accessibility:** Compliance with WCAG 2.1 Level AA (color contrast, keyboard navigability, screen-reader semantic HTML).
- **Core Views:**
  1. Storefront homepage with seasonal highlights, categories, and offers.
  2. Category & product listing with filter sidebar (organic tags, price, dietary options).
  3. Product detail view with origin farm, harvest timestamp, weight selectors, and nutritional data.
  4. Slide-out cart drawer & dedicated checkout page.
  5. Customer account portal (Order history, active deliveries, saved addresses).
  6. Admin management dashboard with visual charts and order queues.

### 3.2 Software Interfaces
- **Database:** Laravel Eloquent ORM interacting with MySQL/PostgreSQL.
- **Payment Gateways:** Stripe, PayPal, or Razorpay SDKs for credit card, debit card, UPI, and digital wallet checkout.
- **Notification Services:** Transactional emails (SMTP/Mailgun) and SMS/WhatsApp notifications (Twilio/Infobip) for order status updates.
- **Address & Geolocation:** Google Maps Geocoding API / OpenStreetMap for address autofill and delivery distance calculation.

### 3.3 Communications Interfaces
- Secure HTTP (HTTPS) using TLS 1.3 protocol.
- RESTful JSON endpoints for asynchronous cart and catalog interactions.
- Webhooks for payment gateway status callbacks.

---

## 4. System Features & Functional Requirements

### 4.1 Authentication & Profile Management
- **FR-1.1:** The system SHALL allow users to register using email and password, or one-click OAuth (Google).
- **FR-1.2:** The system SHALL provide email verification for newly registered accounts.
- **FR-1.3:** The system SHALL support secure password reset flows via temporary signed tokens.
- **FR-1.4:** Customers SHALL be able to manage an Address Book with multiple addresses tagged by type (`Home`, `Work`, `Other`) and specific delivery drop-off instructions.

### 4.2 Product Catalog & Organic Certification
- **FR-2.1:** Products SHALL belong to one or more hierarchical categories (e.g., `Organic Fruits` -> `Citrus`).
- **FR-2.2:** Each product SHALL specify its unit of sale (`piece`, `bunch`, `kg`, `g`, `pack`).
- **FR-2.3:** Each product record SHALL support organic certification metadata (Certifying agency, Farm origin, Harvest date).
- **FR-2.4:** The system SHALL display badge indicators for special dietary traits (100% Organic, Pesticide-Free, Non-GMO, Locally Grown).
- **FR-2.5:** Products with zero available stock SHALL automatically be marked as "Out of Stock" and disabled from checkout.

### 4.3 Search, Filtering & Navigation
- **FR-3.1:** The system SHALL provide real-time search auto-completion on product name, category, and farm origin.
- **FR-3.2:** The system SHALL provide multi-attribute filtering:
  - Category / Subcategory
  - Price range slider
  - Organic verification type
  - In-stock availability
  - Dietary preferences (e.g., Vegan, Gluten-free, Keto-friendly)
- **FR-3.3:** The system SHALL support sorting by Popularity, Price (Low to High / High to Low), Freshness/Arrival Date, and Rating.

### 4.4 Shopping Cart & Pricing
- **FR-4.1:** Customers SHALL be able to add, increment, decrement, and remove items from a dynamic cart without full-page reloads.
- **FR-4.2:** For weight-based items, the customer SHALL select increments (e.g., 250g, 500g, 1kg).
- **FR-4.3:** The system SHALL validate cart contents against current inventory limits prior to entering checkout.
- **FR-4.4:** The system SHALL support discount voucher codes with minimum order limits and expiration dates.
- **FR-4.5:** The cart SHALL calculate subtotal, promotional discount, delivery fees, and estimated sales taxes in real time.

### 4.5 Checkout & Delivery Scheduling
- **FR-5.1:** Customers SHALL select or create a shipping address during checkout.
- **FR-5.2:** Customers SHALL select a delivery time slot (e.g., `07:00 AM - 10:00 AM`, `05:00 PM - 08:00 PM`) for current-day or next-day fulfillment.
- **FR-5.3:** The system SHALL enforce capacity quotas per delivery slot to prevent operational overbooking.
- **FR-5.4:** Customers SHALL be able to choose between multiple payment methods:
  - Online Card / Digital Wallet
  - Cash on Delivery (COD)
- **FR-5.5:** Upon successful checkout, the system SHALL lock inventory, generate a unique Order Reference number (`#GG-XXXXX`), and dispatch an email confirmation.

### 4.6 Order Fulfillment & Tracking
- **FR-6.1:** Order states SHALL follow a controlled lifecycle:
  ```
  Pending -> Confirmed -> Packing -> Out for Delivery -> Delivered
         \-> Cancelled / Refunded
  ```
- **FR-6.2:** Customers SHALL have access to a live tracking timeline showing the real-time status of their order.
- **FR-6.3:** Customers SHALL be able to cancel an order only while it is in `Pending` or `Confirmed` status.

### 4.7 Inventory & Perishables Management (Admin)
- **FR-7.1:** Admins SHALL have an inventory console showing real-time stock levels, expiring batches, and re-order thresholds.
- **FR-7.2:** The system SHALL send automated notifications to store managers when critical produce stock drops below safe minimums.
- **FR-7.3:** Admins SHALL be able to execute inventory write-offs for damaged or expired perishable goods with logged reason codes.

---

## 5. Non-Functional Requirements (NFR)

### 5.1 Performance Requirements
- **NFR-1.1 (Response Time):** Storefront catalog pages SHALL render in under 1.5 seconds under regular traffic conditions.
- **NFR-1.2 (Search Latency):** Live autocomplete search queries SHALL return results within 300 milliseconds.
- **NFR-1.3 (Concurrency):** The system SHALL sustain up to 500 concurrent active shopping sessions on standard mid-tier cloud instances without performance degradation.

### 5.2 Security Requirements
- **NFR-2.1 (Transport Security):** All client-server communication SHALL strictly enforce HTTPS (TLS 1.3).
- **NFR-2.2 (Credential Storage):** Passwords SHALL be hashed using `Bcrypt` or `Argon2id` with proper salt rounds.
- **NFR-2.3 (Injection Prevention):** All database interactions SHALL utilize Eloquent ORM parameterized queries to eliminate SQL injection vulnerabilities.
- **NFR-2.4 (CSRF & XSS):** All forms and mutation endpoints SHALL include CSRF token verification, and output fields SHALL be auto-escaped by the Blade rendering engine.
- **NFR-2.5 (Payment Compliance):** No raw credit card or CVV details SHALL be stored or touch the application database; tokenized transactions SHALL be handled directly by the certified payment gateway.

### 5.3 Reliability, Availability & Backup
- **NFR-3.1 (Availability):** The application SHALL achieve a 99.9% uptime monthly target.
- **NFR-3.2 (Data Backups):** Database snapshots SHALL be captured daily with automated off-site synchronization and a 30-day retention cycle.
- **NFR-3.3 (Recovery Time Objective):** Recovery Time Objective (RTO) SHALL be less than 2 hours, and Recovery Point Objective (RPO) SHALL be less than 24 hours.

### 5.4 Usability & Maintainability
- **NFR-4.1 (Clean Code):** Backend code SHALL adhere strictly to PSR-12 coding guidelines and pass `laravel/pint` linting checks.
- **NFR-4.2 (Mobile Usability):** All customer actions (shopping, cart management, checkout) SHALL be fully executable on mobile viewports with tap targets of at least 44x44px.

---

## 6. Conceptual Data Model

```mermaid
erDiagram
    USERS ||--o{ ADDRESSES : "has"
    USERS ||--o{ ORDERS : "places"
    CATEGORIES ||--o{ PRODUCTS : "contains"
    PRODUCTS ||--o{ INVENTORY_BATCHES : "tracked_by"
    PRODUCTS ||--o{ ORDER_ITEMS : "included_in"
    ORDERS ||--|{ ORDER_ITEMS : "consists_of"
    ORDERS ||--|| PAYMENTS : "billed_via"
    DELIVERY_SLOTS ||--o{ ORDERS : "scheduled_for"

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string password
        string role
        timestamp created_at
    }

    ADDRESSES {
        bigint id PK
        bigint user_id FK
        string address_line1
        string address_line2
        string city
        string postal_code
        string type
        boolean is_default
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        string image_url
        text description
    }

    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        text description
        decimal price
        string unit_type
        decimal step_quantity
        boolean is_organic
        string farm_origin
        string thumbnail
    }

    INVENTORY_BATCHES {
        bigint id PK
        bigint product_id FK
        string batch_number
        integer quantity_available
        date harvest_date
        date expiry_date
    }

    DELIVERY_SLOTS {
        bigint id PK
        date delivery_date
        time start_time
        time end_time
        integer max_capacity
        integer booked_count
    }

    ORDERS {
        bigint id PK
        string order_number UK
        bigint user_id FK
        bigint address_id FK
        bigint delivery_slot_id FK
        decimal total_amount
        string status
        string payment_status
        timestamp created_at
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        decimal quantity
        decimal unit_price
        decimal subtotal
    }

    PAYMENTS {
        bigint id PK
        bigint order_id FK
        string transaction_id UK
        string gateway
        decimal amount
        string status
        timestamp paid_at
    }
```

---

## 7. Verification & Acceptance Criteria

| Feature | Acceptance Criteria |
| :--- | :--- |
| **Catalog Browsing** | User can browse organic fruits, vegetables, and daily goods, filter by category and organic tags, and view pricing per weight/unit. |
| **Cart & Weight Selection** | User can select fractional quantities (e.g., 0.5 kg, 1 kg) with real-time price updates in the shopping basket. |
| **Delivery Scheduling** | User cannot complete checkout without selecting an available delivery time slot that has remaining capacity. |
| **Order Placement** | Upon completing payment or choosing COD, user receives an order confirmation screen and email with unique order ID `#GG-XXXXX`. |
| **Admin Order Pipeline** | Admin can update status from `Pending` to `Delivered`, with real-time updates visible to the customer. |
| **Inventory Tracking** | Stock reduces automatically upon order confirmation; out-of-stock items cannot be added to cart. |

---

## 8. Appendix & Glossary

- **Organic Produce:** Agricultural items grown without synthetic fertilizers, pesticides, or GMOs.
- **FIFO (First-In, First-Out):** Inventory valuation and dispatch method where oldest batches are sold first.
- **COD:** Cash on Delivery.
- **SKU:** Stock Keeping Unit.
- **Slot Capacity:** Maximum number of deliveries the logistics team can fulfill within a specific time window.

