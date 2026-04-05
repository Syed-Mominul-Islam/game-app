# NazCityERP

![NazCityERP Logo](https://www.nazrulcity.com/images/icons/logo.svg)

NazCityERP is a comprehensive and scalable enterprise resource planning system built with Laravel, designed to automate and integrate core business processes. It provides a powerful suite of tools for Customer Relationship Management (CRM), Human Resource Management (HRM), Accounting, Project and Product Management, Inventory, and Sales. NazCityERP is designed to improve efficiency, streamline operations, and give businesses the insights they need to make data-driven decisions.

## Features

### 1. **Customer Relationship Management (CRM)**
   - **Lead Management & Tracking**: Capture and track leads from various channels, ensuring no opportunity is missed.
   - **Contact Database**: Manage your contacts with advanced tagging and segmentation to target specific customer groups.
   - **Sales Pipeline & Deal Stages**: Visualize your sales funnel and track deals through various stages.
   - **Task Reminders & Automated Follow-ups**: Set reminders for follow-ups and automate task management to improve sales efficiency.
   - **Activity Logging**: Keep detailed logs of all customer interactions, including calls, emails, and meetings.
   - **Notes and Document Attachment**: Add important notes and attach documents relevant to each customer.
   - **Performance Dashboards**: Access real-time dashboards to monitor team and individual performance.
   - **Reports**: Generate detailed reports on lead status, conversion rates, sales rep performance, and customer lifetime value.

### 2. **Human Resource Management (HRM)**
   - **Employee Profiles**: Manage employee information, including designation, department, and personal details.
   - **Attendance Tracking**: Track employee attendance with options for manual entry or mobile punch-in.
   - **Leave Requests & Approval Workflow**: Manage leave requests with an approval workflow for better leave management.
   - **Payroll Management**: Handle employee salaries with a breakdown of components like basic pay, bonuses, and deductions.
   - **Holiday Calendar & Employee Notices**: Maintain a holiday calendar and send important employee notices.
   - **Role-Based Access & Notifications**: Ensure that only authorized personnel have access to specific HR data.
   - **Reports**: Generate reports on attendance summary, leave balance, salary slips, and department-wise headcount.

### 3. **Accounting**
   - **Invoice Creation**: Create recurring, manual, or custom-branded invoices with ease.
   - **Expense & Income Tracking**: Track income and expenses, categorized for better financial management.
   - **Bank & Cash Account Ledger**: Maintain accurate bank and cash ledgers for smoother financial tracking.
   - **Journal Entries, Debit/Credit Logs**: Keep a detailed log of all financial transactions, ensuring transparency.
   - **Automated Balance Sheet & Profit/Loss Statement**: Automatically generate balance sheets and profit/loss statements for accurate financial analysis.
   - **Customer/Vendor Account Ledger**: Manage and track customer and vendor balances and transactions.
   - **Reports**: Generate essential reports like profit & loss statements, cash flow, outstanding receivables, and payment history.

### 4. **Project & Product Management**
   - **Project Creation**: Create and manage projects with timelines, progress tracking, and milestones.
   - **Block-Level Hierarchy for Real Estate**: Manage real estate projects by specifying block-level hierarchy for complex structures.
   - **Product Listings (Flat/Plot/Unit)**: List products (flats, plots, units) with detailed specifications and features.
   - **Priority & Deadline Settings**: Set priorities and deadlines for each project to ensure timely completion.
   - **Reports**: Monitor project progress with detailed project-wise reports and analytics.

### 5. **Inventory Management**
   - **Product SKU Management**: Track and manage product SKUs, including batch numbers and expiry dates (if applicable).
   - **Stock In/Out, Transfer Logs & Adjustment Entries**: Maintain logs for stock movements, transfers, and adjustments.
   - **Supplier/Vendor Records**: Maintain detailed supplier and vendor records along with transaction history.
   - **Purchase Order Management**: Streamline the process of creating and managing purchase orders.
   - **Manual Sales Entry**: Enter sales transactions manually for products not processed through the sales module.
   - **Low Stock Alerts & FIFO/Average Valuation**: Get alerts for low stock levels and choose between FIFO or average costing methods.
   - **Reports**: Generate comprehensive reports including stock summary, reorder reports, inventory valuation, and purchase/sales history.

### 6. **Sales Module**
   - **Sales Quotation & Order Management**: Create and manage sales quotations and convert them into orders.
   - **Customer-Wise Sales History**: Track sales history for each customer to understand purchasing patterns.
   - **Invoice Conversion from Sales Order**: Convert sales orders directly into invoices for easy billing.
   - **Sales Return/Credit Note Entry**: Handle sales returns and issue credit notes for returned products.
   - **Reports**: Generate insightful reports including sales summary, product-wise sales, top customers, and monthly sales trends.


### Prerequisites

- PHP >= 8.2.0
- Composer
- MySQL or SQLite
- Node.js and NPM (for front-end assets)
- 

Clone the repository

```bash
git clone https://github.com/Sumon97/nazrul-city.git
cd nazrul-city

Install PHP dependencies
composer update

Install JavaScript dependencies
npm install
npm run build



cp .env.example .env
php artisan key:generate
Configure database
Edit .env file with your database credentials:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nazrul_city
DB_USERNAME=root
DB_PASSWORD=


Run migrations and seeders
php artisan migrate --seed



php artisan serve

Then Visit http://127.0.0.1:8000/


👥 Default Users
The seeder creates default user accounts:

Admin User: admin@example.com / password: 12345678

Sales User: sales@example.com / password: 12345678





